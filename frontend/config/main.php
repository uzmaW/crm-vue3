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
    'basePath' => dirname(__DIR__),
    'bootstrap' => ['log', 'tenant'],
    'controllerNamespace' => 'frontend\controllers',
    'modules' => [
        'page' => [
            'class' => \packages\page\src\PageModule::class,
        ],
        'face' => [
            'class' => \packages\face\src\FaceModule::class,
        ],
        'rag' => [
            'class' => \packages\rag\src\RagModule::class,
        ],
        'ai-chat' => [
            'class' => \packages\aichat\src\AiChatModule::class,
        ],
    ],
    'components' => [
        'request' => [
            'csrfParam' => '_csrf-frontend',
        ],
        'user' => [
            'identityClass' => \common\models\User::class,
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
                    'class' => \yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'errorHandler' => [
            'errorAction' => 'site/error',
        ],
        'tenantContext' => [
            'class' => \packages\tenant\src\TenantContext::class,
        ],
        'storageManager' => [
            'class' => \packages\upload\src\services\StorageManager::class,
            'diskConfigs' => [
                'local' => [
                    'driver' => 'local',
                    'root' => dirname(__DIR__) . '/web/uploads',
                    'base_url' => '/uploads',
                ],
            ],
        ],
        'uploadHandler' => [
            'class' => \packages\upload\src\services\UploadHandler::class,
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
