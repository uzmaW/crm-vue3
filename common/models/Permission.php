<?php

declare(strict_types=1);

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Permission model for RBAC.
 *
 * @property int $id
 * @property string $name
 * @property string $label
 * @property string|null $description
 * @property string $module
 * @property int $created_at
 * @property int $updated_at
 * @property Role[] $roles
 */
class Permission extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%permission}}';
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
            [['name', 'label', 'module'], 'required'],
            [['name', 'label'], 'string', 'max' => 128],
            [['module'], 'string', 'max' => 64],
            [['description'], 'string'],
            [['name'], 'unique'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'label' => 'Label',
            'description' => 'Description',
            'module' => 'Module',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getRoles(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Role::class, ['id' => 'role_id'])
            ->viaTable('{{%role_permission}}', ['permission_id' => 'id']);
    }
}
