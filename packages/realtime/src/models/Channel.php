<?php

declare(strict_types=1);

namespace packages\realtime\src\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Channel model
 */
class Channel extends ActiveRecord
{
    public const TYPE_PUBLIC = 'public';
    public const TYPE_PRIVATE = 'private';
    public const TYPE_PRESENCE = 'presence';

    public static function tableName(): string
    {
        return 'rt_channel';
    }

    public function rules(): array
    {
        return [
            [['tenant_id', 'name'], 'required'],
            [['tenant_id'], 'integer'],
            [['name'], 'string', 'max' => 100],
            [['type'], 'string', 'max' => 20],
            [['type'], 'default', 'value' => self::TYPE_PUBLIC],
            [['type'], 'in', 'range' => [self::TYPE_PUBLIC, self::TYPE_PRIVATE, self::TYPE_PRESENCE]],
            [['name'], 'unique', 'targetAttribute' => ['tenant_id', 'name']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'name' => 'Name',
            'type' => 'Type',
            'settings' => 'Settings',
        ];
    }

    public function getEvents(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Event::class, ['channel_id' => 'id']);
    }
}
