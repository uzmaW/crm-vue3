<?php

declare(strict_types=1);

namespace packages\upload\src\controllers;

use Exception;
use packages\upload\src\models\Media;
use packages\upload\src\services\StorageManager;
use packages\upload\src\services\UploadHandler;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\web\UploadedFile;

class MediaController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly UploadHandler $uploadHandler,
        private readonly StorageManager $storageManager,
        $config = []
    ) {
        parent::__construct( $id, $module, $config );
    }

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    ['allow' => true, 'roles' => ['@']],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $dataProvider = new ActiveDataProvider( [
            'query' => Media::find()->orderBy( 'created_at DESC' ),
            'pagination' => ['pageSize' => 20],
        ] );

        return $this->render( 'index', ['dataProvider' => $dataProvider] );
    }

    public function actionUpload(): string|\yii\web\Response
    {
        $model = new Media();

        if ( Yii::$app->request->isPost )
        {
            $file = UploadedFile::getInstance( $model, 'file' );
            if ( $file !== null )
            {
                try
                {
                    $media = $this->uploadHandler->upload( $file, [
                        'name' => $file->baseName,
                    ] );
                    Yii::$app->session->setFlash( 'success', 'File uploaded successfully.' );
                    return $this->redirect( ['view', 'id' => $media->id] );
                } catch ( Exception $e )
                {
                    Yii::$app->session->setFlash( 'error', 'Upload failed: ' . $e->getMessage() );
                }
            }
        }

        return $this->render( 'upload', ['model' => $model] );
    }

    public function actionView( int $id ): string
    {
        $model = Media::findOne( $id );
        if ( $model === null )
        {
            throw new NotFoundHttpException( 'Media not found.' );
        }
        return $this->render( 'view', ['model' => $model] );
    }

    public function actionDelete( int $id ): \yii\web\Response
    {
        $model = Media::findOne( $id );
        if ( $model === null )
        {
            throw new NotFoundHttpException( 'Media not found.' );
        }

        $this->uploadHandler->delete( $model );
        Yii::$app->session->setFlash( 'success', 'Media deleted.' );
        return $this->redirect( ['index'] );
    }
}
