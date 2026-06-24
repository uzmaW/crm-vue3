<?php

declare(strict_types=1);

use packages\tenant\src\models\Tenant;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var Tenant $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Tenants', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tenant-view">
    <h1><?= Html::encode( $this->title ) ?></h1>

    <p>
        <?= Html::a( 'Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary'] ) ?>
        <?= Html::a( 'Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this tenant?',
                'method' => 'post',
            ],
        ] ) ?>
    </p>

    <?= DetailView::widget( [
        'model' => $model,
        'attributes' => [
            'id',
            'name',
            'domain',
            'slug',
            [
                'attribute' => 'status',
                'value' => $model->status === Tenant::STATUS_ACTIVE ? 'Active' : 'Inactive',
            ],
            'settings:json',
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ] ) ?>
</div>
