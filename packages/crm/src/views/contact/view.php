<?php

declare(strict_types=1);

use packages\crm\src\models\Contact;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var Contact $model */

$this->title = $model->getFullName();
$this->params['breadcrumbs'][] = ['label' => 'Contacts', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="crm-contact-view">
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
            'first_name',
            'last_name',
            'email:email',
            'phone',
            'position',
            ['attribute' => 'company_id', 'value' => $model->company?->name ?? '-'],
            'created_at:datetime',
        ],
    ] ) ?>
</div>
