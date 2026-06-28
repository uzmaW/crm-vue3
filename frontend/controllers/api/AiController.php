<?php

declare(strict_types=1);

namespace frontend\controllers\api;

use yii\rest\ActiveController;
use yii\filters\Cors;

class AiController extends ActiveController
{
    public $modelClass = 'packages\ai\src\models\Agent';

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
            'totalAgents' => 12,
            'activeAgents' => 9,
            'totalConversations' => 1247,
            'totalTasks' => 3891,
            'successRate' => 96,
            'avgResponseTime' => '1.2s',
        ];
    }

    public function actionAgents(): array
    {
        return [
            'items' => [
                ['id' => 1, 'name' => 'Sales Assistant', 'provider' => 'openai', 'model' => 'gpt-4o', 'system_prompt' => 'You are a sales expert helping close deals.', 'status' => 'active', 'conversations_count' => 342, 'tasks_count' => 891],
                ['id' => 2, 'name' => 'Support Agent', 'provider' => 'openai', 'model' => 'gpt-4o-mini', 'system_prompt' => 'You are a customer support agent.', 'status' => 'active', 'conversations_count' => 567, 'tasks_count' => 1203],
                ['id' => 3, 'name' => 'Code Reviewer', 'provider' => 'ollama', 'model' => 'codellama', 'system_prompt' => 'You review code for bugs.', 'status' => 'active', 'conversations_count' => 89, 'tasks_count' => 456],
                ['id' => 4, 'name' => 'Content Writer', 'provider' => 'openai', 'model' => 'gpt-4o', 'system_prompt' => 'You create marketing content.', 'status' => 'active', 'conversations_count' => 234, 'tasks_count' => 678],
            ],
        ];
    }

    public function actionView($id): array
    {
        return [
            'id' => $id,
            'name' => 'Sales Assistant',
            'provider' => 'openai',
            'model' => 'gpt-4o',
            'system_prompt' => 'You are a sales expert helping close deals and manage CRM pipelines.',
            'status' => 'active',
            'conversations_count' => 342,
            'tasks_count' => 891,
            'success_rate' => 96,
            'created_at' => '2024-01-15',
            'last_active' => '5 min ago',
        ];
    }

    public function actionConversations($id): array
    {
        return [
            'items' => [
                ['id' => 1, 'title' => 'Q4 Pipeline Review', 'messages_count' => 24, 'time' => '2 hours ago'],
                ['id' => 2, 'title' => 'Deal strategy for Acme Corp', 'messages_count' => 18, 'time' => '5 hours ago'],
                ['id' => 3, 'title' => 'Lead scoring discussion', 'messages_count' => 12, 'time' => '1 day ago'],
            ],
        ];
    }

    public function actionMessages($conversationId): array
    {
        return [
            'items' => [
                ['id' => 1, 'role' => 'user', 'content' => 'What are our top deals this quarter?', 'time' => '2:30 PM'],
                ['id' => 2, 'role' => 'assistant', 'content' => 'Based on your CRM data, here are the top deals for Q4...', 'time' => '2:30 PM', 'tokens' => 156],
            ],
        ];
    }

    public function actionSend($conversationId): array
    {
        $content = \Yii::$app->request->post('content', '');
        return [
            'userMessage' => ['id' => time(), 'role' => 'user', 'content' => $content, 'time' => date('g:i A')],
            'assistantMessage' => ['id' => time() + 1, 'role' => 'assistant', 'content' => 'This is a simulated AI response. In production, this would call the AI provider API.', 'time' => date('g:i A'), 'tokens' => 50],
        ];
    }

    public function actionTasks($agentId): array
    {
        return [
            'items' => [
                ['id' => 1, 'title' => 'Generate sales report', 'type' => 'completion', 'status' => 'completed', 'duration' => '3.2s', 'time' => '1 hour ago'],
                ['id' => 2, 'title' => 'Analyze deal pipeline', 'type' => 'chat', 'status' => 'completed', 'duration' => '1.8s', 'time' => '3 hours ago'],
                ['id' => 3, 'title' => 'Draft follow-up emails', 'type' => 'completion', 'status' => 'running', 'duration' => '...', 'time' => '5 min ago'],
            ],
        ];
    }
}
