<?php

declare(strict_types=1);

namespace packages\ai\src\providers;

use OpenAI\Client;
use OpenAI\OpenAI;
use packages\ai\src\interfaces\AiProviderInterface;

class OpenAiProvider implements AiProviderInterface
{
    private Client $client;

    private string $model;

    public function __construct( string $apiKey, string $model = 'gpt-4' )
    {
        $this->client = OpenAI::client( $apiKey );
        $this->model = $model;
    }

    public function chat( array $messages, array $options = [] ): array
    {
        $params = array_merge( [
            'model' => $this->model,
            'messages' => $messages,
        ], $options );

        $response = $this->client->chat()->create( $params );

        return [
            'content' => $response->choices[0]->message->content,
            'role' => $response->choices[0]->message->role,
            'usage' => [
                'prompt_tokens' => $response->usage->promptTokens,
                'completion_tokens' => $response->usage->completionTokens,
                'total_tokens' => $response->usage->totalTokens,
            ],
        ];
    }

    public function complete( string $prompt, array $options = [] ): string
    {
        $response = $this->chat(
            [['role' => 'user', 'content' => $prompt]],
            $options
        );

        return $response['content'];
    }

    public function getName(): string
    {
        return 'openai';
    }

    public function isAvailable(): bool
    {
        return !empty( $_ENV['OPENAI_API_KEY'] ) || !empty( getenv( 'OPENAI_API_KEY' ) );
    }
}
