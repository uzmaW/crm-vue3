<?php

declare(strict_types=1);

use packages\page\src\models\Page;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

/* @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Pages';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><?= Html::encode( $this->title ) ?></h1>
        <?= Html::a( 'Create Page', ['create'], ['class' => 'btn btn-success'] ) ?>
    </div>

    <?= GridView::widget( [
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'title',
            'slug',
            [
                'attribute' => 'status',
                'value' => fn ( Page $model ) => ucfirst( $model->status ),
                'contentOptions' => fn ( Page $model ) => [
                    'class' => match ( $model->status )
                    {
                        Page::STATUS_PUBLISHED => 'text-success',
                        Page::STATUS_ARCHIVED => 'text-muted',
                        default => 'text-warning',
                    },
                ],
            ],
            'created_at:datetime',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {update} {delete}',
            ],
        ],
    ] ); ?>
</div>
