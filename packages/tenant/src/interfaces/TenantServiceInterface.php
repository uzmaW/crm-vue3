<?php

declare(strict_types=1);

namespace packages\tenant\src\interfaces;

use packages\tenant\src\models\Tenant;

interface TenantServiceInterface
{
    public function findById( int $id ): ?Tenant;

    public function findByDomain( string $domain ): ?Tenant;

    public function findBySlug( string $slug ): ?Tenant;

    public function create( array $data ): Tenant;

    public function update( Tenant $tenant, array $data ): bool;

    public function delete( Tenant $tenant ): bool;

    public function getAll(): array;

    public function getActive(): array;
}
