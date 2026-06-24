<?php

declare(strict_types=1);

namespace packages\face\src\controllers;

use Exception;
use packages\face\src\models\Face;
use packages\face\src\models\FaceCollection;
use packages\face\src\services\FaceDetectorFactory;
use packages\face\src\services\FaceMatcher;
use Yii;
use yii\filters\AccessControl;
use yii\helpers\FileHelper;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class FaceController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [['allow' => true, 'roles' => ['@']]],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $collections = FaceCollection::find()->orderBy( 'name' )->all();
        return $this->render( 'index', ['collections' => $collections] );
    }

    public function actionCreateCollection(): string|\yii\web\Response
    {
        $model = new FaceCollection();
        $model->tenant_id = Yii::$app->get( 'tenantContext' )?->getTenantId() ?? 0;

        if ( $model->load( Yii::$app->request->post() ) && $model->save() )
        {
            Yii::$app->session->setFlash( 'success', 'Collection created.' );
            return $this->redirect( ['index'] );
        }

        return $this->render( 'create-collection', ['model' => $model] );
    }

    public function actionCollection( int $id ): string
    {
        $collection = FaceCollection::findOne( $id );
        if ( $collection === null )
        {
            throw new NotFoundHttpException( 'Collection not found.' );
        }

        $faces = Face::find()
            ->where( ['collection_id' => $id] )
            ->orderBy( 'label' )
            ->all();

        return $this->render( 'collection', [
            'collection' => $collection,
            'faces' => $faces,
        ] );
    }

    public function actionAddFace( int $collectionId ): string|\yii\web\Response
    {
        $collection = FaceCollection::findOne( $collectionId );
        if ( $collection === null )
        {
            throw new NotFoundHttpException( 'Collection not found.' );
        }

        if ( Yii::$app->request->isPost )
        {
            $label = Yii::$app->request->post( 'label', '' );
            $file = UploadedFile::getInstanceByName( 'image' );

            if ( $file !== null && !empty( $label ) )
            {
                $uploadDir = Yii::getAlias( '@frontend/web/uploads/faces' );
                if ( !is_dir( $uploadDir ) )
                {
                    FileHelper::createDirectory( $uploadDir );
                }

                $fileName = 'face_' . time() . '_' . $file->baseName . '.' . $file->extension;
                $filePath = $uploadDir . '/' . $fileName;
                $file->saveAs( $filePath );

                try
                {
                    $driver = Yii::$app->request->post( 'driver', 'php-opencv' );
                    $detector = FaceDetectorFactory::create( $driver );
                    $matcher = new FaceMatcher( $detector );
                    $face = $matcher->addFace( $collectionId, $collection->tenant_id, $label, $filePath );

                    if ( $face !== null )
                    {
                        Yii::$app->session->setFlash( 'success', 'Face added successfully.' );
                    } else
                    {
                        Yii::$app->session->setFlash( 'error', 'No face detected in the image.' );
                    }
                } catch ( Exception $e )
                {
                    Yii::$app->session->setFlash( 'error', 'Detection failed: ' . $e->getMessage() );
                }

                return $this->redirect( ['collection', 'id' => $collectionId] );
            }
        }

        return $this->render( 'add-face', ['collection' => $collection] );
    }

    public function actionRecognize( int $collectionId ): string|\yii\web\Response
    {
        if ( Yii::$app->request->isPost )
        {
            $file = UploadedFile::getInstanceByName( 'image' );
            if ( $file !== null )
            {
                $uploadDir = Yii::getAlias( '@frontend/web/uploads/faces' );
                if ( !is_dir( $uploadDir ) )
                {
                    FileHelper::createDirectory( $uploadDir );
                }

                $tempPath = $uploadDir . '/temp_' . time() . '.' . $file->extension;
                $file->saveAs( $tempPath );

                try
                {
                    $driver = Yii::$app->request->post( 'driver', 'php-opencv' );
                    $detector = FaceDetectorFactory::create( $driver );
                    $matcher = new FaceMatcher( $detector );
                    $match = $matcher->findMatch( $collectionId, $tempPath );

                    @unlink( $tempPath );

                    if ( $match !== null )
                    {
                        return $this->render( 'result', [
                            'match' => $match,
                            'status' => 'recognized',
                        ] );
                    }
                    return $this->render( 'result', [
                        'match' => null,
                        'status' => 'unknown',
                    ] );

                } catch ( Exception $e )
                {
                    @unlink( $tempPath );
                    Yii::$app->session->setFlash( 'error', 'Recognition failed: ' . $e->getMessage() );
                }
            }
        }

        return $this->redirect( ['collection', 'id' => $collectionId] );
    }
}
