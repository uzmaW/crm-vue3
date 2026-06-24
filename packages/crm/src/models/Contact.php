<?php

declare(strict_types=1);

namespace packages\crm\src\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Contact model.
 *
 * @property int $id
 * @property int $tenant_id
 * @property string $first_name
 * @property string $last_name
 * @property string $email
 * @property string $phone
 * @property string $position
 * @property int $company_id
 * @property int $created_by
 * @property string $created_at
 * @property string $updated_at
 */
class Contact extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'crm_contact';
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
            [['tenant_id', 'first_name'], 'required'],
            [['tenant_id', 'company_id', 'created_by'], 'integer'],
            [['first_name', 'last_name', 'email', 'position'], 'string', 'max' => 100],
            [['phone'], 'string', 'max' => 50],
            [['email'], 'email'],
            [['email'], 'unique', 'targetAttribute' => ['tenant_id', 'email']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'first_name' => 'First Name',
            'last_name' => 'Last Name',
            'email' => 'Email',
            'phone' => 'Phone',
            'position' => 'Position',
            'company_id' => 'Company',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getFullName(): string
    {
        return trim( $this->first_name . ' ' . $this->last_name );
    }

    public function getCompany(): \yii\db\ActiveQuery
    {
        return $this->hasOne( Company::class, ['id' => 'company_id'] );
    }

    public function getDeals(): \yii\db\ActiveQuery
    {
        return $this->hasMany( Deal::class, ['contact_id' => 'id'] );
    }

    public function getActivities(): \yii\db\ActiveQuery
    {
        return $this->hasMany( Activity::class, ['contact_id' => 'id'] );
    }
}
