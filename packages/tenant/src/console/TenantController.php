<?php

declare(strict_types=1);

namespace packages\tenant\src\console;

use packages\tenant\src\models\Tenant;
use packages\tenant\src\services\TenantService;
use yii\console\Controller;
use yii\console\ExitCode;

class TenantController extends Controller
{
    public function __construct(
        $id,
        $module,
        private readonly TenantService $tenantService,
        $config = []
    ) {
        parent::__construct( $id, $module, $config );
    }

    public function actionCreate( string $name, string $domain, string $slug ): int
    {
        $tenant = $this->tenantService->create( [
            'name' => $name,
            'domain' => $domain,
            'slug' => $slug,
            'status' => Tenant::STATUS_ACTIVE,
        ] );

        if ( $tenant->hasErrors() )
        {
            $this->stderr( 'Failed to create tenant.' . PHP_EOL );
            foreach ( $tenant->errors as $errors )
            {
                foreach ( $errors as $error )
                {
                    $this->stderr( "  - {$error}" . PHP_EOL );
                }
            }
            return ExitCode::DATAERR;
        }

        $this->stdout( "Tenant created: {$tenant->name} (ID: {$tenant->id})" . PHP_EOL );
        return ExitCode::OK;
    }

    public function actionList(): int
    {
        $tenants = $this->tenantService->getAll();

        if ( empty( $tenants ) )
        {
            $this->stdout( 'No tenants found.' . PHP_EOL );
            return ExitCode::OK;
        }

        $this->stdout( sprintf( "%-5s %-30s %-30s %-20s %-10s\n", 'ID', 'Name', 'Domain', 'Slug', 'Status' ) );
        $this->stdout( str_repeat( '-', 95 ) . PHP_EOL );

        foreach ( $tenants as $tenant )
        {
            $status = $tenant->isActive() ? 'Active' : 'Inactive';
            $this->stdout( sprintf( "%-5d %-30s %-30s %-20s %-10s\n", $tenant->id, $tenant->name, $tenant->domain, $tenant->slug, $status ) );
        }

        return ExitCode::OK;
    }

    public function actionDelete( int $id ): int
    {
        $tenant = $this->tenantService->findById( $id );
        if ( $tenant === null )
        {
            $this->stderr( "Tenant not found." . PHP_EOL );
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $name = $tenant->name;
        $this->tenantService->delete( $tenant );
        $this->stdout( "Tenant deleted: {$name}" . PHP_EOL );
        return ExitCode::OK;
    }
}
