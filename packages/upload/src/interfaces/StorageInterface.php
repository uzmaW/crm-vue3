<?php

declare(strict_types=1);

namespace packages\upload\src\interfaces;

interface StorageInterface
{
    /**
     * Store a file from source path.
     */
    public function put( string $sourcePath, string $destination ): string;

    /**
     * Store file contents directly.
     */
    public function putContents( string $contents, string $destination ): string;

    /**
     * Get the path/URL to a stored file.
     */
    public function getPath( string $destination ): string;

    /**
     * Get a public URL for the file.
     */
    public function getUrl( string $destination ): string;

    /**
     * Delete a file.
     */
    public function delete( string $destination ): bool;

    /**
     * Check if a file exists.
     */
    public function exists( string $destination ): bool;

    /**
     * Get file size.
     */
    public function getSize( string $destination ): int;

    /**
     * Copy a file.
     */
    public function copy( string $source, string $destination ): bool;

    /**
     * Move/rename a file.
     */
    public function move( string $source, string $destination ): bool;

    /**
     * Get the disk name.
     */
    public function getDiskName(): string;
}
