<?php

declare(strict_types=1);

namespace packages\crm\src\services;

use packages\crm\src\models\Activity;
use packages\crm\src\models\Company;
use packages\crm\src\models\Contact;
use packages\crm\src\models\Deal;
use packages\crm\src\models\Pipeline;
use packages\crm\src\models\PipelineStage;

class CrmService
{
    // --- Contacts ---

    public function findContact( int $id ): ?Contact
    {
        return Contact::findOne( $id );
    }

    public function createContact( array $data ): Contact
    {
        $contact = new Contact();
        $contact->load( $data, '' );
        $contact->save();
        return $contact;
    }

    public function updateContact( Contact $contact, array $data ): bool
    {
        $contact->load( $data, '' );
        return $contact->save();
    }

    public function deleteContact( Contact $contact ): bool
    {
        return $contact->delete() !== false;
    }

    // --- Companies ---

    public function findCompany( int $id ): ?Company
    {
        return Company::findOne( $id );
    }

    public function createCompany( array $data ): Company
    {
        $company = new Company();
        $company->load( $data, '' );
        $company->save();
        return $company;
    }

    public function updateCompany( Company $company, array $data ): bool
    {
        $company->load( $data, '' );
        return $company->save();
    }

    public function deleteCompany( Company $company ): bool
    {
        return $company->delete() !== false;
    }

    // --- Deals ---

    public function findDeal( int $id ): ?Deal
    {
        return Deal::findOne( $id );
    }

    public function createDeal( array $data ): Deal
    {
        $deal = new Deal();
        $deal->load( $data, '' );
        $deal->save();
        return $deal;
    }

    public function updateDeal( Deal $deal, array $data ): bool
    {
        $deal->load( $data, '' );
        return $deal->save();
    }

    public function deleteDeal( Deal $deal ): bool
    {
        return $deal->delete() !== false;
    }

    // --- Pipeline ---

    public function findPipeline( int $id ): ?Pipeline
    {
        return Pipeline::findOne( $id );
    }

    public function createPipeline( array $data ): Pipeline
    {
        $pipeline = new Pipeline();
        $pipeline->load( $data, '' );
        $pipeline->save();
        return $pipeline;
    }

    public function createStage( int $pipelineId, array $data ): PipelineStage
    {
        $stage = new PipelineStage();
        $data['pipeline_id'] = $pipelineId;
        $stage->load( $data, '' );
        $stage->save();
        return $stage;
    }

    // --- Activities ---

    public function findActivity( int $id ): ?Activity
    {
        return Activity::findOne( $id );
    }

    public function createActivity( array $data ): Activity
    {
        $activity = new Activity();
        $activity->load( $data, '' );
        $activity->save();
        return $activity;
    }

    public function updateActivity( Activity $activity, array $data ): bool
    {
        $activity->load( $data, '' );
        return $activity->save();
    }

    public function deleteActivity( Activity $activity ): bool
    {
        return $activity->delete() !== false;
    }

    // --- Dashboard stats ---

    public function getDashboardStats( int $tenantId ): array
    {
        return [
            'total_contacts' => Contact::find()->where( ['tenant_id' => $tenantId] )->count(),
            'total_companies' => Company::find()->where( ['tenant_id' => $tenantId] )->count(),
            'open_deals' => Deal::find()->where( ['tenant_id' => $tenantId, 'status' => Deal::STATUS_OPEN] )->count(),
            'won_deals' => Deal::find()->where( ['tenant_id' => $tenantId, 'status' => Deal::STATUS_WON] )->count(),
            'total_pipeline_value' => (float) Deal::find()
                ->where( ['tenant_id' => $tenantId, 'status' => Deal::STATUS_OPEN] )
                ->sum( 'amount' ),
        ];
    }
}
