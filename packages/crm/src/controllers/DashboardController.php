<?php

declare(strict_types=1);

namespace packages\crm\src\controllers;

use packages\crm\src\services\CrmService;
use Yii;
use yii\web\Controller;

class DashboardController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly CrmService $crmService,
        $config = []
    ) {
        parent::__construct( $id, $module, $config );
    }

    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => \yii\filters\AccessControl::class,
                'rules' => [['allow' => true, 'roles' => ['@']]],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $tenantId = Yii::$app->get( 'tenantContext' )?->getTenantId() ?? 0;
        $stats = $this->crmService->getDashboardStats( $tenantId );

        return $this->render( 'index', ['stats' => $stats] );
    }
}
