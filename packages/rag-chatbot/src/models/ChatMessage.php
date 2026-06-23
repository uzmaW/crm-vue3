<?php

declare(strict_types=1);

namespace packages\rag\src\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * ChatMessage - messages in RAG chat
 */
class ChatMessage extends ActiveRecord
{
    public const ROLE_USER = 'user';
    public const ROLE_ASSISTANT = 'assistant';

    public static function tableName(): string
    {
        return 'rag_chat_message';
    }

    public function rules(): array
    {
        return [
            [['chat_id', 'role', 'content'], 'required'],
            [['chat_id', 'tokens', 'chunks_used'], 'integer'],
            [['content'], 'string'],
            [['role'], 'string', 'max' => 20],
            [['sources'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'chat_id' => 'Chat',
            'role' => 'Role',
            'content' => 'Content',
            'tokens' => 'Tokens',
            'chunks_used' => 'Chunks Used',
            'sources' => 'Sources',
            'created_at' => 'Created At',
        ];
    }

    public function getChat(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Chat::class, ['id' => 'chat_id']);
    }
}
