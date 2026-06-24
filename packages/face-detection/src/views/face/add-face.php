<?php

declare(strict_types=1);

use packages\face\src\models\FaceCollection;
use packages\face\src\services\FaceDetectorFactory;
use yii\helpers\Html;

use yii\bootstrap5\ActiveForm;
use yii\widgets\ActiveForm;

/* @var FaceCollection $collection */

$this->title = 'Add Face to ' . $collection->name;
$this->params['breadcrumbs'][] = ['label' => 'Faces', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $collection->name, 'url' => ['collection', 'id' => $collection->id]];
$this->params['breadcrumbs'][] = 'Add Face';
?>
<div class="face-add">
    <h1><?= Html::encode( $this->title ) ?></h1>

    <?php $form = ActiveForm::begin( ['options' => ['enctype' => 'multipart/form-data']] ); ?>

    <?= $form->field( $model, 'label' )->textInput( ['maxlength' => true] ) ?>

    <?= $form->field( $model, 'file' )->fileInput( ['class' => 'form-control'] ) ?>

    <?= $form->field( $model, 'driver' )->dropDownList(
        FaceDetectorFactory::getAvailable(),
        ['value' => 'php-opencv']
    ) ?>

    <div class="form-group">
        <?= Html::submitButton( 'Add Face', ['class' => 'btn btn-success'] ) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
