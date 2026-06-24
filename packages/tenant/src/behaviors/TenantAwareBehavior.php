<?php

declare(strict_types=1);

namespace packages\tenant\src\behaviors;

use packages\tenant\src\TenantContext;
use Yii;
use yii\base\Behavior;
use yii\db\ActiveQuery;
use yii\db\ActiveRecord;

/**
 * TenantAwareBehavior automatically scopes queries by tenant_id
 * and sets tenant_id on insert.
 */
class TenantAwareBehavior extends Behavior
{
    public bool $setTenantOnInsert = true;

    public function events(): array
    {
        return [
            ActiveRecord::EVENT_BEFORE_INSERT => 'beforeInsert',
        ];
    }

    public function beforeInsert(): void
    {
        if ( $this->setTenantOnInsert )
        {
            $this->owner->tenant_id = $this->getTenantId();
        }
    }

    /**
     * Scopes a query to the current tenant.
     */
    public function tenantScope( ActiveQuery $query ): ActiveQuery
    {
        $tenantId = $this->getTenantId();
        if ( $tenantId !== null )
        {
            $query->andWhere( ['tenant_id' => $tenantId] );
        }
        return $query;
    }

    private function getTenantId(): ?int
    {
        /** @var TenantContext $context */
        $context = Yii::$app->get( 'tenantContext' );
        return $context->getTenantId();
    }
}
