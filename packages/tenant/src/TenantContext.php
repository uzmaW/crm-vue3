<?php

declare(strict_types=1);

namespace packages\tenant\src;

use packages\tenant\src\models\Tenant;
use yii\base\Component;
use yii\base\InvalidConfigException;

/**
 * TenantContext stores the current tenant for the request lifecycle.
 */
class TenantContext extends Component
{
    private ?Tenant $_tenant = null;

    public function getTenant(): ?Tenant
    {
        return $this->_tenant;
    }

    public function setTenant( Tenant $tenant ): void
    {
        $this->_tenant = $tenant;
    }

    public function getTenantId(): ?int
    {
        return $this->_tenant?->id;
    }

    public function getTenantOrFail(): Tenant
    {
        if ( $this->_tenant === null )
        {
            throw new InvalidConfigException( 'No tenant has been set in TenantContext.' );
        }
        return $this->_tenant;
    }

    public function hasTenant(): bool
    {
        return $this->_tenant !== null;
    }

    public function clear(): void
    {
        $this->_tenant = null;
    }
}
