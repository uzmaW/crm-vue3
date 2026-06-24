<?php

declare(strict_types=1);

namespace packages\tenant\src\resolvers;

use packages\tenant\src\interfaces\TenantResolverInterface;
use packages\tenant\src\models\Tenant;
use yii\web\Request;

class DomainTenantResolver implements TenantResolverInterface
{
    private Request $request;

    private array $mappedDomains;

    /**
     * @param array $mappedDomains map of domain => tenant_slug for local/dev
     */
    public function __construct( Request $request, array $mappedDomains = [] )
    {
        $this->request = $request;
        $this->mappedDomains = $mappedDomains;
    }

    public function resolve(): ?Tenant
    {
        $host = $this->request->getHostName();

        // Check mapped domains first (for dev environments)
        if ( isset( $this->mappedDomains[$host] ) )
        {
            return Tenant::findBySlug( $this->mappedDomains[$host] );
        }

        // Try direct domain lookup
        $tenant = Tenant::findByDomain( $host );
        if ( $tenant !== null )
        {
            return $tenant;
        }

        // For subdomain-based tenancy: {tenant_slug}.example.com
        $parts = explode( '.', $host );
        if ( count( $parts ) > 2 )
        {
            $slug = $parts[0];
            return Tenant::findBySlug( $slug );
        }

        return null;
    }
}
