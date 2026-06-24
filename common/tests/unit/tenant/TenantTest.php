<?php

declare(strict_types=1);

namespace tests\unit\tenant;

use Codeception\Test\Unit;
use packages\tenant\src\models\Tenant;
use packages\tenant\src\services\TenantService;
use packages\tenant\src\TenantContext;

class TenantTest extends Unit
{
    private TenantService $tenantService;

    protected function _before(): void
    {
        $this->tenantService = new TenantService();
    }

    public function testTenantCanBeCreated(): void
    {
        $tenant = new Tenant();
        $tenant->name = 'Test Company';
        $tenant->domain = 'test.example.com';
        $tenant->slug = 'test-company';
        $tenant->status = Tenant::STATUS_ACTIVE;

        $this->assertTrue( $tenant->validate( ['name'] ) );
        $this->assertTrue( $tenant->validate( ['domain'] ) );
        $this->assertTrue( $tenant->validate( ['slug'] ) );
    }

    public function testTenantFindByDomain(): void
    {
        $found = Tenant::findByDomain( 'nonexistent.example.com' );
        $this->assertNull( $found );
    }

    public function testTenantFindBySlug(): void
    {
        $found = Tenant::findBySlug( 'nonexistent' );
        $this->assertNull( $found );
    }

    public function testTenantIsActive(): void
    {
        $tenant = new Tenant();
        $tenant->status = Tenant::STATUS_ACTIVE;
        $this->assertTrue( $tenant->isActive() );

        $tenant->status = Tenant::STATUS_INACTIVE;
        $this->assertFalse( $tenant->isActive() );
    }

    public function testTenantSettings(): void
    {
        $tenant = new Tenant();
        $tenant->setSetting( 'theme', 'dark' );
        $this->assertEquals( 'dark', $tenant->getSetting( 'theme' ) );
        $this->assertEquals( 'default', $tenant->getSetting( 'nonexistent', 'default' ) );
    }

    public function testTenantContextStoresTenant(): void
    {
        $context = new TenantContext();
        $this->assertFalse( $context->hasTenant() );
        $this->assertNull( $context->getTenant() );

        $tenant = new Tenant();
        $tenant->id = 1;
        $context->setTenant( $tenant );

        $this->assertTrue( $context->hasTenant() );
        $this->assertEquals( 1, $context->getTenantId() );
    }

    public function testTenantContextThrowsOnNull(): void
    {
        $this->expectException( \yii\base\InvalidConfigException::class );
        $context = new TenantContext();
        $context->getTenantOrFail();
    }

    public function testTenantServiceGetAll(): void
    {
        $service = new TenantService();
        $result = $service->getAll();
        $this->assertIsArray( $result );
    }

    public function testTenantValidationRequiresFields(): void
    {
        $tenant = new Tenant();
        $this->assertFalse( $tenant->validate() );
        $this->assertArrayHasKey( 'name', $tenant->errors );
        $this->assertArrayHasKey( 'domain', $tenant->errors );
        $this->assertArrayHasKey( 'slug', $tenant->errors );
    }
}
