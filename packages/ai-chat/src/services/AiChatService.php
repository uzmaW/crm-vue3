<?php

declare(strict_types=1);

namespace packages\aichat\src\services;

use packages\ai\src\interfaces\AiProviderInterface;
use packages\aichat\src\models\AiChatMessage;
use packages\aichat\src\models\AiChatSession;

class AiChatService
{
    public function __construct(
        private readonly AiProviderInterface $provider
    ) {}

    /**
     * Create a new chat session.
     */
    public function createSession(
        int $tenantId,
        int $userId,
        string $provider = 'openai',
        string $model = 'gpt-4',
        ?string $systemPrompt = null
    ): AiChatSession {
        $session = new AiChatSession();
        $session->tenant_id = $tenantId;
        $session->user_id = $userId;
        $session->provider = $provider;
        $session->model = $model;
        $session->system_prompt = $systemPrompt;
        $session->title = 'Chat ' . date( 'Y-m-d H:i' );
        $session->save();

        return $session;
    }

    /**
     * Send message and get AI response.
     */
    public function sendMessage( AiChatSession $session, string $userMessage ): AiChatMessage
    {
        // Save user message
        $userMsg = new AiChatMessage();
        $userMsg->session_id = $session->id;
        $userMsg->role = AiChatMessage::ROLE_USER;
        $userMsg->content = $userMessage;
        $userMsg->save();

        // Build messages array
        $messages = $this->buildMessages( $session );

        // Get AI response
        $response = $this->provider->chat( $messages );

        // Save assistant message
        $assistantMsg = new AiChatMessage();
        $assistantMsg->session_id = $session->id;
        $assistantMsg->role = AiChatMessage::ROLE_ASSISTANT;
        $assistantMsg->content = $response['content'];
        $assistantMsg->tokens = $response['usage']['total_tokens'] ?? null;
        $assistantMsg->save();

        return $assistantMsg;
    }

    /**
     * Get session messages.
     */
    public function getMessages( int $sessionId ): array
    {
        return AiChatMessage::find()
            ->where( ['session_id' => $sessionId] )
            ->orderBy( 'created_at ASC' )
            ->all();
    }

    /**
     * Get user sessions.
     */
    public function getSessions( int $tenantId, int $userId ): array
    {
        return AiChatSession::find()
            ->where( ['tenant_id' => $tenantId, 'user_id' => $userId] )
            ->orderBy( 'updated_at DESC' )
            ->all();
    }

    private function buildMessages( AiChatSession $session ): array
    {
        $messages = [];

        if ( $session->system_prompt )
        {
            $messages[] = ['role' => 'system', 'content' => $session->system_prompt];
        }

        $history = AiChatMessage::find()
            ->where( ['session_id' => $session->id] )
            ->orderBy( 'created_at ASC' )
            ->limit( 20 )
            ->all();

        foreach ( $history as $msg )
        {
            $messages[] = ['role' => $msg->role, 'content' => $msg->content];
        }

        return $messages;
    }
}
