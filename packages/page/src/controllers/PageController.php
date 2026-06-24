<?php

declare(strict_types=1);

namespace packages\page\src\controllers;

use packages\page\src\models\Page;
use packages\page\src\services\PageService;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class PageController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly PageService $pageService,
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
            'query' => Page::find()->orderBy( 'created_at DESC' ),
            'pagination' => ['pageSize' => 20],
        ] );

        return $this->render( 'index', ['dataProvider' => $dataProvider] );
    }

    public function actionCreate(): string|\yii\web\Response
    {
        $model = new Page();
        $templates = $this->pageService->getTemplates(
            Yii::$app->get( 'tenantContext' )?->getTenantId() ?? 0
        );

        if ( $model->load( Yii::$app->request->post() ) && $model->save() )
        {
            Yii::$app->session->setFlash( 'success', 'Page created.' );
            return $this->redirect( ['index'] );
        }

        return $this->render( 'create', ['model' => $model, 'templates' => $templates] );
    }

    public function actionUpdate( int $id ): string|\yii\web\Response
    {
        $model = $this->findModel( $id );
        $templates = $this->pageService->getTemplates(
            Yii::$app->get( 'tenantContext' )?->getTenantId() ?? 0
        );

        if ( $model->load( Yii::$app->request->post() ) && $model->save() )
        {
            Yii::$app->session->setFlash( 'success', 'Page updated.' );
            return $this->redirect( ['index'] );
        }

        return $this->render( 'update', ['model' => $model, 'templates' => $templates] );
    }

    public function actionView( int $id ): string
    {
        return $this->render( 'view', ['model' => $this->findModel( $id )] );
    }

    public function actionDelete( int $id ): \yii\web\Response
    {
        $this->pageService->delete( $this->findModel( $id ) );
        Yii::$app->session->setFlash( 'success', 'Page deleted.' );
        return $this->redirect( ['index'] );
    }

    private function findModel( int $id ): Page
    {
        $model = $this->pageService->findById( $id );
        if ( $model === null )
        {
            throw new NotFoundHttpException( 'Page not found.' );
        }
        return $model;
    }
}
