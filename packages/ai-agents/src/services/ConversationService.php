<?php

declare(strict_types=1);

namespace packages\ai\src\services;

use packages\ai\src\models\Conversation;
use packages\ai\src\models\ConversationMessage;

class ConversationService
{
    public function __construct(
        private readonly AiProviderFactory $providerFactory
    ) {}

    public function createConversation( int $tenantId, int $agentId, ?int $userId = null ): Conversation
    {
        $conversation = new Conversation();
        $conversation->tenant_id = $tenantId;
        $conversation->agent_id = $agentId;
        $conversation->user_id = $userId;
        $conversation->save();
        return $conversation;
    }

    public function sendMessage( Conversation $conversation, string $userMessage ): ConversationMessage
    {
        $agent = $conversation->agent;

        // Save user message
        $userMsg = new ConversationMessage();
        $userMsg->conversation_id = $conversation->id;
        $userMsg->role = ConversationMessage::ROLE_USER;
        $userMsg->content = $userMessage;
        $userMsg->save();

        // Build messages array for provider
        $messages = $this->buildMessagesArray( $conversation, $agent->system_prompt );

        // Get AI response
        $provider = $this->providerFactory->create( $agent->provider, [
            'model' => $agent->model,
        ] );

        $response = $provider->chat( $messages );

        // Save assistant message
        $assistantMsg = new ConversationMessage();
        $assistantMsg->conversation_id = $conversation->id;
        $assistantMsg->role = ConversationMessage::ROLE_ASSISTANT;
        $assistantMsg->content = $response['content'];
        $assistantMsg->tokens = $response['usage']['total_tokens'] ?? null;
        $assistantMsg->save();

        return $assistantMsg;
    }

    public function getMessages( int $conversationId ): array
    {
        return ConversationMessage::find()
            ->where( ['conversation_id' => $conversationId] )
            ->orderBy( 'created_at ASC' )
            ->all();
    }

    public function getConversations( int $tenantId, int $agentId ): array
    {
        return Conversation::find()
            ->where( ['tenant_id' => $tenantId, 'agent_id' => $agentId] )
            ->orderBy( 'created_at DESC' )
            ->all();
    }

    private function buildMessagesArray( Conversation $conversation, ?string $systemPrompt ): array
    {
        $messages = [];

        if ( $systemPrompt !== null )
        {
            $messages[] = ['role' => 'system', 'content' => $systemPrompt];
        }

        $history = ConversationMessage::find()
            ->where( ['conversation_id' => $conversation->id] )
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
