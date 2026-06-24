<?php

declare(strict_types=1);

namespace packages\crm\src\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Activity model - tracks interactions (calls, emails, meetings, notes).
 */
class Activity extends ActiveRecord
{
    public const TYPE_CALL = 'call';

    public const TYPE_EMAIL = 'email';

    public const TYPE_MEETING = 'meeting';

    public const TYPE_NOTE = 'note';

    public static function tableName(): string
    {
        return 'crm_activity';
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
            [['tenant_id', 'type', 'subject'], 'required'],
            [['tenant_id', 'contact_id', 'deal_id', 'created_by'], 'integer'],
            [['body', 'due_date'], 'safe'],
            [['subject'], 'string', 'max' => 255],
            [['type'], 'string', 'max' => 20],
            [['type'], 'in', 'range' => [self::TYPE_CALL, self::TYPE_EMAIL, self::TYPE_MEETING, self::TYPE_NOTE]],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'type' => 'Type',
            'subject' => 'Subject',
            'body' => 'Body',
            'contact_id' => 'Contact',
            'deal_id' => 'Deal',
            'due_date' => 'Due Date',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getContact(): \yii\db\ActiveQuery
    {
        return $this->hasOne( Contact::class, ['id' => 'contact_id'] );
    }

    public function getDeal(): \yii\db\ActiveQuery
    {
        return $this->hasOne( Deal::class, ['id' => 'deal_id'] );
    }

    public function isOverdue(): bool
    {
        return $this->due_date !== null && strtotime( $this->due_date ) < time();
    }
}
