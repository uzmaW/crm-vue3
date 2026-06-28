<?php

declare(strict_types=1);

namespace frontend\controllers\api;

use yii\rest\ActiveController;
use yii\filters\Cors;

class RagController extends ActiveController
{
    public $modelClass = 'packages\rag\src\models\KnowledgeBase';

    public function behaviors(): array
    {
        $behaviors = parent::behaviors();
        $behaviors['cors'] = ['class' => Cors::class];
        unset($behaviors['authenticator']);
        return $behaviors;
    }

    public function actions(): array
    {
        return [];
    }

    public function actionStats(): array
    {
        return [
            'totalKBs' => 8,
            'totalDocs' => 342,
            'totalChunks' => 12400,
            'readyKBs' => 6,
            'totalChats' => 891,
        ];
    }

    public function actionKnowledgeBases(): array
    {
        return [
            'items' => [
                ['id' => 1, 'name' => 'Product Documentation', 'description' => 'Complete product guides and API docs', 'document_count' => 156, 'chunk_count' => 4500, 'chats_count' => 234, 'status' => 'ready'],
                ['id' => 2, 'name' => 'Company Wiki', 'description' => 'Internal knowledge and policies', 'document_count' => 89, 'chunk_count' => 2100, 'chats_count' => 156, 'status' => 'ready'],
                ['id' => 3, 'name' => 'Customer Support FAQ', 'description' => 'Common questions and resolutions', 'document_count' => 67, 'chunk_count' => 890, 'chats_count' => 345, 'status' => 'ready'],
                ['id' => 4, 'name' => 'Research Papers', 'description' => 'Academic papers and findings', 'document_count' => 45, 'chunk_count' => 1800, 'chats_count' => 67, 'status' => 'ready'],
            ],
        ];
    }

    public function actionDocuments($kbId): array
    {
        return [
            'items' => [
                ['id' => 1, 'title' => 'Getting Started Guide', 'type' => 'text', 'chunk_count' => 45, 'status' => 'indexed', 'time' => '2 hours ago'],
                ['id' => 2, 'title' => 'API Reference v2', 'type' => 'file', 'chunk_count' => 120, 'status' => 'indexed', 'time' => '1 day ago'],
                ['id' => 3, 'title' => 'Video Tutorials', 'type' => 'url', 'chunk_count' => 34, 'status' => 'indexed', 'time' => '3 days ago'],
            ],
        ];
    }

    public function actionChats($kbId): array
    {
        return [
            'items' => [
                ['id' => 1, 'title' => 'How to integrate API?', 'messages_count' => 12, 'time' => '2 hours ago'],
                ['id' => 2, 'title' => 'Feature comparison', 'messages_count' => 8, 'time' => '1 day ago'],
            ],
        ];
    }

    public function actionMessages($chatId): array
    {
        return [
            'items' => [
                ['id' => 1, 'role' => 'user', 'content' => 'How do I authenticate with the API?', 'time' => '10:00 AM'],
                ['id' => 2, 'role' => 'assistant', 'content' => 'Based on the documentation, here is how to authenticate...', 'time' => '10:00 AM', 'sources' => ['API Reference v2', 'Getting Started Guide']],
            ],
        ];
    }

    public function actionSend($chatId): array
    {
        $content = \Yii::$app->request->post('content', '');
        return [
            'userMessage' => ['id' => time(), 'role' => 'user', 'content' => $content, 'time' => date('g:i A')],
            'assistantMessage' => [
                'id' => time() + 1,
                'role' => 'assistant',
                'content' => 'Based on the knowledge base documents, here is what I found regarding your question.',
                'time' => date('g:i A'),
                'sources' => ['Getting Started Guide'],
            ],
        ];
    }

    public function actionSearch(): array
    {
        $query = \Yii::$app->request->get('q', '');
        return [
            'results' => [
                ['title' => 'API Authentication Guide', 'content' => 'To authenticate with the API...', 'score' => 0.95, 'kb_name' => 'Product Documentation', 'doc_type' => 'text', 'chunk_index' => 12, 'total_chunks' => 45],
                ['title' => 'Getting Started', 'content' => 'This section covers the basics...', 'score' => 0.87, 'kb_name' => 'Product Documentation', 'doc_type' => 'text', 'chunk_index' => 3, 'total_chunks' => 28],
            ],
        ];
    }
}
