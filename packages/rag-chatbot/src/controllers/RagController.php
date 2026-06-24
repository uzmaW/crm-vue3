<?php

declare(strict_types=1);

namespace packages\rag\src\controllers;

use packages\rag\src\models\Chat;
use packages\rag\src\models\Document;
use packages\rag\src\models\KnowledgeBase;
use packages\rag\src\services\DocumentProcessor;
use packages\rag\src\services\RagChatService;
use Yii;
use yii\data\ActiveDataProvider;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class RagController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly RagChatService $ragChatService,
        private readonly DocumentProcessor $documentProcessor,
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
        $dataProvider = new ActiveDataProvider( [
            'query' => KnowledgeBase::find()->orderBy( 'name' ),
        ] );
        return $this->render( 'index', ['dataProvider' => $dataProvider] );
    }

    public function actionCreateKnowledgeBase(): string|\yii\web\Response
    {
        $model = new KnowledgeBase();
        $model->tenant_id = Yii::$app->get( 'tenantContext' )?->getTenantId() ?? 0;

        if ( $model->load( Yii::$app->request->post() ) && $model->save() )
        {
            Yii::$app->session->setFlash( 'success', 'Knowledge base created.' );
            return $this->redirect( ['index'] );
        }
        return $this->render( 'create-kb', ['model' => $model] );
    }

    public function actionKnowledgeBase( int $id ): string
    {
        $kb = KnowledgeBase::findOne( $id );
        if ( $kb === null )
        {
            throw new NotFoundHttpException( 'Knowledge base not found.' );
        }

        $documents = Document::find()
            ->where( ['knowledge_base_id' => $id] )
            ->orderBy( 'created_at DESC' )
            ->all();

        $chats = Chat::find()
            ->where( ['knowledge_base_id' => $id] )
            ->orderBy( 'created_at DESC' )
            ->all();

        return $this->render( 'knowledge-base', [
            'kb' => $kb,
            'documents' => $documents,
            'chats' => $chats,
        ] );
    }

    public function actionAddDocument( int $kbId ): string|\yii\web\Response
    {
        $kb = KnowledgeBase::findOne( $kbId );
        if ( $kb === null )
        {
            throw new NotFoundHttpException( 'Knowledge base not found.' );
        }

        if ( Yii::$app->request->isPost )
        {
            $title = Yii::$app->request->post( 'title', '' );
            $content = Yii::$app->request->post( 'content', '' );

            if ( !empty( $title ) && !empty( $content ) )
            {
                $doc = new Document();
                $doc->knowledge_base_id = $kbId;
                $doc->tenant_id = $kb->tenant_id;
                $doc->title = $title;
                $doc->content = $content;
                $doc->type = Document::TYPE_TEXT;
                $doc->status = 'pending';
                $doc->save();

                // Process document into chunks
                $chunks = $this->documentProcessor->process( $doc );

                // Update KB document count
                $kb->document_count = $kb->documents()->count();
                $kb->status = KnowledgeBase::STATUS_READY;
                $kb->save();

                Yii::$app->session->setFlash( 'success', "Document added with " . count( $chunks ) . " chunks." );
                return $this->redirect( ['knowledge-base', 'id' => $kbId] );
            }
        }

        return $this->render( 'add-document', ['kb' => $kb] );
    }

    public function actionChat( int $kbId, ?int $chatId = null ): string|\yii\web\Response
    {
        $kb = KnowledgeBase::findOne( $kbId );
        if ( $kb === null )
        {
            throw new NotFoundHttpException( 'Knowledge base not found.' );
        }

        $chat = $chatId
            ? Chat::findOne( $chatId )
            : $this->ragChatService->createChat(
                $kb->tenant_id,
                $kbId,
                Yii::$app->user->id ?? null
            );

        if ( Yii::$app->request->isPost )
        {
            $message = Yii::$app->request->post( 'message', '' );
            if ( !empty( $message ) )
            {
                $this->ragChatService->sendMessage( $chat, $message );
                return $this->redirect( ['chat', 'kbId' => $kbId, 'chatId' => $chat->id] );
            }
        }

        $messages = $this->ragChatService->getMessages( $chat->id );
        return $this->render( 'chat', [
            'kb' => $kb,
            'chat' => $chat,
            'messages' => $messages,
        ] );
    }
}
