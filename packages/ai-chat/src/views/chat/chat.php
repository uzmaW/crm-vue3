<?php

declare(strict_types=1);

use packages\aichat\src\models\AiChatSession;
use yii\helpers\Html;

/* @var AiChatSession $session */
/* @var \packages\aichat\src\models\AiChatMessage[] $messages */

$this->title = $session->title;
$this->params['breadcrumbs'][] = ['label' => 'AI Chat', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="aichat-chat">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><?= Html::encode( $this->title ) ?></h1>
        <small class="text-muted">
            <?= ucfirst( $session->provider ) ?> / <?= $session->model ?>
        </small>
    </div>

    <div class="card mb-3">
        <div class="card-body" style="max-height: 500px; overflow-y: auto;">
            <?php if ( empty( $messages ) ): ?>
                <p class="text-muted text-center">Start a conversation...</p>
            <?php else: ?>
                <?php foreach ( $messages as $msg ): ?>
                <div class="mb-3 <?= $msg->role === 'user' ? 'text-end' : '' ?>">
                    <small class="text-muted">
                        <?= $msg->role === 'user' ? 'You' : 'AI' ?>
                        <?php if ( $msg->tokens ): ?>
                            (<?= $msg->tokens ?> tokens)
                        <?php endif; ?>
                    </small>
                    <div class="p-2 rounded <?= $msg->role === 'user' ? 'bg-primary text-white' : 'bg-light' ?>">
                        <?= nl2br( Html::encode( $msg->content ) ) ?>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

    <form method="post" class="input-group">
        <input type="hidden" name="<?= Yii::$app->request->csrfParam ?>" value="<?= Yii::$app->request->csrfToken ?>">
        <input type="text" name="message" class="form-control" placeholder="Type your message..." required autofocus>
        <button type="submit" class="btn btn-primary">Send</button>
    </form>
</div>
