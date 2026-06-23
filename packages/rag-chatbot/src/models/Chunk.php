<?php

declare(strict_types=1);

namespace packages\rag\src\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Chunk - text chunks with embeddings for semantic search
 */
class Chunk extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'rag_chunk';
    }

    public function rules(): array
    {
        return [
            [['document_id', 'tenant_id', 'content', 'chunk_index'], 'required'],
            [['document_id', 'tenant_id', 'chunk_index', 'token_count'], 'integer'],
            [['content'], 'string'],
            [['embedding'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'document_id' => 'Document',
            'tenant_id' => 'Tenant ID',
            'content' => 'Content',
            'chunk_index' => 'Chunk Index',
            'token_count' => 'Token Count',
            'embedding' => 'Embedding',
        ];
    }

    public function getDocument(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Document::class, ['id' => 'document_id']);
    }
}
