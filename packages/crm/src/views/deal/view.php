<?php

declare(strict_types=1);

use packages\crm\src\models\Deal;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var Deal $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Deals', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="crm-deal-view">
    <h1><?= Html::encode( $this->title ) ?></h1>
    <p>
        <?= Html::a( 'Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary'] ) ?>
        <?php if ( $model->status === Deal::STATUS_OPEN ): ?>
            <?= Html::a( 'Mark Won', ['won', 'id' => $model->id], ['class' => 'btn btn-success', 'data' => ['method' => 'post']] ) ?>
            <?= Html::a( 'Mark Lost', ['lost', 'id' => $model->id], ['class' => 'btn btn-warning', 'data' => ['method' => 'post']] ) ?>
        <?php endif; ?>
        <?= Html::a( 'Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => ['confirm' => 'Are you sure?', 'method' => 'post'],
        ] ) ?>
    </p>
    <?= DetailView::widget( [
        'model' => $model,
        'attributes' => [
            'id',
            'title',
            ['attribute' => 'amount', 'value' => '$' . number_format( $model->amount, 2 )],
            ['attribute' => 'status', 'value' => ucfirst( $model->status )],
            ['label' => 'Pipeline', 'value' => $model->pipeline?->name ?? '-'],
            ['label' => 'Stage', 'value' => $model->stage?->name ?? '-'],
            ['label' => 'Contact', 'value' => $model->contact?->getFullName() ?? '-'],
            ['label' => 'Company', 'value' => $model->company?->name ?? '-'],
            'created_at:datetime',
        ],
    ] ) ?>
</div>
