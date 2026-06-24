<?php

declare(strict_types=1);

namespace packages\crm\src\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Deal model.
 */
class Deal extends ActiveRecord
{
    public const STATUS_OPEN = 'open';

    public const STATUS_WON = 'won';

    public const STATUS_LOST = 'lost';

    public static function tableName(): string
    {
        return 'crm_deal';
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
            [['tenant_id', 'title', 'pipeline_id', 'stage_id'], 'required'],
            [['tenant_id', 'pipeline_id', 'stage_id', 'contact_id', 'company_id'], 'integer'],
            [['amount'], 'number', 'min' => 0],
            [['title'], 'string', 'max' => 255],
            [['status'], 'string', 'max' => 20],
            [['status'], 'default', 'value' => self::STATUS_OPEN],
            [['status'], 'in', 'range' => [self::STATUS_OPEN, self::STATUS_WON, self::STATUS_LOST]],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'title' => 'Title',
            'amount' => 'Amount',
            'pipeline_id' => 'Pipeline',
            'stage_id' => 'Stage',
            'contact_id' => 'Contact',
            'company_id' => 'Company',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getPipeline(): \yii\db\ActiveQuery
    {
        return $this->hasOne( Pipeline::class, ['id' => 'pipeline_id'] );
    }

    public function getStage(): \yii\db\ActiveQuery
    {
        return $this->hasOne( PipelineStage::class, ['id' => 'stage_id'] );
    }

    public function getContact(): \yii\db\ActiveQuery
    {
        return $this->hasOne( Contact::class, ['id' => 'contact_id'] );
    }

    public function getCompany(): \yii\db\ActiveQuery
    {
        return $this->hasOne( Company::class, ['id' => 'company_id'] );
    }

    public function getActivities(): \yii\db\ActiveQuery
    {
        return $this->hasMany( Activity::class, ['deal_id' => 'id'] );
    }

    public function moveToStage( int $stageId ): bool
    {
        $this->stage_id = $stageId;
        return $this->save();
    }

    public function markAsWon(): bool
    {
        $this->status = self::STATUS_WON;
        return $this->save();
    }

    public function markAsLost(): bool
    {
        $this->status = self::STATUS_LOST;
        return $this->save();
    }
}
