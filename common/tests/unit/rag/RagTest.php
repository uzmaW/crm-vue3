<?php

declare(strict_types=1);

namespace tests\unit\rag;

use Codeception\Test\Unit;
use packages\rag\src\models\Chat;
use packages\rag\src\models\ChatMessage;
use packages\rag\src\models\Chunk;
use packages\rag\src\models\Document;
use packages\rag\src\models\KnowledgeBase;
use packages\rag\src\services\DocumentProcessor;
use packages\rag\src\services\VectorSearch;

class RagTest extends Unit
{
    public function testKnowledgeBaseValidation(): void
    {
        $kb = new KnowledgeBase();
        $this->assertFalse( $kb->validate() );
        $this->assertArrayHasKey( 'name', $kb->errors );
    }

    public function testDocumentProcessorSplitChunks(): void
    {
        $processor = new DocumentProcessor( 50, 10 );

        $text = "This is sentence one. This is sentence two. This is sentence three. This is sentence four. This is sentence five.";
        $chunks = $processor->splitIntoChunks( $text );

        $this->assertIsArray( $chunks );
        $this->assertNotEmpty( $chunks );

        foreach ( $chunks as $chunk )
        {
            $this->assertNotEmpty( $chunk );
        }
    }

    public function testVectorSearchCosineSimilarity(): void
    {
        $search = new VectorSearch();

        // Identical vectors should have similarity 1.0
        $a = [1.0, 0.0, 0.0];
        $b = [1.0, 0.0, 0.0];
        $this->assertEqualsWithDelta( 1.0, $search->cosineSimilarity( $a, $b ), 0.001 );

        // Orthogonal vectors should have similarity 0.0
        $a = [1.0, 0.0, 0.0];
        $b = [0.0, 1.0, 0.0];
        $this->assertEqualsWithDelta( 0.0, $search->cosineSimilarity( $a, $b ), 0.001 );

        // Opposite vectors should have similarity -1.0
        $a = [1.0, 0.0];
        $b = [-1.0, 0.0];
        $this->assertEqualsWithDelta( -1.0, $search->cosineSimilarity( $a, $b ), 0.001 );
    }

    public function testVectorSearchEmptyVectors(): void
    {
        $search = new VectorSearch();
        $this->assertEquals( 0.0, $search->cosineSimilarity( [], [] ) );
        $this->assertEquals( 0.0, $search->cosineSimilarity( [1.0], [] ) );
    }

    public function testChunkValidation(): void
    {
        $chunk = new Chunk();
        $this->assertFalse( $chunk->validate() );
        $this->assertArrayHasKey( 'content', $chunk->errors );
        $this->assertArrayHasKey( 'chunk_index', $chunk->errors );
    }

    public function testChatValidation(): void
    {
        $chat = new Chat();
        $this->assertFalse( $chat->validate() );
    }

    public function testChatMessageRoleConstants(): void
    {
        $this->assertEquals( 'user', ChatMessage::ROLE_USER );
        $this->assertEquals( 'assistant', ChatMessage::ROLE_ASSISTANT );
    }

    public function testDocumentTypeConstants(): void
    {
        $this->assertEquals( 'text', Document::TYPE_TEXT );
        $this->assertEquals( 'file', Document::TYPE_FILE );
        $this->assertEquals( 'url', Document::TYPE_URL );
    }
}
