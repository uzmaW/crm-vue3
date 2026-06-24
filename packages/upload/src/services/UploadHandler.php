<?php

declare(strict_types=1);

namespace packages\upload\src\services;

use packages\upload\src\models\Media;
use RuntimeException;
use Yii;
use yii\web\UploadedFile;

class UploadHandler
{
    public function __construct(
        private readonly StorageManager $storageManager,
    ) {}

    /**
     * Handle file upload from UploadedFile.
     */
    public function upload( UploadedFile $file, array $options = [] ): Media
    {
        $tenantId = $options['tenant_id'] ?? Yii::$app->get( 'tenantContext' )?->getTenantId();
        $disk = $options['disk'] ?? 'local';
        $folder = $options['folder'] ?? 'uploads';

        $storage = $this->storageManager->disk( $disk );

        // Generate unique filename
        $extension = pathinfo( $file->baseName, PATHINFO_EXTENSION );
        $fileName = $file->baseName . '_' . time() . '_' . substr( md5( uniqid() ), 0, 8 ) . '.' . $extension;
        $destination = $folder . '/' . $fileName;

        // Store file
        $storedPath = $storage->put( $file->tempName, $destination );

        // Create media record
        $media = new Media();
        $media->tenant_id = $tenantId;
        $media->name = $options['name'] ?? $file->baseName;
        $media->file_name = $fileName;
        $media->disk = $disk;
        $media->path = $storedPath;
        $media->size = $file->size;
        $media->mime_type = $file->type ?: $this->guessMimeType( $file->tempName );
        $media->meta = $options['meta'] ?? null;

        if ( !$media->save() )
        {
            // Rollback: delete stored file
            $storage->delete( $storedPath );
            throw new RuntimeException( 'Failed to save media record: ' . json_encode( $media->errors ) );
        }

        return $media;
    }

    /**
     * Store file from local path.
     */
    public function storeFromPath( string $sourcePath, array $options = [] ): Media
    {
        $tenantId = $options['tenant_id'] ?? Yii::$app->get( 'tenantContext' )?->getTenantId();
        $disk = $options['disk'] ?? 'local';
        $folder = $options['folder'] ?? 'uploads';

        $storage = $this->storageManager->disk( $disk );

        $extension = pathinfo( $sourcePath, PATHINFO_EXTENSION );
        $fileName = pathinfo( $sourcePath, PATHINFO_FILENAME ) . '_' . time() . '_' . substr( md5( uniqid() ), 0, 8 ) . '.' . $extension;
        $destination = $folder . '/' . $fileName;

        $storedPath = $storage->put( $sourcePath, $destination );

        $media = new Media();
        $media->tenant_id = $tenantId;
        $media->name = $options['name'] ?? pathinfo( $sourcePath, PATHINFO_FILENAME );
        $media->file_name = $fileName;
        $media->disk = $disk;
        $media->path = $storedPath;
        $media->size = filesize( $sourcePath );
        $media->mime_type = $this->guessMimeType( $sourcePath );
        $media->meta = $options['meta'] ?? null;
        $media->save();

        return $media;
    }

    /**
     * Delete media and its file.
     */
    public function delete( Media $media ): bool
    {
        $storage = $this->storageManager->disk( $media->disk );
        $storage->delete( $media->path );
        return $media->delete() !== false;
    }

    private function guessMimeType( string $path ): string
    {
        $mimeType = mime_content_type( $path );
        return $mimeType ?: 'application/octet-stream';
    }
}
