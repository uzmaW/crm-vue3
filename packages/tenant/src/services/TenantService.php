<?php

declare(strict_types=1);

namespace packages\tenant\src\services;

use packages\tenant\src\interfaces\TenantServiceInterface;
use packages\tenant\src\models\Tenant;

class TenantService implements TenantServiceInterface
{
    public function findById( int $id ): ?Tenant
    {
        return Tenant::findOne( $id );
    }

    public function findByDomain( string $domain ): ?Tenant
    {
        return Tenant::findByDomain( $domain );
    }

    public function findBySlug( string $slug ): ?Tenant
    {
        return Tenant::findBySlug( $slug );
    }

    public function create( array $data ): Tenant
    {
        $tenant = new Tenant();
        $tenant->load( $data, '' );
        $tenant->save();
        return $tenant;
    }

    public function update( Tenant $tenant, array $data ): bool
    {
        $tenant->load( $data, '' );
        return $tenant->save();
    }

    public function delete( Tenant $tenant ): bool
    {
        return $tenant->delete() !== false;
    }

    public function getAll(): array
    {
        return Tenant::find()->orderBy( 'name' )->all();
    }

    public function getActive(): array
    {
        return Tenant::find()
            ->where( ['status' => Tenant::STATUS_ACTIVE] )
            ->orderBy( 'name' )
            ->all();
    }
}
