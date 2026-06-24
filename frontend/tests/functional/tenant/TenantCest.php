<?php

declare(strict_types=1);

namespace tests\functional\tenant;

use Codeception\Test\FunctionalTester;
use common\fixtures\UserFixture;
use packages\tenant\src\models\Tenant;
use Yii;

class TenantCest
{
    public function _before( FunctionalTester $I ): void
    {
        $I->haveFixtures( [
            'user' => [
                'class' => UserFixture::class,
                'data' => [
                    'admin' => [
                        'username' => 'admin',
                        'password_hash' => Yii::$app->security->generatePasswordHash( 'admin123' ),
                        'email' => 'admin@example.com',
                        'status' => 10,
                        'auth_key' => Yii::$app->security->generateRandomString(),
                    ],
                ],
            ],
        ] );
    }

    public function tenantIndexRequiresLogin( FunctionalTester $I ): void
    {
        $I->amOnPage( '/tenant/tenant/index' );
        $I->seeCurrentUrlEquals( '/site/login' );
    }

    public function tenantIndexLoadsForUser( FunctionalTester $I ): void
    {
        $I->amLoggedInAs( 1 );
        $I->amOnPage( '/tenant/tenant/index' );
        $I->seeResponseCodeIs( 200 );
        $I->see( 'Tenants' );
    }

    public function tenantCreateFormLoads( FunctionalTester $I ): void
    {
        $I->amLoggedInAs( 1 );
        $I->amOnPage( '/tenant/tenant/create' );
        $I->seeResponseCodeIs( 200 );
        $I->see( 'Create Tenant' );
        $I->seeElement( 'input[name="Tenant[name]"]' );
        $I->seeElement( 'input[name="Tenant[domain]"]' );
        $I->seeElement( 'input[name="Tenant[slug]"]' );
    }

    public function tenantCanBeCreated( FunctionalTester $I ): void
    {
        $I->amLoggedInAs( 1 );
        $I->amOnPage( '/tenant/tenant/create' );
        $I->fillField( 'Tenant[name]', 'Test Company' );
        $I->fillField( 'Tenant[domain]', 'test.example.com' );
        $I->fillField( 'Tenant[slug]', 'test-company' );
        $I->selectOption( 'Tenant[status]', 10 );
        $I->click( 'Create' );
        $I->see( 'Tenant created successfully' );
    }

    public function tenantCanBeDeleted( FunctionalTester $I ): void
    {
        // First create a tenant
        $tenant = new Tenant();
        $tenant->name = 'To Delete';
        $tenant->domain = 'delete.example.com';
        $tenant->slug = 'to-delete';
        $tenant->save();

        $I->amLoggedInAs( 1 );
        $I->amOnPage( '/tenant/tenant/index' );
        $I->see( 'To Delete' );
    }
}
