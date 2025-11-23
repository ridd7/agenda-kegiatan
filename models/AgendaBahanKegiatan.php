<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "agenda_bahan_kegiatan".
 *
 * @property int $id
 * @property int $id_kegiatan
 * @property string $nama_file
 * @property string $nama_file_asli
 * @property string|null $mime_type
 * @property string|null $keterangan
 * @property int|null $created_by
 * @property int|null $created_at
 * @property int|null $updated_at
 */
class AgendaBahanKegiatan extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'agenda_bahan_kegiatan';
    }

    public function rules()
    {
        return [
            [['id_kegiatan', 'nama_file', 'nama_file_asli'], 'required'],
            [['id_kegiatan', 'created_by', 'created_at', 'updated_at'], 'integer'],
            [['keterangan'], 'string'],
            [['nama_file', 'nama_file_asli'], 'string', 'max' => 255],
            [['mime_type'], 'string', 'max' => 50],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_kegiatan' => 'ID Kegiatan',
            'nama_file' => 'Nama File',
            'nama_file_asli' => 'Nama File Asli',
            'mime_type' => 'Tipe File',
            'keterangan' => 'Keterangan',
            'created_by' => 'Dibuat Oleh',
            'created_at' => 'Dibuat Pada',
            'updated_at' => 'Diperbarui Pada',
        ];
    }

    public function getAgenda()
    {
        return $this->hasOne(AgendaKegiatan::class, ['id' => 'id_kegiatan']);
    }
}
