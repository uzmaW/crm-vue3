<?php

declare(strict_types=1);

use packages\upload\src\models\Media;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var Media $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Media', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="media-view">
    <h1><?= Html::encode( $this->title ) ?></h1>

    <p>
        <?= Html::a( 'Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this media?',
                'method' => 'post',
            ],
        ] ) ?>
    </p>

    <?php if ( $model->isImage() ): ?>
    <div class="mb-3">
        <?= Html::img( $model->getUrl(), ['class' => 'img-fluid', 'style' => 'max-width: 500px;'] ) ?>
    </div>
    <?php endif; ?>

    <?= DetailView::widget( [
        'model' => $model,
        'attributes' => [
            'id',
            'name',
            'file_name',
            'disk',
            'path',
            [
                'attribute' => 'size',
                'value' => $model->getFormattedSize(),
            ],
            'mime_type',
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ] ) ?>
</div>
