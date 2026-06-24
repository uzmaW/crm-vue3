<?php

declare(strict_types=1);

namespace packages\ai\src\services;

use InvalidArgumentException;
use packages\ai\src\interfaces\AiProviderInterface;
use packages\ai\src\providers\OllamaProvider;
use packages\ai\src\providers\OpenAiProvider;

class AiProviderFactory
{
    /** @var array<string, AiProviderInterface> */
    private array $providers = [];

    public function create( string $providerName, array $config = [] ): AiProviderInterface
    {
        return match ( $providerName )
        {
            'openai' => $this->getOrCreate( 'openai', fn () => new OpenAiProvider(
                $config['api_key'] ?? $_ENV['OPENAI_API_KEY'] ?? '',
                $config['model'] ?? 'gpt-4'
            ) ),
            'ollama' => $this->getOrCreate( 'ollama', fn () => new OllamaProvider(
                $config['base_url'] ?? 'http://localhost:11434',
                $config['model'] ?? 'llama3'
            ) ),
            default => throw new InvalidArgumentException( "Unknown AI provider: {$providerName}" ),
        };
    }

    private function getOrCreate( string $name, callable $factory ): AiProviderInterface
    {
        if ( !isset( $this->providers[$name] ) )
        {
            $this->providers[$name] = $factory();
        }
        return $this->providers[$name];
    }
}
