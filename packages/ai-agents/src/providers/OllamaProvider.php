<?php

declare(strict_types=1);

namespace packages\ai\src\providers;

use Exception;
use GuzzleHttp\Client;
use packages\ai\src\interfaces\AiProviderInterface;

class OllamaProvider implements AiProviderInterface
{
    private Client $client;

    private string $model;

    private string $baseUrl;

    public function __construct( string $baseUrl = 'http://localhost:11434', string $model = 'llama3' )
    {
        $this->client = new Client( ['base_uri' => $baseUrl] );
        $this->model = $model;
        $this->baseUrl = $baseUrl;
    }

    public function chat( array $messages, array $options = [] ): array
    {
        $response = $this->client->post( '/api/chat', [
            'json' => [
                'model' => $options['model'] ?? $this->model,
                'messages' => $messages,
                'stream' => false,
            ],
        ] );

        $data = json_decode( $response->getBody()->getContents(), true );

        return [
            'content' => $data['message']['content'] ?? '',
            'role' => 'assistant',
            'usage' => [
                'prompt_tokens' => $data['prompt_eval_count'] ?? 0,
                'completion_tokens' => $data['eval_count'] ?? 0,
                'total_tokens' => ( $data['prompt_eval_count'] ?? 0 ) + ( $data['eval_count'] ?? 0 ),
            ],
        ];
    }

    public function complete( string $prompt, array $options = [] ): string
    {
        $response = $this->client->post( '/api/generate', [
            'json' => [
                'model' => $options['model'] ?? $this->model,
                'prompt' => $prompt,
                'stream' => false,
            ],
        ] );

        $data = json_decode( $response->getBody()->getContents(), true );
        return $data['response'] ?? '';
    }

    public function getName(): string
    {
        return 'ollama';
    }

    public function isAvailable(): bool
    {
        try
        {
            $response = $this->client->get( '/api/tags' );
            return $response->getStatusCode() === 200;
        } catch ( Exception )
        {
            return false;
        }
    }
}
