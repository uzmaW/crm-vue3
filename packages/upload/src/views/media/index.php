<?php

declare(strict_types=1);

use packages\upload\src\models\Media;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

/* @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Media';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="media-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><?= Html::encode( $this->title ) ?></h1>
        <?= Html::a( 'Upload File', ['upload'], ['class' => 'btn btn-success'] ) ?>
    </div>

    <?= GridView::widget( [
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'name',
            'file_name',
            'disk',
            'mime_type',
            [
                'attribute' => 'size',
                'value' => fn ( Media $model ) => $model->getFormattedSize(),
            ],
            'created_at:datetime',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {delete}',
            ],
        ],
    ] ); ?>
</div>
