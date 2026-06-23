<?php

declare(strict_types=1);

namespace packages\page\src\models;

use Yii;
use yii\db\ActiveRecord;

/**
 * PageTemplate model
 *
 * @property int $id
 * @property int $tenant_id
 * @property string $name
 * @property string $content
 * @property array|null $variables
 */
class PageTemplate extends ActiveRecord
{
    public static function tableName(): string
    {
        return 'page_template';
    }

    public function rules(): array
    {
        return [
            [['tenant_id', 'name', 'content'], 'required'],
            [['tenant_id'], 'integer'],
            [['content', 'variables'], 'safe'],
            [['name'], 'string', 'max' => 100],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'name' => 'Name',
            'content' => 'Content',
            'variables' => 'Variables',
        ];
    }

    public function getPages(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Page::class, ['template_id' => 'id']);
    }
}
