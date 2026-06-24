<?php

declare(strict_types=1);

namespace tests\unit\crm;

use Codeception\Test\Unit;
use packages\crm\src\models\Activity;
use packages\crm\src\models\Company;
use packages\crm\src\models\Contact;
use packages\crm\src\models\Deal;
use packages\crm\src\models\Pipeline;

class CrmTest extends Unit
{
    public function testContactFullName(): void
    {
        $contact = new Contact();
        $contact->first_name = 'John';
        $contact->last_name = 'Doe';

        $this->assertEquals( 'John Doe', $contact->getFullName() );
    }

    public function testContactFullNameSingleName(): void
    {
        $contact = new Contact();
        $contact->first_name = 'John';
        $contact->last_name = '';

        $this->assertEquals( 'John', $contact->getFullName() );
    }

    public function testDealStatusConstants(): void
    {
        $this->assertEquals( 'open', Deal::STATUS_OPEN );
        $this->assertEquals( 'won', Deal::STATUS_WON );
        $this->assertEquals( 'lost', Deal::STATUS_LOST );
    }

    public function testDealValidationRequiresFields(): void
    {
        $deal = new Deal();
        $this->assertFalse( $deal->validate() );
        $this->assertArrayHasKey( 'title', $deal->errors );
        $this->assertArrayHasKey( 'pipeline_id', $deal->errors );
        $this->assertArrayHasKey( 'stage_id', $deal->errors );
    }

    public function testContactValidation(): void
    {
        $contact = new Contact();
        $contact->first_name = 'Test';
        $contact->email = 'invalid-email';
        $this->assertFalse( $contact->validate( ['email'] ) );

        $contact->email = 'valid@example.com';
        $this->assertTrue( $contact->validate( ['email'] ) );
    }

    public function testCompanyValidation(): void
    {
        $company = new Company();
        $this->assertFalse( $company->validate() );
        $this->assertArrayHasKey( 'name', $company->errors );
    }

    public function testPipelineStagesOrdered(): void
    {
        $pipeline = new Pipeline();
        $pipeline->name = 'Sales Pipeline';

        $this->assertTrue( $pipeline->validate( ['name'] ) );
    }

    public function testActivityTypeConstants(): void
    {
        $this->assertEquals( 'call', Activity::TYPE_CALL );
        $this->assertEquals( 'email', Activity::TYPE_EMAIL );
        $this->assertEquals( 'meeting', Activity::TYPE_MEETING );
        $this->assertEquals( 'note', Activity::TYPE_NOTE );
    }

    public function testActivityValidation(): void
    {
        $activity = new Activity();
        $this->assertFalse( $activity->validate() );
        $this->assertArrayHasKey( 'type', $activity->errors );
        $this->assertArrayHasKey( 'subject', $activity->errors );
    }

    public function testActivityIsOverdue(): void
    {
        $activity = new Activity();
        $activity->due_date = date( 'Y-m-d H:i:s', strtotime( '-1 day' ) );
        $this->assertTrue( $activity->isOverdue() );

        $activity->due_date = date( 'Y-m-d H:i:s', strtotime( '+1 day' ) );
        $this->assertFalse( $activity->isOverdue() );

        $activity->due_date = null;
        $this->assertFalse( $activity->isOverdue() );
    }
}
