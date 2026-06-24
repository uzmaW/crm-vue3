<?php

declare(strict_types=1);

use packages\crm\src\models\Company;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var Company $model */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Companies', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="crm-company-view">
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
            'name',
            'industry',
            'website:url',
            'created_at:datetime',
        ],
    ] ) ?>
</div>
