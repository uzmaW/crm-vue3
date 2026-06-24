<?php

declare(strict_types=1);

use packages\tenant\src\models\Tenant;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

/* @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Tenants';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="tenant-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><?= Html::encode( $this->title ) ?></h1>
        <?= Html::a( 'Create Tenant', ['create'], ['class' => 'btn btn-success'] ) ?>
    </div>

    <?= GridView::widget( [
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'name',
            'domain',
            'slug',
            [
                'attribute' => 'status',
                'value' => fn ( Tenant $model ) => $model->status === Tenant::STATUS_ACTIVE ? 'Active' : 'Inactive',
                'contentOptions' => fn ( Tenant $model ) => ['class' => $model->isActive() ? 'text-success' : 'text-danger'],
            ],
            'created_at:datetime',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
            ],
        ],
    ] ); ?>
</div>
