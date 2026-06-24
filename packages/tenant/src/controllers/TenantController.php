<?php

declare(strict_types=1);

namespace packages\tenant\src\controllers;

use packages\tenant\src\models\Tenant;
use packages\tenant\src\services\TenantService;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class TenantController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly TenantService $tenantService,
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
            'query' => Tenant::find()->orderBy( 'name' ),
        ] );

        return $this->render( 'index', ['dataProvider' => $dataProvider] );
    }

    public function actionCreate(): string|\yii\web\Response
    {
        $model = new Tenant();

        if ( $model->load( Yii::$app->request->post() ) && $model->save() )
        {
            Yii::$app->session->setFlash( 'success', 'Tenant created successfully.' );
            return $this->redirect( ['index'] );
        }

        return $this->render( 'create', ['model' => $model] );
    }

    public function actionUpdate( int $id ): string|\yii\web\Response
    {
        $model = $this->findModel( $id );

        if ( $model->load( Yii::$app->request->post() ) && $model->save() )
        {
            Yii::$app->session->setFlash( 'success', 'Tenant updated successfully.' );
            return $this->redirect( ['index'] );
        }

        return $this->render( 'update', ['model' => $model] );
    }

    public function actionDelete( int $id ): \yii\web\Response
    {
        $model = $this->findModel( $id );
        $this->tenantService->delete( $model );

        Yii::$app->session->setFlash( 'success', 'Tenant deleted successfully.' );
        return $this->redirect( ['index'] );
    }

    public function actionView( int $id ): string
    {
        return $this->render( 'view', ['model' => $this->findModel( $id )] );
    }

    private function findModel( int $id ): Tenant
    {
        $model = $this->tenantService->findById( $id );
        if ( $model === null )
        {
            throw new NotFoundHttpException( 'Tenant not found.' );
        }
        return $model;
    }
}
