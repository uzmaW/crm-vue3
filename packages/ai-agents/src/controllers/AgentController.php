<?php

declare(strict_types=1);

namespace packages\ai\src\controllers;

use packages\ai\src\models\Agent;
use packages\ai\src\models\Conversation;
use packages\ai\src\services\AiProviderFactory;
use packages\ai\src\services\ConversationService;
use packages\ai\src\services\TaskExecutor;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class AgentController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly ConversationService $conversationService,
        private readonly TaskExecutor $taskExecutor,
        private readonly AiProviderFactory $providerFactory,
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
            'query' => Agent::find()->orderBy( 'name' ),
        ] );
        return $this->render( 'index', ['dataProvider' => $dataProvider] );
    }

    public function actionCreate(): string|\yii\web\Response
    {
        $model = new Agent();
        if ( $model->load( Yii::$app->request->post() ) && $model->save() )
        {
            Yii::$app->session->setFlash( 'success', 'Agent created.' );
            return $this->redirect( ['index'] );
        }
        return $this->render( 'create', ['model' => $model] );
    }

    public function actionView( int $id ): string
    {
        $model = Agent::findOne( $id );
        if ( $model === null )
        {
            throw new NotFoundHttpException( 'Agent not found.' );
        }

        $conversations = $this->conversationService->getConversations(
            Yii::$app->get( 'tenantContext' )?->getTenantId() ?? 0,
            $id
        );

        return $this->render( 'view', ['model' => $model, 'conversations' => $conversations] );
    }

    public function actionChat( int $id ): string|\yii\web\Response
    {
        $agent = Agent::findOne( $id );
        if ( $agent === null )
        {
            throw new NotFoundHttpException( 'Agent not found.' );
        }

        $conversationId = Yii::$app->request->get( 'conversation_id' );
        $conversation = $conversationId
            ? Conversation::findOne( $conversationId )
            : $this->conversationService->createConversation(
                Yii::$app->get( 'tenantContext' )?->getTenantId() ?? 0,
                $agent->id,
                Yii::$app->user->id ?? null
            );

        if ( Yii::$app->request->isPost )
        {
            $message = Yii::$app->request->post( 'message', '' );
            if ( !empty( $message ) )
            {
                $this->conversationService->sendMessage( $conversation, $message );
                return $this->redirect( ['chat', 'id' => $id, 'conversation_id' => $conversation->id] );
            }
        }

        $messages = $this->conversationService->getMessages( $conversation->id );
        return $this->render( 'chat', [
            'agent' => $agent,
            'conversation' => $conversation,
            'messages' => $messages,
        ] );
    }

    public function actionDelete( int $id ): \yii\web\Response
    {
        $model = Agent::findOne( $id );
        if ( $model !== null )
        {
            $model->delete();
        }
        Yii::$app->session->setFlash( 'success', 'Agent deleted.' );
        return $this->redirect( ['index'] );
    }
}
