<?php

declare(strict_types=1);

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php'
);

return [
    'id' => 'app-backend',
    'basePath' => dirname( __DIR__ ),
    'controllerNamespace' => 'backend\controllers',
    'bootstrap' => ['log', 'tenant'],
    'modules' => [
        'tenant' => [
            'class' => packages\tenant\src\TenantModule::class,
        ],
        'upload' => [
            'class' => packages\upload\src\UploadModule::class,
        ],
        'page' => [
            'class' => packages\page\src\PageModule::class,
        ],
        'crm' => [
            'class' => packages\crm\src\CrmModule::class,
        ],
        'ai' => [
            'class' => packages\ai\src\AiModule::class,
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
            'csrfParam' => '_csrf-backend',
        ],
        'user' => [
            'identityClass' => common\models\User::class,
            'enableAutoLogin' => true,
            'identityCookie' => ['name' => '_identity-backend', 'httpOnly' => true],
        ],
        'session' => [
            'name' => 'advanced-backend',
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
        'pageService' => [
            'class' => packages\page\src\services\PageService::class,
        ],
        'crmService' => [
            'class' => packages\crm\src\services\CrmService::class,
        ],
        'eventBroadcaster' => [
            'class' => packages\realtime\src\services\EventBroadcaster::class,
        ],
        'aiProviderFactory' => [
            'class' => packages\ai\src\services\AiProviderFactory::class,
        ],
        'conversationService' => [
            'class' => packages\ai\src\services\ConversationService::class,
        ],
        'taskExecutor' => [
            'class' => packages\ai\src\services\TaskExecutor::class,
        ],
        'tenantService' => [
            'class' => packages\tenant\src\services\TenantService::class,
        ],
        /*
        'urlManager' => [
            'enablePrettyUrl' => true,
            'showScriptName' => false,
            'rules' => [
            ],
        ],
        */
    ],
    'params' => $params,
];
