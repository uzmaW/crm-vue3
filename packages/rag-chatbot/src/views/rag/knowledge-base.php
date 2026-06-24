<?php

declare(strict_types=1);

use packages\rag\src\models\Chat;
use packages\rag\src\models\Document;
use packages\rag\src\models\KnowledgeBase;
use yii\helpers\Html;

/* @var KnowledgeBase $kb */
/* @var Document[] $documents */
/* @var Chat[] $chats */

$this->title = $kb->name;
$this->params['breadcrumbs'][] = ['label' => 'RAG Knowledge Bases', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rag-kb-view">
    <h1><?= Html::encode( $this->title ) ?></h1>
    <p class="text-muted"><?= Html::encode( $kb->description ) ?></p>

    <p>
        <?= Html::a( 'Add Document', ['add-document', 'kbId' => $kb->id], ['class' => 'btn btn-success'] ) ?>
        <?= Html::a( 'Start Chat', ['chat', 'kbId' => $kb->id], ['class' => 'btn btn-primary'] ) ?>
    </p>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header">Documents (<?= count( $documents ) ?>)</div>
                <div class="card-body">
                    <?php if ( empty( $documents ) ): ?>
                        <p class="text-muted">No documents yet.</p>
                    <?php else: ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ( $documents as $doc ): ?>
                            <li class="list-group-item d-flex justify-content-between">
                                <span><?= Html::encode( $doc->title ) ?></span>
                                <small class="text-muted"><?= $doc->chunk_count ?> chunks</small>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-3">
                <div class="card-header">Chat Sessions (<?= count( $chats ) ?>)</div>
                <div class="card-body">
                    <?php if ( empty( $chats ) ): ?>
                        <p class="text-muted">No chat sessions yet.</p>
                    <?php else: ?>
                        <ul class="list-group list-group-flush">
                            <?php foreach ( $chats as $chat ): ?>
                            <li class="list-group-item">
                                <?= Html::a( $chat->title ?? "Chat #{$chat->id}", ['chat', 'kbId' => $kb->id, 'chatId' => $chat->id] ) ?>
                                <br><small class="text-muted"><?= $chat->created_at ?></small>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>
