<?php

declare(strict_types=1);

namespace packages\face\src\interfaces;

interface FaceDetectorInterface
{
    /**
     * Detect faces in an image.
     */
    public function detectFaces( string $imagePath ): array;

    /**
     * Get face encoding for comparison.
     */
    public function getEncoding( string $imagePath ): ?array;

    /**
     * Compare two face encodings.
     */
    public function compare( array $encoding1, array $encoding2 ): float;

    /**
     * Get provider name.
     */
    public function getName(): string;
}
