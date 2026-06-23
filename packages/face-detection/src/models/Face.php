<?php

declare(strict_types=1);

namespace packages\face\src\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * Face model - stores face data and encoding
 */
class Face extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'face';
    }

    public function rules(): array
    {
        return [
            [['collection_id', 'tenant_id', 'label', 'image_path'], 'required'],
            [['collection_id', 'tenant_id'], 'integer'],
            [['label'], 'string', 'max' => 100],
            [['image_path'], 'string', 'max' => 500],
            [['encoding'], 'safe'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'collection_id' => 'Collection',
            'tenant_id' => 'Tenant ID',
            'label' => 'Label',
            'image_path' => 'Image Path',
            'encoding' => 'Face Encoding',
            'created_at' => 'Created At',
        ];
    }

    public function getCollection(): \yii\db\ActiveQuery
    {
        return $this->hasOne(FaceCollection::class, ['id' => 'collection_id']);
    }

    public function getImageUrl(): string
    {
        return '/uploads/' . $this->image_path;
    }
}
