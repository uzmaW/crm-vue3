<?php

declare(strict_types=1);

namespace tests\unit\face;

use Codeception\Test\Unit;
use InvalidArgumentException;
use packages\face\src\models\Face;
use packages\face\src\models\FaceCollection;
use packages\face\src\services\FaceDetectorFactory;

class FaceTest extends Unit
{
    public function testFaceCollectionValidation(): void
    {
        $collection = new FaceCollection();
        $this->assertFalse( $collection->validate() );
        $this->assertArrayHasKey( 'name', $collection->errors );
    }

    public function testFaceValidation(): void
    {
        $face = new Face();
        $this->assertFalse( $face->validate() );
        $this->assertArrayHasKey( 'label', $face->errors );
        $this->assertArrayHasKey( 'image_path', $face->errors );
    }

    public function testFaceDetectorFactoryCreatesOpenCv(): void
    {
        $detector = FaceDetectorFactory::create( 'php-opencv' );
        $this->assertEquals( 'php-opencv', $detector->getName() );
    }

    public function testFaceDetectorFactoryThrowsOnUnknown(): void
    {
        $this->expectException( InvalidArgumentException::class );
        FaceDetectorFactory::create( 'unknown-detector' );
    }

    public function testFaceDetectorFactoryGetAvailable(): void
    {
        $available = FaceDetectorFactory::getAvailable();
        $this->assertIsArray( $available );
        // php-opencv should always be available (even if extension not loaded)
    }

    public function testFaceImageUrl(): void
    {
        $face = new Face();
        $face->image_path = 'test-image.jpg';
        $this->assertStringContainsString( 'test-image.jpg', $face->getImageUrl() );
    }
}
