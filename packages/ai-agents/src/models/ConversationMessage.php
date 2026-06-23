<?php

declare(strict_types=1);

namespace packages\ai\src\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * ConversationMessage model
 */
class ConversationMessage extends ActiveRecord
{
    public const ROLE_USER = 'user';
    public const ROLE_ASSISTANT = 'assistant';
    public const ROLE_SYSTEM = 'system';

    public static function tableName(): string
    {
        return 'ai_conversation_message';
    }

    public function rules(): array
    {
        return [
            [['conversation_id', 'role', 'content'], 'required'],
            [['conversation_id', 'tokens'], 'integer'],
            [['content'], 'string'],
            [['role'], 'string', 'max' => 20],
            [['role'], 'in', 'range' => [self::ROLE_USER, self::ROLE_ASSISTANT, self::ROLE_SYSTEM]],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'conversation_id' => 'Conversation',
            'role' => 'Role',
            'content' => 'Content',
            'tokens' => 'Tokens',
            'created_at' => 'Created At',
        ];
    }

    public function getConversation(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Conversation::class, ['id' => 'conversation_id']);
    }
}
