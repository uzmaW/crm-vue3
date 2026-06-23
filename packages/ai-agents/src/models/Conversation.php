<?php

declare(strict_types=1);

namespace packages\ai\src\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Conversation model
 */
class Conversation extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'ai_conversation';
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
            [['tenant_id', 'agent_id'], 'required'],
            [['tenant_id', 'agent_id', 'user_id'], 'integer'],
            [['title'], 'string', 'max' => 255],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'agent_id' => 'Agent',
            'user_id' => 'User',
            'title' => 'Title',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getAgent(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Agent::class, ['id' => 'agent_id']);
    }

    public function getMessages(): \yii\db\ActiveQuery
    {
        return $this->hasMany(ConversationMessage::class, ['conversation_id' => 'id'])
            ->orderBy('created_at ASC');
    }
}
