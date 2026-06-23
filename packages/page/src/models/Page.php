<?php

declare(strict_types=1);

namespace packages\page\src\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Page model
 *
 * @property int $id
 * @property int $tenant_id
 * @property string $title
 * @property string $slug
 * @property string $content
 * @property int $template_id
 * @property string $status
 * @property array|null $meta (title, description, keywords)
 * @property string $created_at
 * @property string $updated_at
 *
 * @property PageTemplate $template
 */
class Page extends ActiveRecord
{
    public const STATUS_DRAFT = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_ARCHIVED = 'archived';

    public static function tableName(): string
    {
        return 'page';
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
            [['tenant_id', 'title', 'slug'], 'required'],
            [['tenant_id', 'template_id'], 'integer'],
            [['content', 'meta'], 'safe'],
            [['title', 'slug'], 'string', 'max' => 255],
            [['status'], 'string', 'max' => 20],
            [['slug'], 'unique', 'targetAttribute' => ['tenant_id', 'slug']],
            [['status'], 'default', 'value' => self::STATUS_DRAFT],
            [['status'], 'in', 'range' => [self::STATUS_DRAFT, self::STATUS_PUBLISHED, self::STATUS_ARCHIVED]],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'title' => 'Title',
            'slug' => 'Slug',
            'content' => 'Content',
            'template_id' => 'Template',
            'status' => 'Status',
            'meta' => 'SEO Meta',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getTemplate(): \yii\db\ActiveQuery
    {
        return $this->hasOne(PageTemplate::class, ['id' => 'template_id']);
    }

    public function isPublished(): bool
    {
        return $this->status === self::STATUS_PUBLISHED;
    }

    public static function findBySlug(string $slug, int $tenantId): ?static
    {
        return static::find()
            ->where(['slug' => $slug, 'tenant_id' => $tenantId, 'status' => self::STATUS_PUBLISHED])
            ->one();
    }
}
