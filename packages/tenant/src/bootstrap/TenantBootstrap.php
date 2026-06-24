<?php

declare(strict_types=1);

namespace packages\tenant\src\bootstrap;

use packages\tenant\src\models\Tenant;
use packages\tenant\src\resolvers\DomainTenantResolver;
use packages\tenant\src\TenantContext;
use yii\base\BootstrapInterface;

class TenantBootstrap implements BootstrapInterface
{
    public function bootstrap( $app ): void
    {
        // Register tenant context as application component
        $app->set( 'tenantContext', [
            'class' => TenantContext::class,
        ] );

        // Only resolve tenant in web applications
        if ( $app instanceof \yii\web\Application )
        {
            $this->resolveTenant( $app );
        }
    }

    private function resolveTenant( \yii\web\Application $app ): void
    {
        /** @var TenantContext $context */
        $context = $app->get( 'tenantContext' );

        // Allow tenant to be set via header (API) or domain
        $headerTenantId = $app->request->getHeaders()->get( 'X-Tenant-Id' );
        if ( $headerTenantId !== null )
        {
            $tenant = Tenant::findOne( (int) $headerTenantId );
            if ( $tenant !== null && $tenant->isActive() )
            {
                $context->setTenant( $tenant );
                return;
            }
        }

        // Resolve from domain
        $resolver = new DomainTenantResolver( $app->request );
        $tenant = $resolver->resolve();
        if ( $tenant !== null && $tenant->isActive() )
        {
            $context->setTenant( $tenant );
        }
    }
}
