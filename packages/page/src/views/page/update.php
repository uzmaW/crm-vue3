<?php

declare(strict_types=1);

use packages\page\src\models\Page;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;

use yii\bootstrap5\ActiveForm;
use yii\widgets\ActiveForm;

/* @var Page $model */
/* @var array $templates */

$this->title = 'Update Page: ' . $model->title;
$this->params['breadcrumbs'][] = ['label' => 'Pages', 'url' => ['index']];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="page-update">
    <h1><?= Html::encode( $this->title ) ?></h1>

    <div class="page-form">
        <?php $form = ActiveForm::begin(); ?>

        <?= $form->field( $model, 'title' )->textInput( ['maxlength' => true] ) ?>

        <?= $form->field( $model, 'slug' )->textInput( ['maxlength' => true] ) ?>

        <?= $form->field( $model, 'template_id' )->dropDownList(
            ArrayHelper::map( $templates, 'id', 'name' ),
            ['prompt' => 'No Template']
        ) ?>

        <?= $form->field( $model, 'status' )->dropDownList( [
            Page::STATUS_DRAFT => 'Draft',
            Page::STATUS_PUBLISHED => 'Published',
            Page::STATUS_ARCHIVED => 'Archived',
        ] ) ?>

        <?= $form->field( $model, 'content' )->textarea( ['rows' => 15] ) ?>

        <div class="form-group">
            <?= Html::submitButton( 'Update', ['class' => 'btn btn-primary'] ) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>
