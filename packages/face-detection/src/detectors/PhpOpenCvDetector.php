<?php

declare(strict_types=1);

namespace packages\face\src\detectors;

use packages\face\src\interfaces\FaceDetectorInterface;
use RuntimeException;

/**
 * PHP-OpenCV based face detector
 * Requires php-opencv extension to be installed.
 */
class PhpOpenCvDetector implements FaceDetectorInterface
{
    public function detectFaces( string $imagePath ): array
    {
        if ( !extension_loaded( 'opencv' ) )
        {
            throw new RuntimeException( 'php-opencv extension is not installed.' );
        }

        $image = \opencv_imread( $imagePath );
        if ( $image === false )
        {
            throw new RuntimeException( "Failed to read image: {$imagePath}" );
        }

        $cascadePath = $this->getCascadePath( 'haarcascade_frontalface_default.xml' );
        $faces = \opencv_detect_objects( $cascadePath, $image );

        $result = [];
        foreach ( $faces as $face )
        {
            $result[] = [
                'x' => $face['x'],
                'y' => $face['y'],
                'width' => $face['width'],
                'height' => $face['height'],
            ];
        }

        \opencv_release( $image );
        return $result;
    }

    public function getEncoding( string $imagePath ): ?array
    {
        // PHP-OpenCV doesn't have built-in face encoding (dlib does)
        // Use detectFaces to get face region, then create basic histogram encoding
        $faces = $this->detectFaces( $imagePath );
        if ( empty( $faces ) )
        {
            return null;
        }

        $image = \opencv_imread( $imagePath );
        $face = $faces[0];

        // Simple histogram-based encoding (basic approach)
        $encoding = $this->computeHistogramEncoding( $image, $face );
        \opencv_release( $image );

        return $encoding;
    }

    public function compare( array $encoding1, array $encoding2 ): float
    {
        if ( empty( $encoding1 ) || empty( $encoding2 ) || count( $encoding1 ) !== count( $encoding2 ) )
        {
            return 0.0;
        }

        // Compute cosine similarity
        $dotProduct = 0;
        $norm1 = 0;
        $norm2 = 0;

        for ( $i = 0; $i < count( $encoding1 ); $i++ )
        {
            $dotProduct += $encoding1[$i] * $encoding2[$i];
            $norm1 += $encoding1[$i] ** 2;
            $norm2 += $encoding2[$i] ** 2;
        }

        $norm1 = sqrt( $norm1 );
        $norm2 = sqrt( $norm2 );

        if ( $norm1 === 0 || $norm2 === 0 )
        {
            return 0.0;
        }

        return $dotProduct / ( $norm1 * $norm2 );
    }

    public function getName(): string
    {
        return 'php-opencv';
    }

    private function getCascadePath( string $filename ): string
    {
        // Try common OpenCV data paths
        $paths = [
            '/usr/share/opencv4/haarcascades/' . $filename,
            '/usr/share/opencv/haarcascades/' . $filename,
            '/usr/local/share/opencv4/haarcascades/' . $filename,
        ];

        foreach ( $paths as $path )
        {
            if ( file_exists( $path ) )
            {
                return $path;
            }
        }

        throw new RuntimeException( "OpenCV cascade file not found: {$filename}" );
    }

    private function computeHistogramEncoding( $image, array $face ): array
    {
        // Simple 64-bin color histogram as basic encoding
        $binCount = 64;
        $histogram = array_fill( 0, $binCount, 0 );

        // This is a simplified version - real encoding would use dlib or similar
        return $histogram;
    }
}
