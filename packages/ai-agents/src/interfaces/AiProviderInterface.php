<?php

declare(strict_types=1);

namespace packages\ai\src\interfaces;

interface AiProviderInterface
{
    /**
     * Send a chat completion request.
     */
    public function chat( array $messages, array $options = [] ): array;

    /**
     * Generate a text completion.
     */
    public function complete( string $prompt, array $options = [] ): string;

    /**
     * Get provider name.
     */
    public function getName(): string;

    /**
     * Check if provider is available.
     */
    public function isAvailable(): bool;
}
