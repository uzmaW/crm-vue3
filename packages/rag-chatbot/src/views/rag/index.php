<?php

declare(strict_types=1);

use packages\rag\src\models\KnowledgeBase;
use yii\grid\ActionColumn;
use yii\grid\GridView;
use yii\helpers\Html;

/* @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'RAG Knowledge Bases';
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="rag-index">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h1><?= Html::encode( $this->title ) ?></h1>
        <?= Html::a( 'Create Knowledge Base', ['create-knowledge-base'], ['class' => 'btn btn-success'] ) ?>
    </div>

    <?= GridView::widget( [
        'dataProvider' => $dataProvider,
        'columns' => [
            ['class' => 'yii\grid\SerialColumn'],
            'name',
            'description:ntext',
            [
                'attribute' => 'document_count',
                'label' => 'Documents',
            ],
            [
                'attribute' => 'status',
                'value' => fn ( KnowledgeBase $model ) => ucfirst( $model->status ),
                'contentOptions' => fn ( KnowledgeBase $model ) => [
                    'class' => match ( $model->status )
                    {
                        KnowledgeBase::STATUS_READY => 'text-success',
                        KnowledgeBase::STATUS_ERROR => 'text-danger',
                        default => 'text-warning',
                    },
                ],
            ],
            'created_at:datetime',
            [
                'class' => ActionColumn::class,
                'template' => '{view} {chat}',
                'buttons' => [
                    'chat' => fn ( $url, KnowledgeBase $model ) => Html::a( '💬', ['chat', 'kbId' => $model->id], ['title' => 'Chat'] ),
                ],
            ],
        ],
    ] ); ?>
</div>
