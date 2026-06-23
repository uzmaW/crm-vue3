<?php

declare(strict_types=1);

namespace packages\crm\src\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * PipelineStage model
 */
class PipelineStage extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'crm_pipeline_stage';
    }

    public function rules(): array
    {
        return [
            [['pipeline_id', 'name', 'position'], 'required'],
            [['pipeline_id', 'position', 'probability'], 'integer'],
            [['name'], 'string', 'max' => 100],
            [['probability'], 'default', 'value' => 0],
            [['probability'], 'range', 'min' => 0, 'max' => 100],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'pipeline_id' => 'Pipeline',
            'name' => 'Name',
            'position' => 'Position',
            'probability' => 'Probability (%)',
        ];
    }

    public function getPipeline(): \yii\db\ActiveQuery
    {
        return $this->hasOne(Pipeline::class, ['id' => 'pipeline_id']);
    }

    public function getDeals(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Deal::class, ['stage_id' => 'id']);
    }
}
