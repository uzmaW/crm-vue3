<?php

declare(strict_types=1);

use packages\crm\src\models\Contact;
use yii\helpers\Html;

use yii\bootstrap5\ActiveForm;
use yii\widgets\ActiveForm;

/* @var Contact $model */

$this->title = 'Update Contact: ' . $model->getFullName();
$this->params['breadcrumbs'][] = ['label' => 'Contacts', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="crm-contact-update">
    <h1><?= Html::encode( $this->title ) ?></h1>
    <?php $form = ActiveForm::begin(); ?>
    <div class="row">
        <div class="col-md-6">
            <?= $form->field( $model, 'first_name' )->textInput( ['maxlength' => true] ) ?>
        </div>
        <div class="col-md-6">
            <?= $form->field( $model, 'last_name' )->textInput( ['maxlength' => true] ) ?>
        </div>
    </div>
    <?= $form->field( $model, 'email' )->input( 'email' ) ?>
    <?= $form->field( $model, 'phone' )->textInput( ['maxlength' => true] ) ?>
    <?= $form->field( $model, 'position' )->textInput( ['maxlength' => true] ) ?>
    <?= $form->field( $model, 'company_id' )->textInput() ?>
    <div class="form-group">
        <?= Html::submitButton( 'Update', ['class' => 'btn btn-primary'] ) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
