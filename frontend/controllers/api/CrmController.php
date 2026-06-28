<?php

declare(strict_types=1);

namespace frontend\controllers\api;

use yii\rest\ActiveController;
use yii\filters\Cors;

class CrmController extends ActiveController
{
    public $modelClass = 'packages\crm\src\models\Contact';

    public function behaviors(): array
    {
        $behaviors = parent::behaviors();
        $behaviors['cors'] = [
            'class' => Cors::class,
        ];
        unset($behaviors['authenticator']);
        return $behaviors;
    }

    public function actions(): array
    {
        return [
            'index' => [
                'class' => 'yii\rest\IndexAction',
                'modelClass' => $this->modelClass,
            ],
            'view' => [
                'class' => 'yii\rest\ViewAction',
                'modelClass' => $this->modelClass,
            ],
        ];
    }

    public function actionStats(): array
    {
        return [
            'totalContacts' => 2847,
            'totalCompanies' => 156,
            'totalDeals' => 342,
            'totalRevenue' => 482000,
            'wonDeals' => 23,
            'winRate' => 67,
        ];
    }

    public function actionContacts(): array
    {
        return [
            'items' => [
                ['id' => 1, 'name' => 'Sarah Chen', 'email' => 'sarah@acme.com', 'company' => 'Acme Corp', 'phone' => '+1 (555) 123-4567', 'status' => 'active'],
                ['id' => 2, 'name' => 'Marcus Rivera', 'email' => 'marcus@techstart.io', 'company' => 'TechStart', 'phone' => '+1 (555) 234-5678', 'status' => 'active'],
                ['id' => 3, 'name' => 'Aisha Patel', 'email' => 'aisha@globalinc.com', 'company' => 'Global Inc', 'phone' => '+1 (555) 345-6789', 'status' => 'inactive'],
                ['id' => 4, 'name' => 'James Wilson', 'email' => 'james@dataflow.co', 'company' => 'DataFlow', 'phone' => '+1 (555) 456-7890', 'status' => 'active'],
                ['id' => 5, 'name' => 'Elena Kozlov', 'email' => 'elena@cloudbase.io', 'company' => 'CloudBase', 'phone' => '+1 (555) 567-8901', 'status' => 'active'],
            ],
        ];
    }

    public function actionCompanies(): array
    {
        return [
            'items' => [
                ['id' => 1, 'name' => 'Acme Corp', 'industry' => 'Technology', 'contacts' => 45, 'deals' => 12, 'revenue' => 125000],
                ['id' => 2, 'name' => 'TechStart', 'industry' => 'SaaS', 'contacts' => 28, 'deals' => 8, 'revenue' => 89000],
                ['id' => 3, 'name' => 'Global Inc', 'industry' => 'Finance', 'contacts' => 67, 'deals' => 15, 'revenue' => 234000],
                ['id' => 4, 'name' => 'DataFlow', 'industry' => 'Analytics', 'contacts' => 19, 'deals' => 5, 'revenue' => 67000],
                ['id' => 5, 'name' => 'CloudBase', 'industry' => 'Cloud Services', 'contacts' => 34, 'deals' => 9, 'revenue' => 156000],
            ],
        ];
    }

    public function actionDeals(): array
    {
        return [
            'items' => [
                ['id' => 1, 'title' => 'Enterprise License', 'amount' => 12500, 'contact' => 'Sarah Chen', 'stage' => 'Proposal', 'status' => 'open'],
                ['id' => 2, 'title' => 'SaaS Platform Deal', 'amount' => 8900, 'contact' => 'Marcus Rivera', 'stage' => 'Negotiation', 'status' => 'open'],
                ['id' => 3, 'title' => 'Consulting Package', 'amount' => 4200, 'contact' => 'Aisha Patel', 'stage' => 'Lead', 'status' => 'open'],
                ['id' => 4, 'title' => 'Annual Support', 'amount' => 15000, 'contact' => 'James Wilson', 'stage' => 'Closed Won', 'status' => 'won'],
                ['id' => 5, 'title' => 'Cloud Migration', 'amount' => 28000, 'contact' => 'Elena Kozlov', 'stage' => 'Proposal', 'status' => 'open'],
            ],
        ];
    }
}
