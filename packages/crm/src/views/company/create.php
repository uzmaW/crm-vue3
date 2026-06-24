<?php

declare(strict_types=1);

use packages\crm\src\models\Company;
use yii\helpers\Html;

use yii\bootstrap5\ActiveForm;
use yii\widgets\ActiveForm;

/* @var Company $model */

$this->title = 'Add Company';
$this->params['breadcrumbs'][] = ['label' => 'Companies', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="crm-company-create">
    <h1><?= Html::encode( $this->title ) ?></h1>
    <?php $form = ActiveForm::begin(); ?>
    <?= $form->field( $model, 'name' )->textInput( ['maxlength' => true] ) ?>
    <?= $form->field( $model, 'industry' )->textInput( ['maxlength' => true] ) ?>
    <?= $form->field( $model, 'website' )->textInput( ['maxlength' => true] ) ?>
    <div class="form-group">
        <?= Html::submitButton( 'Create', ['class' => 'btn btn-success'] ) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
