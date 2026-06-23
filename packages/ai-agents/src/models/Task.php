<?php

declare(strict_types=1);

namespace packages\ai\src\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Task model - represents an AI agent task execution
 */
class Task extends ActiveRecord
{
    public const STATUS_PENDING = 'pending';
    public const STATUS_RUNNING = 'running';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_FAILED = 'failed';

    public static function tableName(): string
    {
        return 'ai_task';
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
            [['tenant_id', 'agent_id', 'type'], 'required'],
            [['tenant_id', 'agent_id'], 'integer'],
            [['type'], 'string', 'max' => 50],
            [['input', 'output'], 'safe'],
            [['status'], 'string', 'max' => 20],
            [['status'], 'default', 'value' => self::STATUS_PENDING],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'agent_id' => 'Agent',
            'type' => 'Type',
            'input' => 'Input',
            'output' => 'Output',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getAgent(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Agent::class, ['id' => 'agent_id']);
    }
}
