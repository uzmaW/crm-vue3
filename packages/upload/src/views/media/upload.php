<?php

declare(strict_types=1);

use yii\helpers\Html;

use yii\bootstrap5\ActiveForm;
use yii\widgets\ActiveForm;

/* @var \yii\web\View $this */

$this->title = 'Upload File';
$this->params['breadcrumbs'][] = ['label' => 'Media', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="media-upload">
    <h1><?= Html::encode( $this->title ) ?></h1>

    <div class="media-form">
        <?php $form = ActiveForm::begin( ['options' => ['enctype' => 'multipart/form-data']] ); ?>

        <?= $form->field( $model, 'file' )->fileInput( ['class' => 'form-control'] ) ?>

        <div class="form-group mt-3">
            <?= Html::submitButton( 'Upload', ['class' => 'btn btn-success'] ) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
