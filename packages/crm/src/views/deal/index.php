<?php

declare(strict_types=1);

use packages\crm\src\models\Deal;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

/* @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Deals';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="crm-deal-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><?= Html::encode( $this->title ) ?></h1>
        <?= Html::a( 'Add Deal', ['create'], ['class' => 'btn btn-success'] ) ?>
    </div>

    <?= GridView::widget( [
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'title',
            [
                'attribute' => 'amount',
                'value' => fn ( Deal $model ) => '$' . number_format( $model->amount, 2 ),
            ],
            ['label' => 'Pipeline', 'value' => fn ( Deal $model ) => $model->pipeline?->name ?? '-'],
            ['label' => 'Stage', 'value' => fn ( Deal $model ) => $model->stage?->name ?? '-'],
            ['label' => 'Contact', 'value' => fn ( Deal $model ) => $model->contact?->getFullName() ?? '-'],
            [
                'attribute' => 'status',
                'value' => fn ( Deal $model ) => ucfirst( $model->status ),
                'contentOptions' => fn ( Deal $model ) => [
                    'class' => match ( $model->status )
                    {
                        Deal::STATUS_WON => 'text-success',
                        Deal::STATUS_LOST => 'text-danger',
                        default => 'text-warning',
                    },
                ],
            ],
            'created_at:datetime',
            ['class' => ActionColumn::class, 'template' => '{view} {update}'],
        ],
    ] ); ?>
</div>
