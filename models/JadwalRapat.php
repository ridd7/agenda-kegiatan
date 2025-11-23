<?php

namespace app\models;

use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use Yii;

/**
 * This is the model class for table "jadwal_rapat".
 *
 * @property int $id
 * @property int|null $id_kegiatan
 * @property int $waktu_mulai
 * @property int $waktu_selesai
 * @property int $id_tempat
 * @property int $jumlah_peserta
 * @property int|null $status
 * @property int $created_by
 * @property int $updated_by
 * @property int $created_at
 * @property int $updated_at
 * @property string|null $nama_rapat
 *
 * @property JadwalRapatFile[] $jadwalRapatFiles
 * @property JadwalRapatKonsumsi[] $jadwalRapatKonsumsis
 * @property AgendaKegiatan $kegiatan
 * @property JadwalRapatTempat $tempat
 */
class JadwalRapat extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'jadwal_rapat';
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
            [['id_kegiatan', 'id_tempat', 'id_sub_unit','jumlah_peserta', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['waktu_mulai', 'waktu_selesai', 'id_tempat'], 'required'],
            [['jumlah_peserta'], 'safe'],
            [['deskripsi_hasil_rapat'], 'string'],
            [['nama_rapat'], 'string', 'max' => 220],
            [['id_sub_unit'], 'exist', 'skipOnError' => true, 'targetClass' => DataSubUnit::class, 'targetAttribute' => ['id_sub_unit' => 'id']],
            [['id_kegiatan'], 'exist', 'skipOnError' => true, 'targetClass' => AgendaKegiatan::class, 'targetAttribute' => ['id_kegiatan' => 'id']],
            [['id_tempat'], 'exist', 'skipOnError' => true, 'targetClass' => JadwalRapatTempat::class, 'targetAttribute' => ['id_tempat' => 'id']],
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
            'waktu_mulai' => 'Waktu Mulai',
            'waktu_selesai' => 'Waktu Selesai',
            'id_tempat' => 'Id Tempat',
            'jumlah_peserta' => 'Jumlah Peserta',
            'status' => 'Status',
            'id_sub_unit' => 'Asal SKPD',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'nama_rapat' => 'Nama Rapat',
            'deskripsi_hasil_rapat' => 'Deskripsi Hasil Rapat',
        ];
    }

    /**
     * Gets query for [[JadwalRapatFiles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFiles()
    {
        return $this->hasMany(JadwalRapatFile::class, ['jadwal_rapat_id' => 'id']);
    }
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * Gets query for [[JadwalRapatKonsumsis]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getKonsumsi()
    {
        return $this->hasMany(JadwalRapatKonsumsi::class, ['id_rapat' => 'id']);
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

    /**
     * Gets query for [[Tempat]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getTempat()
    {
        return $this->hasOne(JadwalRapatTempat::class, ['id' => 'id_tempat']);
    }

    public function getSubUnit()
    {
        return $this->hasOne(DataSubUnit::class, ['id' => 'id_sub_unit']);
    }
    
    public function tgl_indo($tanggal)
    {
        $bulan = array (
            1 =>   'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        );
        
        $hari = array (
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu'
        );
        
        $pecahkan = explode('-', $tanggal);
        
        return $hari[ (int)$pecahkan[0] ]. ', '. $pecahkan[3] . ' ' . $bulan[ (int)$pecahkan[2] ] . ' ' . $pecahkan[1];
        
    }

}
