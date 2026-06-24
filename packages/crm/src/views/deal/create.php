<?php

declare(strict_types=1);

use packages\crm\src\models\Deal;
use yii\helpers\Html;

use yii\bootstrap5\ActiveForm;
use yii\widgets\ActiveForm;

/* @var Deal $model */

$this->title = 'Add Deal';
$this->params['breadcrumbs'][] = ['label' => 'Deals', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="crm-deal-create">
    <h1><?= Html::encode( $this->title ) ?></h1>
    <?php $form = ActiveForm::begin(); ?>
    <?= $form->field( $model, 'title' )->textInput( ['maxlength' => true] ) ?>
    <?= $form->field( $model, 'amount' )->input( 'number', ['step' => '0.01', 'min' => 0] ) ?>
    <?= $form->field( $model, 'pipeline_id' )->textInput() ?>
    <?= $form->field( $model, 'stage_id' )->textInput() ?>
    <?= $form->field( $model, 'contact_id' )->textInput() ?>
    <?= $form->field( $model, 'company_id' )->textInput() ?>
    <div class="form-group">
        <?= Html::submitButton( 'Create', ['class' => 'btn btn-success'] ) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
