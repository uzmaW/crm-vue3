<?php

declare(strict_types=1);

namespace packages\upload\src\services;

use InvalidArgumentException;
use packages\upload\src\interfaces\StorageInterface;
use packages\upload\src\storage\LocalStorage;
use packages\upload\src\storage\S3Storage;
use Yii;
use yii\base\Component;

class StorageManager extends Component
{
    /** @var array<string, StorageInterface> */
    private array $disks = [];

    public array $diskConfigs = [];

    public function init(): void
    {
        parent::init();
        foreach ( $this->diskConfigs as $name => $config )
        {
            $this->registerDisk( $name, $config );
        }
    }

    public function registerDisk( string $name, array $config ): void
    {
        $driver = $config['driver'] ?? 'local';

        match ( $driver )
        {
            'local' => $this->disks[$name] = new LocalStorage(
                $config['root'] ?? Yii::getAlias( '@frontend/web/uploads' ),
                $config['base_url'] ?? '/uploads'
            ),
            's3' => $this->disks[$name] = new S3Storage(
                $config['bucket'],
                $config['region'],
                $config['key'],
                $config['secret'],
                $config['base_url'] ?? ''
            ),
            default => throw new InvalidArgumentException( "Unknown storage driver: {$driver}" ),
        };
    }

    public function disk( string $name = 'local' ): StorageInterface
    {
        if ( !isset( $this->disks[$name] ) )
        {
            throw new InvalidArgumentException( "Disk '{$name}' is not configured." );
        }
        return $this->disks[$name];
    }
}
