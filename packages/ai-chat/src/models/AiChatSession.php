<?php

declare(strict_types=1);

namespace packages\aichat\src\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * AiChatSession - chat sessions with AI
 */
class AiChatSession extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'aichat_session';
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
            [['tenant_id', 'user_id'], 'required'],
            [['tenant_id', 'user_id'], 'integer'],
            [['title'], 'string', 'max' => 255],
            [['provider', 'model'], 'string', 'max' => 100],
            [['system_prompt'], 'string'],
            [['settings'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'user_id' => 'User',
            'title' => 'Title',
            'provider' => 'Provider',
            'model' => 'Model',
            'system_prompt' => 'System Prompt',
            'settings' => 'Settings',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getMessages(): \yii\db\ActiveQuery
    {
        return $this->hasMany(AiChatMessage::class, ['session_id' => 'id'])
            ->orderBy('created_at ASC');
    }
}
