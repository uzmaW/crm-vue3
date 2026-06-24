<?php

declare(strict_types=1);

use packages\ai\src\models\Agent;
use packages\ai\src\models\Conversation;
use packages\ai\src\models\ConversationMessage;
use yii\helpers\Html;

/* @var Agent $agent */
/* @var Conversation $conversation */
/* @var ConversationMessage[] $messages */

$this->title = 'Chat with ' . $agent->name;
$this->params['breadcrumbs'][] = ['label' => 'AI Agents', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $agent->name, 'url' => ['view', 'id' => $agent->id]];
$this->params['breadcrumbs'][] = 'Chat';
?>
<div class="ai-agent-chat">
    <h1><?= Html::encode( $this->title ) ?></h1>

    <div class="card mb-3">
        <div class="card-body" style="max-height: 500px; overflow-y: auto;">
            <?php if ( empty( $messages ) ): ?>
                <p class="text-muted text-center">Start a conversation...</p>
            <?php else: ?>
                <?php foreach ( $messages as $msg ): ?>
                <div class="mb-3 <?= $msg->role === 'user' ? 'text-end' : '' ?>">
                    <small class="text-muted">
                        <?= ucfirst( $msg->role ) ?>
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
