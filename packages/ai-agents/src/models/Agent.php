<?php

declare(strict_types=1);

namespace packages\ai\src\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Agent model - configuration for an AI agent
 */
class Agent extends ActiveRecord
{
    public const PROVIDER_OPENAI = 'openai';
    public const PROVIDER_OLLAMA = 'ollama';

    public const STATUS_ACTIVE = 'active';
    public const STATUS_INACTIVE = 'inactive';

    public static function tableName(): string
    {
        return 'ai_agent';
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
            [['tenant_id', 'name', 'provider', 'model'], 'required'],
            [['tenant_id'], 'integer'],
            [['system_prompt', 'settings'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['provider'], 'string', 'max' => 20],
            [['provider'], 'in', 'range' => [self::PROVIDER_OPENAI, self::PROVIDER_OLLAMA]],
            [['model'], 'string', 'max' => 100],
            [['status'], 'string', 'max' => 20],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'name' => 'Name',
            'provider' => 'Provider',
            'model' => 'Model',
            'system_prompt' => 'System Prompt',
            'settings' => 'Settings',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getConversations(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Conversation::class, ['agent_id' => 'id']);
    }

    public function getTasks(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Task::class, ['agent_id' => 'id']);
    }
}
