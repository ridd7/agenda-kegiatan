<?php

namespace app\models;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use Yii;

/**
 * This is the model class for table "jadwal_rapat_file".
 *
 * @property int $id
 * @property int $jadwal_rapat_id
 * @property string|null $mime_type
 * @property string|null $nama_file
 * @property string|null $nama_file_asli
 * @property string|null $keterangan
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property int|null $created_at
 * @property int|null $updated_at
 *
 * @property JadwalRapat $jadwalRapat
 */
class JadwalRapatFile extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'jadwal_rapat_file';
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
            [['jadwal_rapat_id'], 'required'],
            [['jadwal_rapat_id', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['mime_type'], 'string', 'max' => 200],
            [['nama_file', 'nama_file_asli'], 'string', 'max' => 255],
            [['nama_file_asli'], 'file', 'skipOnEmpty' => true],
            [['jadwal_rapat_id'], 'exist', 'skipOnError' => true, 'targetClass' => JadwalRapat::class, 'targetAttribute' => ['jadwal_rapat_id' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'jadwal_rapat_id' => 'Jadwal Rapat ID',
            'mime_type' => 'Mime Type',
            'nama_file' => 'Nama File',
            'nama_file_asli' => 'Nama File Asli',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[JadwalRapat]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJadwalRapat()
    {
        return $this->hasOne(JadwalRapat::class, ['id' => 'jadwal_rapat_id']);
    }
}
