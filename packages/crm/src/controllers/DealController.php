<?php

declare(strict_types=1);

namespace packages\crm\src\controllers;

use packages\crm\src\models\Deal;
use packages\crm\src\services\CrmService;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class DealController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly CrmService $crmService,
        $config = []
    ) {
        parent::__construct( $id, $module, $config );
    }

    public function behaviors(): array
    {
        return [
            'access' => ['class' => AccessControl::class, 'rules' => [['allow' => true, 'roles' => ['@']]]],
            'verbs' => ['class' => VerbFilter::class, 'actions' => ['delete' => ['POST']]],
        ];
    }

    public function actionIndex(): string
    {
        $dataProvider = new ActiveDataProvider( [
            'query' => Deal::find()->with( ['pipeline', 'stage', 'contact'] )->orderBy( 'created_at DESC' ),
        ] );
        return $this->render( 'index', ['dataProvider' => $dataProvider] );
    }

    public function actionCreate(): string|\yii\web\Response
    {
        $model = new Deal();
        if ( $model->load( Yii::$app->request->post() ) && $model->save() )
        {
            Yii::$app->session->setFlash( 'success', 'Deal created.' );
            return $this->redirect( ['index'] );
        }
        return $this->render( 'create', ['model' => $model] );
    }

    public function actionUpdate( int $id ): string|\yii\web\Response
    {
        $model = $this->findModel( $id );
        if ( $model->load( Yii::$app->request->post() ) && $model->save() )
        {
            Yii::$app->session->setFlash( 'success', 'Deal updated.' );
            return $this->redirect( ['view', 'id' => $model->id] );
        }
        return $this->render( 'update', ['model' => $model] );
    }

    public function actionView( int $id ): string
    {
        return $this->render( 'view', ['model' => $this->findModel( $id )] );
    }

    public function actionDelete( int $id ): \yii\web\Response
    {
        $this->crmService->deleteDeal( $this->findModel( $id ) );
        Yii::$app->session->setFlash( 'success', 'Deal deleted.' );
        return $this->redirect( ['index'] );
    }

    public function actionWon( int $id ): \yii\web\Response
    {
        $this->crmService->findDeal( $id )?->markAsWon();
        Yii::$app->session->setFlash( 'success', 'Deal marked as won.' );
        return $this->redirect( ['view', 'id' => $id] );
    }

    public function actionLost( int $id ): \yii\web\Response
    {
        $this->crmService->findDeal( $id )?->markAsLost();
        Yii::$app->session->setFlash( 'success', 'Deal marked as lost.' );
        return $this->redirect( ['view', 'id' => $id] );
    }

    private function findModel( int $id ): Deal
    {
        $model = $this->crmService->findDeal( $id );
        if ( $model === null )
        {
            throw new NotFoundHttpException( 'Deal not found.' );
        }
        return $model;
    }
}
