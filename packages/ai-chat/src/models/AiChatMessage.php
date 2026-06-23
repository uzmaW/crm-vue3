<?php

declare(strict_types=1);

namespace packages\aichat\src\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * AiChatMessage - messages in AI chat
 */
class AiChatMessage extends ActiveRecord
{
    public const ROLE_USER = 'user';
    public const ROLE_ASSISTANT = 'assistant';
    public const ROLE_SYSTEM = 'system';

    public static function tableName(): string
    {
        return 'aichat_message';
    }

    public function rules(): array
    {
        return [
            [['session_id', 'role', 'content'], 'required'],
            [['session_id', 'tokens'], 'integer'],
            [['content'], 'string'],
            [['role'], 'string', 'max' => 20],
            [['role'], 'in', 'range' => [self::ROLE_USER, self::ROLE_ASSISTANT, self::ROLE_SYSTEM]],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'session_id' => 'Session',
            'role' => 'Role',
            'content' => 'Content',
            'tokens' => 'Tokens',
            'created_at' => 'Created At',
        ];
    }

    public function getSession(): \yii\db\ActiveQuery
    {
        return $this->hasOne(AiChatSession::class, ['id' => 'session_id']);
    }
}
