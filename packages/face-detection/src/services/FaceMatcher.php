<?php

declare(strict_types=1);

namespace packages\face\src\services;

use packages\face\src\interfaces\FaceDetectorInterface;
use packages\face\src\models\Face;

class FaceMatcher
{
    private FaceDetectorInterface $detector;

    public function __construct( FaceDetectorInterface $detector )
    {
        $this->detector = $detector;
    }

    /**
     * Detect and store face from image.
     */
    public function addFace( int $collectionId, int $tenantId, string $label, string $imagePath ): ?Face
    {
        $faces = $this->detector->detectFaces( $imagePath );
        if ( empty( $faces ) )
        {
            return null;
        }

        $encoding = $this->detector->getEncoding( $imagePath );

        $face = new Face();
        $face->collection_id = $collectionId;
        $face->tenant_id = $tenantId;
        $face->label = $label;
        $face->image_path = basename( $imagePath );
        $face->encoding = $encoding !== null ? json_encode( $encoding ) : null;
        $face->save();

        return $face;
    }

    /**
     * Find matching face in collection.
     */
    public function findMatch( int $collectionId, string $imagePath, float $threshold = 0.6 ): ?Face
    {
        $encoding = $this->detector->getEncoding( $imagePath );
        if ( $encoding === null )
        {
            return null;
        }

        $knownFaces = Face::find()
            ->where( ['collection_id' => $collectionId] )
            ->andWhere( ['not', ['encoding' => null]] )
            ->all();

        $bestMatch = null;
        $bestScore = 0;

        foreach ( $knownFaces as $knownFace )
        {
            $knownEncoding = json_decode( $knownFace->encoding, true );
            $score = $this->detector->compare( $encoding, $knownEncoding );

            if ( $score > $threshold && $score > $bestScore )
            {
                $bestScore = $score;
                $bestMatch = $knownFace;
            }
        }

        return $bestMatch;
    }

    /**
     * Detect all faces in image.
     */
    public function detectFaces( string $imagePath ): array
    {
        return $this->detector->detectFaces( $imagePath );
    }
}
