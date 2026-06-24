<?php

declare(strict_types=1);

namespace packages\face\src\detectors;

use GuzzleHttp\Client;
use packages\face\src\interfaces\FaceDetectorInterface;

/**
 * AWS Rekognition face detector.
 */
class RekognitionDetector implements FaceDetectorInterface
{
    private Client $client;

    private string $region;

    private string $accessKey;

    private string $secretKey;

    public function __construct( string $region = '', string $accessKey = '', string $secretKey = '' )
    {
        $this->region = $region ?: $_ENV['AWS_REGION'] ?? 'us-east-1';
        $this->accessKey = $accessKey ?: $_ENV['AWS_ACCESS_KEY_ID'] ?? '';
        $this->secretKey = $secretKey ?: $_ENV['AWS_SECRET_ACCESS_KEY'] ?? '';
        $this->client = new Client();
    }

    public function detectFaces( string $imagePath ): array
    {
        $imageData = base64_encode( file_get_contents( $imagePath ) );

        $response = $this->callRekognition( 'DetectFaces', [
            'Image' => [
                'Bytes' => $imageData,
            ],
            'Attributes' => ['ALL'],
        ] );

        $result = [];
        foreach ( $response['FaceDetails'] ?? [] as $face )
        {
            $bb = $face['BoundingBox'];
            $result[] = [
                'x' => (int) ( $bb['Left'] * 1000 ),
                'y' => (int) ( $bb['Top'] * 1000 ),
                'width' => (int) ( $bb['Width'] * 1000 ),
                'height' => (int) ( $bb['Height'] * 1000 ),
                'confidence' => $face['Confidence'],
            ];
        }

        return $result;
    }

    public function getEncoding( string $imagePath ): ?array
    {
        // Rekognition doesn't expose raw embeddings in DetectFaces
        // Use CompareFaces for comparison instead
        return null;
    }

    public function compare( array $encoding1, array $encoding2 ): float
    {
        // Not applicable for Rekognition - use compareFaces instead
        return 0.0;
    }

    public function compareImages( string $imagePath1, string $imagePath2 ): float
    {
        $sourceImage = base64_encode( file_get_contents( $imagePath1 ) );
        $targetImage = base64_encode( file_get_contents( $imagePath2 ) );

        $response = $this->callRekognition( 'CompareFaces', [
            'SourceImage' => ['Bytes' => $sourceImage],
            'TargetImage' => ['Bytes' => $targetImage],
            'SimilarityThreshold' => 80,
        ] );

        $matches = $response['FaceMatches'] ?? [];
        if ( empty( $matches ) )
        {
            return 0.0;
        }

        return $matches[0]['Similarity'] / 100;
    }

    public function getName(): string
    {
        return 'aws-rekognition';
    }

    private function callRekognition( string $action, array $payload ): array
    {
        // Simplified AWS Signature V4 - in production use AWS SDK
        $response = $this->client->post( "https://rekognition.{$this->region}.amazonaws.com/", [
            'headers' => [
                'Content-Type' => 'application/x-amz-json-1.1',
                'X-Amz-Target' => "Rekognition_2016_06_27.{$action}",
                'X-Amz-Date' => gmdate( 'Ymd\THis\Z' ),
            ],
            'json' => $payload,
        ] );

        return json_decode( $response->getBody()->getContents(), true );
    }
}
