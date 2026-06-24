<?php

declare(strict_types=1);

use packages\crm\src\models\Contact;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

/* @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Contacts';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="crm-contact-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><?= Html::encode( $this->title ) ?></h1>
        <?= Html::a( 'Add Contact', ['create'], ['class' => 'btn btn-success'] ) ?>
    </div>

    <?= GridView::widget( [
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            [
                'label' => 'Name',
                'value' => fn ( Contact $model ) => $model->getFullName(),
            ],
            'email:email',
            'phone',
            [
                'label' => 'Company',
                'value' => fn ( Contact $model ) => $model->company?->name ?? '-',
            ],
            'position',
            'created_at:datetime',
            ['class' => ActionColumn::class, 'template' => '{view} {update} {delete}'],
        ],
    ] ); ?>
</div>
