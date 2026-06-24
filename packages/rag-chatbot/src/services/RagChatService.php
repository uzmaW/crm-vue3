<?php

declare(strict_types=1);

namespace packages\rag\src\services;

use packages\ai\src\interfaces\AiProviderInterface;
use packages\rag\src\models\Chat;
use packages\rag\src\models\ChatMessage;
use packages\rag\src\models\KnowledgeBase;

class RagChatService
{
    public function __construct(
        private readonly EmbeddingService $embeddingService,
        private readonly VectorSearch $vectorSearch,
        private readonly AiProviderInterface $llmProvider
    ) {}

    /**
     * Create a new chat session.
     */
    public function createChat( int $tenantId, int $knowledgeBaseId, ?int $userId = null ): Chat
    {
        $chat = new Chat();
        $chat->tenant_id = $tenantId;
        $chat->knowledge_base_id = $knowledgeBaseId;
        $chat->user_id = $userId;
        $chat->save();
        return $chat;
    }

    /**
     * Send message and get RAG response.
     */
    public function sendMessage( Chat $chat, string $userMessage ): ChatMessage
    {
        // Save user message
        $userMsg = new ChatMessage();
        $userMsg->chat_id = $chat->id;
        $userMsg->role = ChatMessage::ROLE_USER;
        $userMsg->content = $userMessage;
        $userMsg->save();

        // Get relevant chunks via vector search
        $queryEmbedding = $this->embeddingService->embedQuery( $userMessage );
        $relevantChunks = $this->vectorSearch->search(
            $queryEmbedding,
            $chat->tenant_id,
            5,
            0.3
        );

        // Build context from chunks
        $context = $this->buildContext( $relevantChunks );

        // Generate response using LLM
        $systemPrompt = $this->buildSystemPrompt( $chat->knowledgeBase );
        $response = $this->generateResponse( $systemPrompt, $context, $userMessage );

        // Save assistant message
        $assistantMsg = new ChatMessage();
        $assistantMsg->chat_id = $chat->id;
        $assistantMsg->role = ChatMessage::ROLE_ASSISTANT;
        $assistantMsg->content = $response['content'];
        $assistantMsg->tokens = $response['usage']['total_tokens'] ?? null;
        $assistantMsg->chunks_used = count( $relevantChunks );
        $assistantMsg->sources = array_map( fn ( $r ) => [
            'document_id' => $r['chunk']->document_id,
            'chunk_id' => $r['chunk']->id,
            'score' => round( $r['score'], 4 ),
            'preview' => substr( $r['chunk']->content, 0, 100 ),
        ], $relevantChunks );
        $assistantMsg->save();

        return $assistantMsg;
    }

    /**
     * Get chat history.
     */
    public function getMessages( int $chatId ): array
    {
        return ChatMessage::find()
            ->where( ['chat_id' => $chatId] )
            ->orderBy( 'created_at ASC' )
            ->all();
    }

    private function buildContext( array $relevantChunks ): string
    {
        if ( empty( $relevantChunks ) )
        {
            return "No relevant documents found.";
        }

        $contextParts = [];
        foreach ( $relevantChunks as $index => $result )
        {
            $chunk = $result['chunk'];
            $score = round( $result['score'] * 100, 1 );
            $contextParts[] = "[Document {$chunk->document_id}, Chunk {$chunk->id}, Relevance: {$score}%]\n{$chunk->content}";
        }

        return implode( "\n\n", $contextParts );
    }

    private function buildSystemPrompt( ?KnowledgeBase $kb ): string
    {
        $kbName = $kb?->name ?? 'Unknown';

        return "You are a helpful AI assistant for the knowledge base \"{$kbName}\". " .
            "Answer questions based ONLY on the provided context documents. " .
            "If the context doesn't contain enough information, say so honestly. " .
            "Cite sources when possible by referencing document and chunk IDs. " .
            "Be concise and accurate.";
    }

    private function generateResponse( string $systemPrompt, string $context, string $userMessage ): array
    {
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
            ['role' => 'user', "content" => "Context:\n{$context}\n\nQuestion: {$userMessage}"],
        ];

        return $this->llmProvider->chat( $messages );
    }
}
