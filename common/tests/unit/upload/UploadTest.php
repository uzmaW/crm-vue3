<?php

declare(strict_types=1);

namespace tests\unit\upload;

use Codeception\Test\Unit;
use InvalidArgumentException;
use packages\upload\src\interfaces\StorageInterface;
use packages\upload\src\services\StorageManager;
use packages\upload\src\storage\LocalStorage;
use Yii;

class UploadTest extends Unit
{
    private string $testDir;

    protected function _before(): void
    {
        $this->testDir = Yii::getAlias( '@runtime/test-uploads' );
        if ( !is_dir( $this->testDir ) )
        {
            mkdir( $this->testDir, 0o777, true );
        }
    }

    protected function _after(): void
    {
        // Clean up test files
        if ( is_dir( $this->testDir ) )
        {
            $files = glob( $this->testDir . '/*' );
            foreach ( $files as $file )
            {
                if ( is_file( $file ) )
                {
                    unlink( $file );
                }
            }
        }
    }

    public function testLocalStoragePutAndGetUrl(): void
    {
        $storage = new LocalStorage( $this->testDir, '/test-uploads' );
        $testContent = 'Hello, World!';
        $destination = 'test-file.txt';

        $storage->putContents( $testContent, $destination );

        $this->assertTrue( $storage->exists( $destination ) );
        $this->assertEquals( strlen( $testContent ), $storage->getSize( $destination ) );
        $this->assertStringContainsString( 'test-file.txt', $storage->getUrl( $destination ) );
    }

    public function testLocalStorageDelete(): void
    {
        $storage = new LocalStorage( $this->testDir, '/test-uploads' );
        $storage->putContents( 'delete me', 'to-delete.txt' );

        $this->assertTrue( $storage->exists( 'to-delete.txt' ) );
        $this->assertTrue( $storage->delete( 'to-delete.txt' ) );
        $this->assertFalse( $storage->exists( 'to-delete.txt' ) );
    }

    public function testLocalStorageCopy(): void
    {
        $storage = new LocalStorage( $this->testDir, '/test-uploads' );
        $storage->putContents( 'original', 'original.txt' );

        $storage->copy( 'original.txt', 'copy.txt' );

        $this->assertTrue( $storage->exists( 'original.txt' ) );
        $this->assertTrue( $storage->exists( 'copy.txt' ) );
    }

    public function testStorageManagerDiskRetrieval(): void
    {
        $manager = new StorageManager();
        $manager->registerDisk( 'test', [
            'driver' => 'local',
            'root' => $this->testDir,
            'base_url' => '/test',
        ] );

        $disk = $manager->disk( 'test' );
        $this->assertInstanceOf( StorageInterface::class, $disk );
        $this->assertEquals( 'local', $disk->getDiskName() );
    }

    public function testStorageManagerThrowsOnUnknownDisk(): void
    {
        $this->expectException( InvalidArgumentException::class );
        $manager = new StorageManager();
        $manager->disk( 'nonexistent' );
    }

    public function testStorageManagerThrowsOnUnknownDriver(): void
    {
        $this->expectException( InvalidArgumentException::class );
        $manager = new StorageManager();
        $manager->registerDisk( 'bad', ['driver' => 'unknown'] );
    }
}
