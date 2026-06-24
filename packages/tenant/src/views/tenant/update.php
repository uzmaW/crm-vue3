<?php

declare(strict_types=1);

use packages\tenant\src\models\Tenant;
use yii\helpers\Html;

use yii\bootstrap5\ActiveForm;
use yii\widgets\ActiveForm;

/* @var Tenant $model */

$this->title = 'Update Tenant: ' . $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Tenants', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="tenant-update">
    <h1><?= Html::encode( $this->title ) ?></h1>

    <div class="tenant-form">
        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field( $model, 'name' )->textInput( ['maxlength' => true] ) ?>

        <?= $form->field( $model, 'domain' )->textInput( ['maxlength' => true] ) ?>

        <?= $form->field( $model, 'slug' )->textInput( ['maxlength' => true] ) ?>

        <?= $form->field( $model, 'status' )->dropDownList( [
            Tenant::STATUS_ACTIVE => 'Active',
            Tenant::STATUS_INACTIVE => 'Inactive',
        ] ) ?>

        <div class="form-group">
            <?= Html::submitButton( 'Update', ['class' => 'btn btn-primary'] ) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
