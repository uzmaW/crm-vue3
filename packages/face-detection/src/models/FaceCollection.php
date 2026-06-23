<?php

declare(strict_types=1);

namespace packages\face\src\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * FaceCollection model - groups of faces
 */
class FaceCollection extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'face_collection';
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
            [['tenant_id', 'name'], 'required'],
            [['tenant_id'], 'integer'],
            [['name'], 'string', 'max' => 100],
            [['description'], 'string'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'name' => 'Name',
            'description' => 'Description',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getFaces(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Face::class, ['collection_id' => 'id']);
    }
}
