<?php

declare(strict_types=1);

namespace frontend\controllers\api;

use yii\rest\ActiveController;
use yii\filters\Cors;

class AiChatController extends ActiveController
{
    public $modelClass = 'packages\aichat\src\models\AiChatSession';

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

    public function actionSessions(): array
    {
        return [
            'items' => [
                ['id' => 1, 'title' => 'Research Assistant', 'provider' => 'openai', 'model' => 'gpt-4o', 'messages_count' => 89, 'time' => '2 hours ago'],
                ['id' => 2, 'title' => 'Code Helper', 'provider' => 'ollama', 'model' => 'codellama', 'messages_count' => 156, 'time' => '1 day ago'],
                ['id' => 3, 'title' => 'Writing Coach', 'provider' => 'openai', 'model' => 'gpt-4o-mini', 'messages_count' => 45, 'time' => '3 days ago'],
            ],
        ];
    }

    public function actionMessages($sessionId): array
    {
        return [
            'items' => [
                ['id' => 1, 'role' => 'user', 'content' => 'Hello! Can you help me with a task?', 'time' => '10:00 AM'],
                ['id' => 2, 'role' => 'assistant', 'content' => 'Hello! I\'m your AI assistant. How can I help you today?', 'time' => '10:00 AM'],
            ],
        ];
    }

    public function actionSend($sessionId): array
    {
        $content = \Yii::$app->request->post('content', '');
        return [
            'userMessage' => ['id' => time(), 'role' => 'user', 'content' => $content, 'time' => date('g:i A')],
            'assistantMessage' => ['id' => time() + 1, 'role' => 'assistant', 'content' => 'This is a simulated AI response from the AI Chat module.', 'time' => date('g:i A')],
        ];
    }
}
