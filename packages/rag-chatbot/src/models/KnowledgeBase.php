<?php

declare(strict_types=1);

namespace packages\rag\src\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * KnowledgeBase - contains documents for RAG
 */
class KnowledgeBase extends ActiveRecord
{
    public const STATUS_PROCESSING = 'processing';
    public const STATUS_READY = 'ready';
    public const STATUS_ERROR = 'error';

    public static function tableName(): string
    {
        return 'rag_knowledge_base';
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
            [['tenant_id', 'name'], 'required'],
            [['tenant_id', 'document_count'], 'integer'],
            [['name'], 'string', 'max' => 100],
            [['description'], 'string'],
            [['status'], 'string', 'max' => 20],
            [['status'], 'default', 'value' => self::STATUS_PROCESSING],
            [['settings'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'name' => 'Name',
            'description' => 'Description',
            'document_count' => 'Document Count',
            'status' => 'Status',
            'settings' => 'Settings',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getDocuments(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Document::class, ['knowledge_base_id' => 'id']);
    }

    public function getChats(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Chat::class, ['knowledge_base_id' => 'id']);
    }
}
