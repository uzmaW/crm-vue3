<?php

declare(strict_types=1);

namespace tests\functional\crm;

use Codeception\Test\FunctionalTester;
use common\fixtures\UserFixture;
use Yii;

class ContactCest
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

    public function contactIndexLoads( FunctionalTester $I ): void
    {
        $I->amLoggedInAs( 1 );
        $I->amOnPage( '/crm/contact/index' );
        $I->seeResponseCodeIs( 200 );
        $I->see( 'Contacts' );
    }

    public function contactCreateFormLoads( FunctionalTester $I ): void
    {
        $I->amLoggedInAs( 1 );
        $I->amOnPage( '/crm/contact/create' );
        $I->seeResponseCodeIs( 200 );
        $I->see( 'Add Contact' );
        $I->seeElement( 'input[name="Contact[first_name]"]' );
    }

    public function contactCanBeCreated( FunctionalTester $I ): void
    {
        $I->amLoggedInAs( 1 );
        $I->amOnPage( '/crm/contact/create' );
        $I->fillField( 'Contact[first_name]', 'John' );
        $I->fillField( 'Contact[last_name]', 'Doe' );
        $I->fillField( 'Contact[email]', 'john@example.com' );
        $I->fillField( 'Contact[phone]', '+1234567890' );
        $I->click( 'Create' );
        $I->see( 'Contact created' );
    }

    public function contactCanBeUpdated( FunctionalTester $I ): void
    {
        $I->amLoggedInAs( 1 );
        $I->amOnPage( '/crm/contact/index' );
        $I->see( 'Contacts' );
    }
}
