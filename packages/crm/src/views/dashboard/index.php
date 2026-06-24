<?php

declare(strict_types=1);

use yii\helpers\Html;

/** @var array $stats */

$this->title = 'CRM Dashboard';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="crm-dashboard">
    <h1><?= Html::encode( $this->title ) ?></h1>

    <div class="row">
        <div class="col-md-3">
            <div class="card text-white bg-primary mb-3">
                <div class="card-body">
                    <h5 class="card-title">Contacts</h5>
                    <h2 class="card-text"><?= $stats['total_contacts'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-info mb-3">
                <div class="card-body">
                    <h5 class="card-title">Companies</h5>
                    <h2 class="card-text"><?= $stats['total_companies'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-warning mb-3">
                <div class="card-body">
                    <h5 class="card-title">Open Deals</h5>
                    <h2 class="card-text"><?= $stats['open_deals'] ?></h2>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-white bg-success mb-3">
                <div class="card-body">
                    <h5 class="card-title">Won Deals</h5>
                    <h2 class="card-text"><?= $stats['won_deals'] ?></h2>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">Pipeline Value</div>
        <div class="card-body">
            <h3>$<?= number_format( $stats['total_pipeline_value'], 2 ) ?></h3>
        </div>
    </div>
</div>
