<?php

declare(strict_types=1);

namespace packages\rag\src\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Document - individual documents in knowledge base
 */
class Document extends ActiveRecord
{
    public const TYPE_TEXT = 'text';
    public const TYPE_FILE = 'file';
    public const TYPE_URL = 'url';

    public static function tableName(): string
    {
        return 'rag_document';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            [['tenant_id', 'knowledge_base_id', 'title'], 'required'],
            [['tenant_id', 'knowledge_base_id', 'chunk_count'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['content', 'source_path', 'metadata'], 'safe'],
            [['type'], 'string', 'max' => 20],
            [['type'], 'default', 'value' => self::TYPE_TEXT],
            [['status'], 'default', 'value' => 'pending'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'knowledge_base_id' => 'Knowledge Base',
            'tenant_id' => 'Tenant ID',
            'title' => 'Title',
            'content' => 'Content',
            'type' => 'Type',
            'source_path' => 'Source Path',
            'metadata' => 'Metadata',
            'chunk_count' => 'Chunk Count',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getKnowledgeBase(): \yii\db\ActiveQuery
    {
        return $this->hasOne(KnowledgeBase::class, ['id' => 'knowledge_base_id']);
    }

    public function getChunks(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Chunk::class, ['document_id' => 'id']);
    }
}
