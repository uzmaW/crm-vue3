<?php

declare(strict_types=1);

namespace packages\tenant\src\interfaces;

use packages\tenant\src\models\Tenant;

interface TenantResolverInterface
{
    /**
     * Resolve tenant from request context (domain, header, session, etc.).
     */
    public function resolve(): ?Tenant;
}
