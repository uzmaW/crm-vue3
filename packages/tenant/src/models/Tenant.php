<?php

declare(strict_types=1);

namespace packages\tenant\src\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Tenant model.
 *
 * @property int $id
 * @property string $name
 * @property string $domain
 * @property string $slug
 * @property int $status
 * @property array|null $settings
 * @property string $created_at
 * @property string $updated_at
 */
class Tenant extends ActiveRecord
{
    public const STATUS_INACTIVE = 0;

    public const STATUS_ACTIVE = 10;

    public static function tableName(): string
    {
        return 'tenant';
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
            [['name', 'domain', 'slug'], 'required'],
            [['status'], 'integer'],
            [['settings'], 'safe'],
            [['name', 'domain'], 'string', 'max' => 255],
            [['slug'], 'string', 'max' => 100],
            [['domain'], 'unique'],
            [['slug'], 'unique'],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'domain' => 'Domain',
            'slug' => 'Slug',
            'status' => 'Status',
            'settings' => 'Settings',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public static function findByDomain( string $domain ): ?static
    {
        return static::find()->where( ['domain' => $domain] )->one();
    }

    public static function findBySlug( string $slug ): ?static
    {
        return static::find()->where( ['slug' => $slug] )->one();
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function getSetting( string $key, mixed $default = null ): mixed
    {
        return $this->settings[$key] ?? $default;
    }

    public function setSetting( string $key, mixed $value ): void
    {
        $settings = $this->settings ?? [];
        $settings[$key] = $value;
        $this->settings = $settings;
    }
}
