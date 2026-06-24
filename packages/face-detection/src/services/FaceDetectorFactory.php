<?php

declare(strict_types=1);

namespace packages\face\src\services;

use Exception;
use InvalidArgumentException;
use packages\face\src\detectors\AzureFaceDetector;
use packages\face\src\detectors\PhpOpenCvDetector;
use packages\face\src\detectors\RekognitionDetector;
use packages\face\src\interfaces\FaceDetectorInterface;

class FaceDetectorFactory
{
    private static array $detectors = [];

    public static function create( string $driver = 'php-opencv' ): FaceDetectorInterface
    {
        return self::$detectors[$driver] ??= match ( $driver )
        {
            'php-opencv' => new PhpOpenCvDetector(),
            'azure' => new AzureFaceDetector(),
            'rekognition' => new RekognitionDetector(),
            default => throw new InvalidArgumentException( "Unknown face detector: {$driver}" ),
        };
    }

    /**
     * Get available detectors.
     */
    public static function getAvailable(): array
    {
        $drivers = ['php-opencv' => 'PHP-OpenCV'];
        $available = [];

        foreach ( $drivers as $driver => $name )
        {
            try
            {
                $detector = self::create( $driver );
                $available[$driver] = $name;
            } catch ( Exception )
            {
                // Skip unavailable
            }
        }

        if ( !empty( $_ENV['AZURE_FACE_ENDPOINT'] ) )
        {
            $available['azure'] = 'Azure Face API';
        }

        if ( !empty( $_ENV['AWS_ACCESS_KEY_ID'] ) )
        {
            $available['rekognition'] = 'AWS Rekognition';
        }

        return $available;
    }
}
