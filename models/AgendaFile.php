<?php

namespace app\models;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use Yii;

/**
 * This is the model class for table "agenda_file".
 *
 * @property int $id
 * @property int|null $id_kegiatan
 * @property string|null $nama_file
 * @property string|null $nama_file_asli
 * @property string|null $mime_type
 * @property string|null $keterangan
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property AgendaKegiatan $kegiatan
 */
class AgendaFile extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'agenda_file';
    }

    public function behaviors()
    {
        return [
            TimestampBehavior::class,
            BlameableBehavior::class,
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_kegiatan', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['nama_file', 'nama_file_asli'], 'string', 'max' => 255],
            [['mime_type', 'keterangan'], 'string', 'max' => 20],
            [['id_kegiatan'], 'exist', 'skipOnError' => true, 'targetClass' => AgendaKegiatan::class, 'targetAttribute' => ['id_kegiatan' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_kegiatan' => 'Id Kegiatan',
            'nama_file' => 'Nama File',
            'nama_file_asli' => 'Nama File Asli',
            'mime_type' => 'Mime Type',
            'keterangan' => 'Keterangan',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Kegiatan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKegiatan()
    {
        return $this->hasOne(AgendaKegiatan::class, ['id' => 'id_kegiatan']);
    }
}
