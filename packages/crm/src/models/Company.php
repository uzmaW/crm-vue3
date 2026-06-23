<?php

declare(strict_types=1);

namespace packages\crm\src\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Company model
 */
class Company extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'crm_company';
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
            [['name', 'industry', 'website'], 'string', 'max' => 255],
            [['website'], 'url'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'name' => 'Name',
            'industry' => 'Industry',
            'website' => 'Website',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getContacts(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Contact::class, ['company_id' => 'id']);
    }

    public function getDeals(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Deal::class, ['company_id' => 'id']);
    }
}
