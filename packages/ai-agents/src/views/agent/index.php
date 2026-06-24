<?php

declare(strict_types=1);

use packages\ai\src\models\Agent;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

/* @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'AI Agents';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="ai-agent-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><?= Html::encode( $this->title ) ?></h1>
        <?= Html::a( 'Create Agent', ['create'], ['class' => 'btn btn-success'] ) ?>
    </div>

    <?= GridView::widget( [
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'name',
            [
                'attribute' => 'provider',
                'value' => fn ( Agent $model ) => ucfirst( $model->provider ),
            ],
            'model',
            [
                'attribute' => 'status',
                'value' => fn ( Agent $model ) => ucfirst( $model->status ),
            ],
            'created_at:datetime',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {chat} {delete}',
                'buttons' => [
                    'chat' => fn ( $url, Agent $model ) => Html::a( '💬', ['chat', 'id' => $model->id], ['title' => 'Chat'] ),
                ],
            ],
        ],
    ] ); ?>
</div>
