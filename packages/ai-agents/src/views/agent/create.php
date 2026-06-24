<?php

declare(strict_types=1);

use packages\ai\src\models\Agent;
use yii\helpers\Html;

use yii\bootstrap5\ActiveForm;
use yii\widgets\ActiveForm;

/* @var Agent $model */

$this->title = 'Create Agent';
$this->params['breadcrumbs'][] = ['label' => 'AI Agents', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="ai-agent-create">
    <h1><?= Html::encode( $this->title ) ?></h1>
    <?php $form = ActiveForm::begin(); ?>
    <?= $form->field( $model, 'name' )->textInput( ['maxlength' => true] ) ?>
    <?= $form->field( $model, 'provider' )->dropDownList( [
        Agent::PROVIDER_OPENAI => 'OpenAI',
        Agent::PROVIDER_OLLAMA => 'Ollama (Local)',
    ] ) ?>
    <?= $form->field( $model, 'model' )->textInput( ['maxlength' => true, 'placeholder' => 'gpt-4, llama3, etc.'] ) ?>
    <?= $form->field( $model, 'system_prompt' )->textarea( ['rows' => 5] ) ?>
    <?= $form->field( $model, 'status' )->dropDownList( [
        Agent::STATUS_ACTIVE => 'Active',
        Agent::STATUS_INACTIVE => 'Inactive',
    ] ) ?>
    <div class="form-group">
        <?= Html::submitButton( 'Create', ['class' => 'btn btn-success'] ) ?>
    </div>
    <?php ActiveForm::end(); ?>
</div>
