<?php

declare(strict_types=1);

namespace packages\crm\src\controllers;

use packages\crm\src\models\Company;
use packages\crm\src\services\CrmService;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class CompanyController extends Controller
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
            'query' => Company::find()->orderBy( 'name' ),
        ] );
        return $this->render( 'index', ['dataProvider' => $dataProvider] );
    }

    public function actionCreate(): string|\yii\web\Response
    {
        $model = new Company();
        if ( $model->load( Yii::$app->request->post() ) && $model->save() )
        {
            Yii::$app->session->setFlash( 'success', 'Company created.' );
            return $this->redirect( ['index'] );
        }
        return $this->render( 'create', ['model' => $model] );
    }

    public function actionUpdate( int $id ): string|\yii\web\Response
    {
        $model = $this->findModel( $id );
        if ( $model->load( Yii::$app->request->post() ) && $model->save() )
        {
            Yii::$app->session->setFlash( 'success', 'Company updated.' );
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
        $this->crmService->deleteCompany( $this->findModel( $id ) );
        Yii::$app->session->setFlash( 'success', 'Company deleted.' );
        return $this->redirect( ['index'] );
    }

    private function findModel( int $id ): Company
    {
        $model = $this->crmService->findCompany( $id );
        if ( $model === null )
        {
            throw new NotFoundHttpException( 'Company not found.' );
        }
        return $model;
    }
}
