<?php

declare(strict_types=1);

use packages\rag\src\models\Chat;
use packages\rag\src\models\ChatMessage;
use packages\rag\src\models\KnowledgeBase;
use yii\helpers\Html;

/* @var KnowledgeBase $kb */
/* @var Chat $chat */
/* @var ChatMessage[] $messages */

$this->title = 'Chat - ' . $kb->name;
$this->params['breadcrumbs'][] = ['label' => 'RAG Knowledge Bases', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $kb->name, 'url' => ['knowledge-base', 'id' => $kb->id]];
$this->params['breadcrumbs'][] = 'Chat';
?>
<div class="rag-chat">
    <h1><?= Html::encode( $this->title ) ?></h1>

    <div class="card mb-3">
        <div class="card-body" style="max-height: 500px; overflow-y: auto;">
            <?php if ( empty( $messages ) ): ?>
                <p class="text-muted text-center">Ask a question about your documents...</p>
            <?php else: ?>
                <?php foreach ( $messages as $msg ): ?>
                <div class="mb-3 <?= $msg->role === 'user' ? 'text-end' : '' ?>">
                    <small class="text-muted">
                        <?= $msg->role === 'user' ? 'You' : 'AI' ?>
                        <?php if ( $msg->chunks_used ): ?>
                            (<?= $msg->chunks_used ?> chunks used)
                        <?php endif; ?>
                        <?php if ( $msg->tokens ): ?>
                            (<?= $msg->tokens ?> tokens)
                        <?php endif; ?>
                    </small>
                    <div class="p-2 rounded <?= $msg->role === 'user' ? 'bg-primary text-white' : 'bg-light' ?>">
                        <?= nl2br( Html::encode( $msg->content ) ) ?>
                    </div>

                    <?php if ( $msg->role === 'assistant' && !empty( $msg->sources ) ): ?>
                    <div class="mt-1">
                        <small class="text-muted">
                            Sources:
                            <?php foreach ( $msg->sources as $source ): ?>
                                <span class="badge bg-secondary">
                                    Doc #<?= $source['document_id'] ?>
                                    (<?= number_format( $source['score'] * 100, 1 ) ?>%)
                                </span>
                            <?php endforeach; ?>
                        </small>
                    </div>
                    <?php endif; ?>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <form method="post" class="input-group">
        <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
        <input type="text" name="message" class="form-control" placeholder="Ask a question..." required autofocus>
        <button type="submit" class="btn btn-primary">Send</button>
    </form>
</div>
