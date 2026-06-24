<?php

declare(strict_types=1);

namespace packages\crm\src\controllers;

use packages\crm\src\models\Contact;
use packages\crm\src\services\CrmService;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class ContactController extends Controller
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
            'query' => Contact::find()->with( 'company' )->orderBy( 'first_name' ),
        ] );
        return $this->render( 'index', ['dataProvider' => $dataProvider] );
    }

    public function actionCreate(): string|\yii\web\Response
    {
        $model = new Contact();
        if ( $model->load( Yii::$app->request->post() ) && $model->save() )
        {
            Yii::$app->session->setFlash( 'success', 'Contact created.' );
            return $this->redirect( ['index'] );
        }
        return $this->render( 'create', ['model' => $model] );
    }

    public function actionUpdate( int $id ): string|\yii\web\Response
    {
        $model = $this->findModel( $id );
        if ( $model->load( Yii::$app->request->post() ) && $model->save() )
        {
            Yii::$app->session->setFlash( 'success', 'Contact updated.' );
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
        $this->crmService->deleteContact( $this->findModel( $id ) );
        Yii::$app->session->setFlash( 'success', 'Contact deleted.' );
        return $this->redirect( ['index'] );
    }

    private function findModel( int $id ): Contact
    {
        $model = $this->crmService->findContact( $id );
        if ( $model === null )
        {
            throw new NotFoundHttpException( 'Contact not found.' );
        }
        return $model;
    }
}
