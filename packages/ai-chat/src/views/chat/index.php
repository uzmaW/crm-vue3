<?php

declare(strict_types=1);

use packages\aichat\src\models\AiChatSession;
use yii\helpers\Html;

/* @var AiChatSession[] $sessions */

$this->title = 'AI Chat';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="aichat-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><?= Html::encode( $this->title ) ?></h1>
        <?= Html::a( 'New Chat', ['new'], ['class' => 'btn btn-success'] ) ?>
    </div>

    <?php if ( empty( $sessions ) ): ?>
        <div class="alert alert-info">
            No chat sessions yet. Start a new conversation!
        </div>
    <?php else: ?>
        <div class="list-group">
            <?php foreach ( $sessions as $session ): ?>
            <a href="<?= yii\helpers\Url::to( ['chat', 'id' => $session->id] ) ?>" class="list-group-item list-group-item-action">
                <div class="d-flex w-100 justify-content-between">
                    <h5 class="mb-1"><?= Html::encode( $session->title ) ?></h5>
                    <small><?= $session->updated_at ?></small>
                </div>
                <small class="text-muted">
                    <?= ucfirst( $session->provider ) ?> / <?= $session->model ?>
                </small>
            </a>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
