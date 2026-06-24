<?php

declare(strict_types=1);

use packages\page\src\models\Page;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var Page $model */

$this->title = $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Pages', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="page-view">
    <h1><?= Html::encode( $this->title ) ?></h1>

    <p>
        <?= Html::a( 'Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary'] ) ?>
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
            'slug',
            [
                'attribute' => 'status',
                'value' => ucfirst( $model->status ),
            ],
            [
                'attribute' => 'template_id',
                'value' => $model->template?->name ?? 'None',
            ],
            'created_at:datetime',
            'updated_at:datetime',
        ],
    ] ) ?>

    <div class="card mt-3">
        <div class="card-header">Content</div>
        <div class="card-body">
            <?= $model->content ?>
        </div>
    </div>
</div>
