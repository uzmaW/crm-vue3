<?php

declare(strict_types=1);

$params = array_merge(
    require __DIR__ . '/../../common/config/params.php',
    require __DIR__ . '/../../common/config/params-local.php',
    require __DIR__ . '/params.php',
    require __DIR__ . '/params-local.php',
);

return [
    'id' => 'app-console',
    'basePath' => dirname( __DIR__ ),
    'bootstrap' => ['log'],
    'controllerNamespace' => 'console\controllers',
    'aliases' => [
        '@bower' => '@vendor/bower-asset',
        '@npm' => '@vendor/npm-asset',
        '@packages/tenant/src' => dirname(__DIR__, 2) . '/packages/tenant/src',
        '@packages/upload/src' => dirname(__DIR__, 2) . '/packages/upload/src',
        '@packages/page/src' => dirname(__DIR__, 2) . '/packages/page/src',
        '@packages/crm/src' => dirname(__DIR__, 2) . '/packages/crm/src',
        '@packages/realtime/src' => dirname(__DIR__, 2) . '/packages/realtime/src',
        '@packages/ai/src' => dirname(__DIR__, 2) . '/packages/ai-agents/src',
        '@packages/face/src' => dirname(__DIR__, 2) . '/packages/face-detection/src',
        '@packages/rag/src' => dirname(__DIR__, 2) . '/packages/rag-chatbot/src',
        '@packages/aichat/src' => dirname(__DIR__, 2) . '/packages/ai-chat/src',
    ],
    'controllerMap' => [
        'fixture' => [
            'class' => yii\console\controllers\FixtureController::class,
            'namespace' => 'common\fixtures',
        ],
        'tenant' => [
            'class' => packages\tenant\src\console\TenantController::class,
        ],
        'rt' => [
            'class' => packages\realtime\src\console\RtcController::class,
        ],
        'migrate' => [
            'class' => yii\console\controllers\MigrateController::class,
            'migrationPath' => [
                '@console/migrations',
            ],
            'migrationNamespaces' => [
                'packages\\tenant\\src\\migrations',
                'packages\\upload\\src\\migrations',
                'packages\\page\\src\\migrations',
                'packages\\crm\\src\\migrations',
                'packages\\realtime\\src\\migrations',
                'packages\\ai\\src\\migrations',
                'packages\\face\\src\\migrations',
                'packages\\rag\\src\\migrations',
                'packages\\aichat\\src\\migrations',
            ],
        ],
    ],
    'components' => [
        'log' => [
            'targets' => [
                [
                    'class' => yii\log\FileTarget::class,
                    'levels' => ['error', 'warning'],
                ],
            ],
        ],
        'tenantContext' => [
            'class' => packages\tenant\src\TenantContext::class,
        ],
        'tenantService' => [
            'class' => packages\tenant\src\services\TenantService::class,
        ],
    ],
    'params' => $params,
];
