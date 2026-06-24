<?php

declare(strict_types=1);

namespace packages\face\src\detectors;

use GuzzleHttp\Client;
use packages\face\src\interfaces\FaceDetectorInterface;

/**
 * Azure Face API detector.
 */
class AzureFaceDetector implements FaceDetectorInterface
{
    private Client $client;

    private string $endpoint;

    private string $apiKey;

    public function __construct( string $endpoint = '', string $apiKey = '' )
    {
        $this->endpoint = $endpoint ?: $_ENV['AZURE_FACE_ENDPOINT'] ?? '';
        $this->apiKey = $apiKey ?: $_ENV['AZURE_FACE_API_KEY'] ?? '';
        $this->client = new Client( ['base_uri' => $this->endpoint] );
    }

    public function detectFaces( string $imagePath ): array
    {
        $imageData = file_get_contents( $imagePath );

        $response = $this->client->post( '/face/v1.0/detect', [
            'headers' => [
                'Ocp-Apim-Subscription-Key' => $this->apiKey,
                'Content-Type' => 'application/octet-stream',
            ],
            'query' => [
                'returnFaceId' => 'true',
                'returnFaceLandmarks' => 'false',
                'recognitionModel' => 'recognition_04',
                'returnRecognitionModel' => 'true',
                'detectionModel' => 'detection_01',
            ],
            'body' => $imageData,
        ] );

        $data = json_decode( $response->getBody()->getContents(), true );

        $result = [];
        foreach ( $data as $face )
        {
            $result[] = [
                'face_id' => $face['faceId'],
                'x' => $face['faceRectangle']['left'],
                'y' => $face['faceRectangle']['top'],
                'width' => $face['faceRectangle']['width'],
                'height' => $face['faceRectangle']['height'],
                'encoding' => $face['faceEmbedding'] ?? null,
            ];
        }

        return $result;
    }

    public function getEncoding( string $imagePath ): ?array
    {
        $faces = $this->detectFaces( $imagePath );
        return $faces[0]['encoding'] ?? null;
    }

    public function compare( array $encoding1, array $encoding2 ): float
    {
        if ( empty( $encoding1 ) || empty( $encoding2 ) )
        {
            return 0.0;
        }

        // Use Azure's verify API or compute cosine similarity locally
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
        return 'azure-face';
    }

    public function isAvailable(): bool
    {
        return !empty( $this->endpoint ) && !empty( $this->apiKey );
    }
}
