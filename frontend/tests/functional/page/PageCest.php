<?php

declare(strict_types=1);

namespace tests\functional\page;

use Codeception\Test\FunctionalTester;
use common\fixtures\UserFixture;
use Yii;

class PageCest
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

    public function pageIndexLoads( FunctionalTester $I ): void
    {
        $I->amLoggedInAs( 1 );
        $I->amOnPage( '/page/page/index' );
        $I->seeResponseCodeIs( 200 );
        $I->see( 'Pages' );
    }

    public function pageCreateFormLoads( FunctionalTester $I ): void
    {
        $I->amLoggedInAs( 1 );
        $I->amOnPage( '/page/page/create' );
        $I->seeResponseCodeIs( 200 );
        $I->see( 'Create Page' );
        $I->seeElement( 'input[name="Page[title]"]' );
        $I->seeElement( 'input[name="Page[slug]"]' );
    }

    public function pageCanBeCreated( FunctionalTester $I ): void
    {
        $I->amLoggedInAs( 1 );
        $I->amOnPage( '/page/page/create' );
        $I->fillField( 'Page[title]', 'Test Page' );
        $I->fillField( 'Page[slug]', 'test-page' );
        $I->selectOption( 'Page[status]', 'draft' );
        $I->fillField( 'Page[content]', 'This is test content' );
        $I->click( 'Create' );
        $I->see( 'Page created' );
    }
}
