<?php

declare(strict_types=1);

namespace packages\upload\src\storage;

use Aws\S3\S3Client;
use League\Flysystem\AwsS3V3\AwsS3V3Adapter;
use League\Flysystem\Filesystem;
use packages\upload\src\interfaces\StorageInterface;
use RuntimeException;

class S3Storage implements StorageInterface
{
    private Filesystem $filesystem;

    private string $baseUrl;

    private string $diskName = 's3';

    public function __construct(
        string $bucket,
        string $region,
        string $key,
        string $secret,
        string $baseUrl = ''
    ) {
        $client = new S3Client( [
            'region' => $region,
            'version' => 'latest',
            'credentials' => [
                'key' => $key,
                'secret' => $secret,
            ],
        ] );

        $adapter = new AwsS3V3Adapter( $client, $bucket );
        $this->filesystem = new Filesystem( $adapter );
        $this->baseUrl = $baseUrl ?: "https://{$bucket}.s3.{$region}.amazonaws.com";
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
