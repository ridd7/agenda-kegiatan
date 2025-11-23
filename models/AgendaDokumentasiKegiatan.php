<?php

namespace app\models;

use Yii;

/**
 * Model AgendaDokumentasiKegiatan
 * FIX: Disable TimestampBehavior agar created_at tidak berubah
 */
class AgendaDokumentasiKegiatan extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'agenda_dokumentasi_kegiatan';
    }

    /**
     * DISABLE BEHAVIORS - set manual di controller
     */
    public function behaviors()
    {
        return [
            // COMMENT atau HAPUS TimestampBehavior
            // agar created_at tidak berubah saat reload
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_kegiatan', 'nama_file'], 'required'],
            [['id_kegiatan', 'created_by', 'created_at', 'updated_at'], 'integer'],
            [['nama_file', 'nama_file_asli', 'mime_type', 'kategori', 'keterangan'], 'string'],
            [['kategori'], 'in', 'range' => ['Absensi', 'Foto/Video', 'Notulensi']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_kegiatan' => 'ID Kegiatan',
            'nama_file' => 'Nama File',
            'nama_file_asli' => 'Nama File Asli',
            'mime_type' => 'Mime Type',
            'kategori' => 'Kategori',
            'keterangan' => 'Keterangan',
            'created_by' => 'Created By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Relasi ke AgendaKegiatan
     */
    public function getKegiatan()
    {
        return $this->hasOne(AgendaKegiatan::class, ['id' => 'id_kegiatan']);
    }
}