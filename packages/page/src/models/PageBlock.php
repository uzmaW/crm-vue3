<?php

declare(strict_types=1);

namespace packages\page\src\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * PageBlock model - reusable content blocks for page building
 *
 * @property int $id
 * @property int $tenant_id
 * @property string $name
 * @property string $type (text, image, video, html, widget)
 * @property string $content
 * @property array|null $settings
 */
class PageBlock extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'page_block';
    }

    public function rules(): array
    {
        return [
            [['tenant_id', 'name', 'type'], 'required'],
            [['tenant_id'], 'integer'],
            [['content', 'settings'], 'safe'],
            [['name'], 'string', 'max' => 100],
            [['type'], 'string', 'max' => 50],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'name' => 'Name',
            'type' => 'Type',
            'content' => 'Content',
            'settings' => 'Settings',
        ];
    }
}
