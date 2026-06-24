<?php

declare(strict_types=1);

namespace packages\aichat\src\controllers;

use packages\ai\src\services\AiProviderFactory;
use packages\aichat\src\models\AiChatSession;
use packages\aichat\src\services\AiChatService;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class ChatController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly AiChatService $chatService,
        private readonly AiProviderFactory $providerFactory,
        $config = []
    ) {
        parent::__construct( $id, $module, $config );
    }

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
        $sessions = $this->chatService->getSessions(
            Yii::$app->get( 'tenantContext' )?->getTenantId() ?? 0,
            Yii::$app->user->id
        );

        return $this->render( 'index', ['sessions' => $sessions] );
    }

    public function actionNew(): string|\yii\web\Response
    {
        $provider = Yii::$app->request->post( 'provider', 'openai' );
        $model = Yii::$app->request->post( 'model', 'gpt-4' );
        $systemPrompt = Yii::$app->request->post( 'system_prompt', 'You are a helpful AI assistant.' );

        $session = $this->chatService->createSession(
            Yii::$app->get( 'tenantContext' )?->getTenantId() ?? 0,
            Yii::$app->user->id,
            $provider,
            $model,
            $systemPrompt
        );

        return $this->redirect( ['chat', 'id' => $session->id] );
    }

    public function actionChat( int $id ): string|\yii\web\Response
    {
        $session = AiChatSession::findOne( $id );
        if ( $session === null )
        {
            throw new NotFoundHttpException( 'Chat session not found.' );
        }

        if ( Yii::$app->request->isPost )
        {
            $message = Yii::$app->request->post( 'message', '' );
            if ( !empty( $message ) )
            {
                $this->chatService->sendMessage( $session, $message );
                return $this->redirect( ['chat', 'id' => $id] );
            }
        }

        $messages = $this->chatService->getMessages( $id );
        return $this->render( 'chat', [
            'session' => $session,
            'messages' => $messages,
        ] );
    }
}
