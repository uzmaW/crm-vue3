<?php

declare(strict_types=1);

use packages\ai\src\models\Agent;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var Agent $model */
/* @var array $conversations */

$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'AI Agents', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="ai-agent-view">
    <h1><?= Html::encode( $this->title ) ?></h1>
    <p>
        <?= Html::a( 'Chat', ['chat', 'id' => $model->id], ['class' => 'btn btn-primary'] ) ?>
        <?= Html::a( 'Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => ['confirm' => 'Are you sure?', 'method' => 'post'],
        ] ) ?>
    </p>

    <?= DetailView::widget( [
        'model' => $model,
        'attributes' => [
            'id',
            'name',
            'provider',
            'model',
            [
                'attribute' => 'status',
                'value' => ucfirst( $model->status ),
            ],
            'system_prompt:ntext',
            'created_at:datetime',
        ],
    ] ) ?>

    <h3 class="mt-4">Conversations</h3>
    <?php if ( empty( $conversations ) ): ?>
        <p>No conversations yet.</p>
    <?php else: ?>
        <ul class="list-group">
            <?php foreach ( $conversations as $conv ): ?>
            <li class="list-group-item d-flex justify-content-between align-items-center">
                <?= Html::a( $conv->title ?? "Conversation #{$conv->id}", ['chat', 'id' => $model->id, 'conversation_id' => $conv->id] ) ?>
                <small class="text-muted"><?= $conv->created_at ?></small>
            </li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</div>
