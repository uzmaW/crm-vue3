<?php

declare(strict_types=1);

namespace packages\upload\src\models;

use Yii;
use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Media model.
 *
 * @property int $id
 * @property int $tenant_id
 * @property string $name
 * @property string $file_name
 * @property string $disk
 * @property string $path
 * @property int $size
 * @property string $mime_type
 * @property array|null $meta
 * @property string $created_at
 * @property string $updated_at
 */
class Media extends ActiveRecord
{
    public const DISK_LOCAL = 'local';

    public const DISK_S3 = 's3';

    public static function tableName(): string
    {
        return 'media';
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
            [['tenant_id', 'name', 'file_name', 'path'], 'required'],
            [['tenant_id', 'size'], 'integer'],
            [['meta'], 'safe'],
            [['name', 'file_name'], 'string', 'max' => 255],
            [['disk'], 'string', 'max' => 50],
            [['path'], 'string', 'max' => 500],
            [['mime_type'], 'string', 'max' => 100],
            [['disk'], 'default', 'value' => self::DISK_LOCAL],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'tenant_id' => 'Tenant ID',
            'name' => 'Name',
            'file_name' => 'File Name',
            'disk' => 'Disk',
            'path' => 'Path',
            'size' => 'Size',
            'mime_type' => 'MIME Type',
            'meta' => 'Meta',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public function getUrl(): string
    {
        return Yii::$app->getModule( 'upload' )->getMediaUrl( $this );
    }

    public function getFormattedSize(): string
    {
        $bytes = $this->size;
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;
        while ( $bytes >= 1024 && $i < count( $units ) - 1 )
        {
            $bytes /= 1024;
            $i++;
        }
        return round( $bytes, 2 ) . ' ' . $units[$i];
    }

    public function isImage(): bool
    {
        return str_starts_with( $this->mime_type, 'image/' );
    }
}
