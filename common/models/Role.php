<?php

declare(strict_types=1);

namespace common\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Role model for RBAC.
 *
 * @property int $id
 * @property string $name
 * @property string $label
 * @property string|null $description
 * @property bool $is_system
 * @property int $created_at
 * @property int $updated_at
 * @property Permission[] $permissions
 * @property User[] $users
 */
class Role extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%role}}';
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
            [['name', 'label'], 'required'],
            [['name', 'label'], 'string', 'max' => 128],
            [['description'], 'string'],
            [['is_system'], 'boolean'],
            [['name'], 'unique'],
            [['name'], 'match', 'pattern' => '/^[a-z\-]+$/'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'label' => 'Label',
            'description' => 'Description',
            'is_system' => 'System Role',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getPermissions(): \yii\db\ActiveQuery
    {
        return $this->hasMany(Permission::class, ['id' => 'permission_id'])
            ->viaTable('{{%role_permission}}', ['role_id' => 'id']);
    }

    public function getUsers(): \yii\db\ActiveQuery
    {
        return $this->hasMany(User::class, ['id' => 'user_id'])
            ->viaTable('{{%user_role}}', ['role_id' => 'id']);
    }

    public function getPermissionNames(): array
    {
        return $this->getPermissions()->select('name')->column();
    }

    public function getPermissionIds(): array
    {
        return $this->getPermissions()->select('id')->column();
    }
}
