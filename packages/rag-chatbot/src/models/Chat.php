<?php

declare(strict_types=1);

namespace packages\rag\src\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Chat - chat session with RAG chatbot
 */
class Chat extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'rag_chat';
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
            [['tenant_id', 'knowledge_base_id'], 'required'],
            [['tenant_id', 'knowledge_base_id', 'user_id'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['settings'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'knowledge_base_id' => 'Knowledge Base',
            'user_id' => 'User',
            'title' => 'Title',
            'settings' => 'Settings',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getKnowledgeBase(): \yii\db\ActiveQuery
    {
        return $this->hasOne(KnowledgeBase::class, ['id' => 'knowledge_base_id']);
    }

    public function getMessages(): \yii\db\ActiveQuery
    {
        return $this->hasMany(ChatMessage::class, ['chat_id' => 'id'])
            ->orderBy('created_at ASC');
    }
}
