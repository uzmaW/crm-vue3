<?php

declare(strict_types=1);

use packages\face\src\models\FaceCollection;
use yii\helpers\Html;

use yii\bootstrap5\ActiveForm;
use yii\widgets\ActiveForm;

/* @var FaceCollection $model */

$this->title = 'Create Collection';
$this->params['breadcrumbs'][] = ['label' => 'Faces', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="face-create-collection">
    <h1><?= Html::encode( $this->title ) ?></h1>
    <?php $form = ActiveForm::begin(); ?>
    <?= $form->field( $model, 'name' )->textInput( ['maxlength' => true] ) ?>
    <?= $form->field( $model, 'description' )->textarea( ['rows' => 3] ) ?>
    <div class="form-group">
        <?= Html::submitButton( 'Create', ['class' => 'btn btn-success'] ) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
