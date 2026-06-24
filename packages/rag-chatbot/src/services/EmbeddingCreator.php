<?php

declare(strict_types=1);

namespace packages\rag\src\services;

use Exception;
use packages\rag\src\interfaces\EmbeddingProviderInterface;
use packages\rag\src\models\Chunk;
use packages\rag\src\models\Document;
use packages\rag\src\models\KnowledgeBase;
use packages\rag\src\providers\EmbeddingProviderFactory;
use Yii;

/**
 * EmbeddingCreator - Processes documents and creates embeddings
 * for semantic search and RAG.
 */
class EmbeddingCreator
{
    private EmbeddingProviderInterface $provider;

    private DocumentProcessor $documentProcessor;

    private int $batchSize;

    public function __construct(
        ?EmbeddingProviderInterface $provider = null,
        ?DocumentProcessor $documentProcessor = null,
        int $batchSize = 20
    ) {
        $this->provider = $provider ?? EmbeddingProviderFactory::create(
            EmbeddingProviderFactory::getRecommended()
        );
        $this->documentProcessor = $documentProcessor ?? new DocumentProcessor();
        $this->batchSize = $batchSize;
    }

    /**
     * Process a document: chunk it and create embeddings.
     */
    public function processDocument( Document $document ): array
    {
        // Step 1: Chunk the document
        $chunks = $this->documentProcessor->process( $document );

        if ( empty( $chunks ) )
        {
            return [];
        }

        // Step 2: Create embeddings for all chunks
        $embedded = $this->embedChunks( $chunks );

        // Step 3: Update document status
        $document->status = 'indexed';
        $document->save();

        return $embedded;
    }

    /**
     * Process entire knowledge base.
     */
    public function processKnowledgeBase( KnowledgeBase $kb ): array
    {
        $documents = Document::find()
            ->where( ['knowledge_base_id' => $kb->id] )
            ->andWhere( ['status' => ['pending', 'processing']] )
            ->all();

        $results = [
            'documents_processed' => 0,
            'chunks_created' => 0,
            'embeddings_created' => 0,
            'errors' => [],
        ];

        foreach ( $documents as $document )
        {
            try
            {
                $chunks = $this->processDocument( $document );
                $results['documents_processed']++;
                $results['chunks_created'] += count( $chunks );
                $results['embeddings_created'] += count( $chunks );
            } catch ( Exception $e )
            {
                $results['errors'][] = [
                    'document_id' => $document->id,
                    'error' => $e->getMessage(),
                ];
            }
        }

        // Update KB status
        $kb->document_count = Document::find()
            ->where( ['knowledge_base_id' => $kb->id] )
            ->count();
        $kb->status = KnowledgeBase::STATUS_READY;
        $kb->save();

        return $results;
    }

    /**
     * Embed chunks in batches.
     */
    public function embedChunks( array $chunks ): array
    {
        $embedded = [];
        $batches = array_chunk( $chunks, $this->batchSize );

        foreach ( $batches as $batch )
        {
            $texts = array_map( fn ( Chunk $c ) => $c->content, $batch );

            try
            {
                $embeddings = $this->provider->embedBatch( $texts );

                foreach ( $batch as $index => $chunk )
                {
                    if ( isset( $embeddings[$index] ) )
                    {
                        $chunk->embedding = json_encode( $embeddings[$index] );
                        $chunk->save();
                        $embedded[] = $chunk;
                    }
                }
            } catch ( Exception $e )
            {
                // Log error and continue
                Yii::error( "Embedding error: " . $e->getMessage(), 'embedding' );
            }
        }

        return $embedded;
    }

    /**
     * Create embedding for a single text (for queries).
     */
    public function embedQuery( string $query ): array
    {
        return $this->provider->embed( $query );
    }

    /**
     * Re-embed all chunks in knowledge base.
     */
    public function reindexKnowledgeBase( KnowledgeBase $kb ): array
    {
        // Clear existing embeddings
        Chunk::updateAll( ['embedding' => null], [
            'tenant_id' => $kb->tenant_id,
        ] );

        // Re-process all documents
        Document::updateAll(
            ['status' => 'pending', 'chunk_count' => 0],
            ['knowledge_base_id' => $kb->id]
        );

        return $this->processKnowledgeBase( $kb );
    }

    /**
     * Get embedding provider info.
     */
    public function getProviderInfo(): array
    {
        return [
            'name' => $this->provider->getName(),
            'dimension' => $this->provider->getDimension(),
            'batch_size' => $this->batchSize,
        ];
    }
}
