<?php

declare(strict_types=1);

namespace packages\upload\src\storage;

use League\Flysystem\Filesystem;
use League\Flysystem\Local\LocalFilesystemAdapter;
use packages\upload\src\interfaces\StorageInterface;
use RuntimeException;

class LocalStorage implements StorageInterface
{
    private Filesystem $filesystem;

    private string $baseUrl;

    private string $diskName = 'local';

    public function __construct( string $rootPath, string $baseUrl = '/uploads' )
    {
        $adapter = new LocalFilesystemAdapter( $rootPath );
        $this->filesystem = new Filesystem( $adapter );
        $this->baseUrl = rtrim( $baseUrl, '/' );
    }

    public function put( string $sourcePath, string $destination ): string
    {
        $contents = file_get_contents( $sourcePath );
        if ( $contents === false )
        {
            throw new RuntimeException( "Failed to read file: {$sourcePath}" );
        }
        $this->filesystem->write( $destination, $contents );
        return $destination;
    }

    public function putContents( string $contents, string $destination ): string
    {
        $this->filesystem->write( $destination, $contents );
        return $destination;
    }

    public function getPath( string $destination ): string
    {
        return $this->filesystem->publicUrl( $destination );
    }

    public function getUrl( string $destination ): string
    {
        return $this->baseUrl . '/' . $destination;
    }

    public function delete( string $destination ): bool
    {
        return $this->filesystem->delete( $destination );
    }

    public function exists( string $destination ): bool
    {
        return $this->filesystem->fileExists( $destination );
    }

    public function getSize( string $destination ): int
    {
        return $this->filesystem->fileSize( $destination );
    }

    public function copy( string $source, string $destination ): bool
    {
        return $this->filesystem->copy( $source, $destination );
    }

    public function move( string $source, string $destination ): bool
    {
        return $this->filesystem->move( $source, $destination );
    }

    public function getDiskName(): string
    {
        return $this->diskName;
    }
}
