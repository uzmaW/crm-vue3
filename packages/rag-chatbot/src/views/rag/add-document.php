<?php

declare(strict_types=1);

use packages\rag\src\models\KnowledgeBase;
use yii\helpers\Html;

use yii\bootstrap5\ActiveForm;
use yii\widgets\ActiveForm;

/* @var KnowledgeBase $kb */

$this->title = 'Add Document to ' . $kb->name;
$this->params['breadcrumbs'][] = ['label' => 'RAG Knowledge Bases', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $kb->name, 'url' => ['knowledge-base', 'id' => $kb->id]];
$this->params['breadcrumbs'][] = 'Add Document';
?>
<div class="rag-add-doc">
    <h1><?= Html::encode( $this->title ) ?></h1>

    <?php $form = ActiveForm::begin(); ?>

    <div class="form-group mb-3">
        <label for="title">Document Title</label>
        <input type="text" name="title" id="title" class="form-control" required>
    </div>

    <div class="form-group mb-3">
        <label for="content">Document Content</label>
        <textarea name="content" id="content" class="form-control" rows="15" required placeholder="Paste your document content here..."></textarea>
    </div>

    <div class="form-group">
        <?= Html::submitButton( 'Add Document', ['class' => 'btn btn-success'] ) ?>
    </div>

    <?php ActiveForm::end(); ?>
</div>
