<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "jadwal_rapat".
 * UPDATED: Disposisi untuk data lama diambil dari bidang pegawai yang membuat
 */
class JadwalRapat extends \yii\db\ActiveRecord
{
    public static function tableName()
    {
        return 'jadwal_rapat';
    }

    public function rules()
    {
        return [
            [['waktu_mulai', 'waktu_selesai', 'id_tempat'], 'required'],
            [['id_kegiatan', 'waktu_mulai', 'waktu_selesai', 'id_tempat', 'jumlah_peserta', 'status', 'id_sub_unit', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['deskripsi_hasil_rapat'], 'string'],
            [['nama_rapat'], 'string', 'max' => 220],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_kegiatan' => 'ID Kegiatan',
            'waktu_mulai' => 'Waktu Mulai',
            'waktu_selesai' => 'Waktu Selesai',
            'id_tempat' => 'Tempat',
            'jumlah_peserta' => 'Jumlah Peserta',
            'id_sub_unit' => 'Sub Unit',
            'nama_rapat' => 'Nama Rapat',
            'deskripsi_hasil_rapat' => 'Deskripsi Hasil Rapat',
        ];
    }

    /**
     * RELASI KE AGENDA KEGIATAN
     */
    public function getAgendaKegiatan()
    {
        return $this->hasOne(AgendaKegiatan::class, ['id' => 'id_kegiatan']);
    }

    /**
     * RELASI KE TEMPAT RAPAT
     */
    public function getTempat()
    {
        return $this->hasOne(JadwalRapatTempat::class, ['id' => 'id_tempat']);
    }

    /**
     * RELASI KE KONSUMSI
     */
    public function getKonsumsi()
    {
        return $this->hasMany(JadwalRapatKonsumsi::class, ['id_rapat' => 'id']);
    }

    /**
     * RELASI KE SUB UNIT
     */
    public function getSubUnit()
    {
        return $this->hasOne(DataSubUnit::class, ['id' => 'id_sub_unit']);
    }

    /**
     * RELASI KE USER YANG MEMBUAT
     */
    public function getCreatedBy()
    {
        return $this->hasOne(User::class, ['id' => 'created_by']);
    }

    /**
     * RELASI KE FILE RAPAT
     */
    public function getFiles()
    {
        return $this->hasMany(JadwalRapatFile::class, ['jadwal_rapat_id' => 'id']);
    }

    /**
     * GET DISPOSISI (UPDATED - untuk data lama dan baru)
     * 
     * Prioritas:
     * 1. Jika ada id_kegiatan → ambil dari agenda_disposisi
     * 2. Jika tidak ada id_kegiatan → ambil dari bidang pegawai yang membuat (created_by)
     * 
     * @return array
     */
    public function getDisposisiList()
    {
        // Prioritas 1: Dari agenda kegiatan (data baru)
        if ($this->id_kegiatan && $this->agendaKegiatan) {
            $disposisiData = AgendaDisposisi::find()
                ->where(['id_agenda' => $this->id_kegiatan])
                ->all();
            
            if (!empty($disposisiData)) {
                $list = [];
                foreach ($disposisiData as $d) {
                    if ($d->disposisis) {
                        $list[] = $d->disposisis->nama_disposisi;
                    }
                }
                return $list;
            }
        }
        
        // Prioritas 2: Dari bidang pegawai yang membuat (data lama)
        if ($this->created_by) {
            $user = User::findOne($this->created_by);
            if ($user && $user->pegawaii && $user->pegawaii->bidang) {
                return [$user->pegawaii->bidang->nama_bidang];
            }
        }
        
        return [];
    }

    /**
     * GET DISPOSISI sebagai string
     */
    public function getDisposisiString()
    {
        $list = $this->getDisposisiList();
        if (empty($list)) {
            return '-';
        }
        return implode(', ', $list);
    }

    /**
     * GET TOTAL ANGGARAN KONSUMSI
     */
    public function getTotalAnggaran()
    {
        $total = 0;
        $peserta = $this->jumlah_peserta ?: 0;
        foreach ($this->konsumsi as $k) {
            $total += ($k->harga_satuan * $peserta);
        }
        return $total;
    }

    /**
     * Helper: Format tanggal Indonesia
     */
    public function tgl_indo($tanggal)
    {
        $bulan = array(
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

        $hari = array(
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            7 => 'Minggu'
        );

        $pecahkan = explode('-', $tanggal);

        return $hari[(int)$pecahkan[0]] . ', ' . $pecahkan[3] . ' ' . $bulan[(int)$pecahkan[2]] . ' ' . $pecahkan[1];
    }

    /**
     * Helper: Check if meeting has passed
     */
    public function isPast()
    {
        return $this->waktu_selesai < time();
    }

    /**
     * Helper: Check if meeting is today
     */
    public function isToday()
    {
        $today_start = strtotime('today');
        $today_end = strtotime('tomorrow') - 1;
        return ($this->waktu_mulai >= $today_start && $this->waktu_mulai <= $today_end);
    }

    /**
     * Helper: Check if meeting is upcoming
     */
    public function isUpcoming()
    {
        return $this->waktu_mulai > time();
    }
}