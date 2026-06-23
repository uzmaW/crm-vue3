<?php

declare(strict_types=1);

namespace packages\crm\src\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Pipeline model
 */
class Pipeline extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'crm_pipeline';
    }

    public function rules(): array
    {
        return [
            [['tenant_id', 'name'], 'required'],
            [['tenant_id'], 'integer'],
            [['name'], 'string', 'max' => 100],
            [['is_default'], 'boolean'],
            [['is_default'], 'default', 'value' => false],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'name' => 'Name',
            'is_default' => 'Is Default',
        ];
    }

    public function getStages(): \yii\db\ActiveQuery
    {
        return $this->hasMany(PipelineStage::class, ['pipeline_id' => 'id'])->orderBy('position');
    }

    public function getDeals(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Deal::class, ['pipeline_id' => 'id']);
    }
}
