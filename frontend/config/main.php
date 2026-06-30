<?php

declare(strict_types=1);

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-frontend',
    'basePath' => dirname( __DIR__ ),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'frontend\controllers',
    'modules' => [
        'page' => [
            'class' => packages\page\src\PageModule::class,
        ],
        'face' => [
            'class' => packages\face\src\FaceModule::class,
        ],
        'rag' => [
            'class' => packages\rag\src\RagModule::class,
        ],
        'ai-chat' => [
            'class' => packages\aichat\src\AiChatModule::class,
        ],
    ],
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-frontend',
            'parsers' => [
                'application/json' => yii\web\JsonParser::class,
            ],
        ],
        'user' => [
            'identityClass' => common\models\User::class,
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-frontend', 'httpOnly' => true],
        ],
        'session' => [
            'name' => 'advanced-frontend',
        ],
        'log' => [
            'traceLevel' => YII_DEBUG ? 3 : 0,
            'targets' => [
                [
                    'class' => yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'tenantContext' => [
            'class' => packages\tenant\src\TenantContext::class,
        ],
        'storageManager' => [
            'class' => packages\upload\src\services\StorageManager::class,
            'diskConfigs' => [
                'local' => [
                    'driver' => 'local',
                    'root' => dirname( __DIR__ ) . '/web/uploads',
                    'base_url' => '/uploads',
                ],
            ],
        ],
        'uploadHandler' => [
            'class' => packages\upload\src\services\UploadHandler::class,
        ],
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
                // Vue SPA routes
                'vue' => 'vue/index',
                'vue/<action:catch-all>' => 'vue/catch-all',
                // Dashboard API
                'api/dashboard/stats' => 'api/dashboard/stats',
                'api/dashboard/modules' => 'api/dashboard/modules',
                // CRM API
                'api/crm/contacts' => 'api/crm/contacts',
                'api/crm/companies' => 'api/crm/companies',
                'api/crm/deals' => 'api/crm/deals',
                'api/crm/stats' => 'api/crm/stats',
                // AI Agents API
                'api/ai/stats' => 'api/ai/stats',
                'api/ai/agents' => 'api/ai/agents',
                'api/ai/agents/<id>' => 'api/ai/view',
                'api/ai/agents/<id>/conversations' => 'api/ai/conversations',
                'api/ai/conversations/<conversationId>/messages' => 'api/ai/messages',
                'api/ai/conversations/<conversationId>/send' => 'api/ai/send',
                'api/ai/agents/<agentId>/tasks' => 'api/ai/tasks',
                // AI Chat API
                'api/ai-chat/sessions' => 'api/ai-chat/sessions',
                'api/ai-chat/sessions/<sessionId>/messages' => 'api/ai-chat/messages',
                'api/ai-chat/sessions/<sessionId>/send' => 'api/ai-chat/send',
                // RAG API
                'api/rag/stats' => 'api/rag/stats',
                'api/rag/knowledge-bases' => 'api/rag/knowledge-bases',
                'api/rag/knowledge-bases/<kbId>/documents' => 'api/rag/documents',
                'api/rag/knowledge-bases/<kbId>/chats' => 'api/rag/chats',
                'api/rag/chats/<chatId>/messages' => 'api/rag/messages',
                'api/rag/chats/<chatId>/send' => 'api/rag/send',
                'api/rag/search' => 'api/rag/search',
                // User Management API
                'api/users' => 'api/users/index',
                'api/users/<id>' => 'api/users/view',
                'api/roles' => 'api/roles/index',
                'api/roles/<id>' => 'api/roles/view',
                'api/permissions' => 'api/roles/permissions',
            ],
        ],
    ],
    'params' => $params,
];
