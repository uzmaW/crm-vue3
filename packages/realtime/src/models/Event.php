<?php

declare(strict_types=1);

namespace packages\realtime\src\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Event model
 */
class Event extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'rt_event';
    }

    public function rules(): array
    {
        return [
            [['tenant_id', 'channel_id', 'event_name'], 'required'],
            [['tenant_id', 'channel_id'], 'integer'],
            [['event_name'], 'string', 'max' => 100],
            [['payload'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'channel_id' => 'Channel ID',
            'event_name' => 'Event Name',
            'payload' => 'Payload',
            'created_at' => 'Created At',
        ];
    }

    public function getChannel(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Channel::class, ['id' => 'channel_id']);
    }
}
