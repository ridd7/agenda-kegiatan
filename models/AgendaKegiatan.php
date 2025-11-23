<?php

namespace app\models;

use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use Yii;

/**
 * This is the model class for table "agenda_kegiatan".
 *
 * @property int $id
 * @property string $nama_rapat
 * @property int $tgl_kegiatan
 * @property string $tempat
 * @property string $no_surat
 * @property string $asal_surat
 * @property string $no_surat_bappeda
 * @property string|null $catatan
 * @property int $created_by
 * @property int $updated_by
 * @property int $created_at
 * @property int $updated_at
 *
 * @property AgendaDisposisi[] $agendaDisposisis
 * @property AgendaFile[] $agendaFiles
 * @property JadwalRapat[] $jadwalRapats
 */
class AgendaKegiatan extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'agenda_kegiatan';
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
            [['nama_rapat', 'tempat'], 'required', 'message' => '{attribute} wajib diisi.'],
            [['nama_rapat', 'no_surat', 'asal_surat', 'no_surat_bappeda', 'catatan'], 'string'],
            [['no_surat_bappeda', 'no_surat', 'asal_surat'], 'safe'],
            [   'no_surat',
                'unique',
                'targetAttribute' => 'no_surat',
                'filter' => function ($query) {
                    if (!$this->isNewRecord) {
                        $query->andWhere(['not', ['id' => $this->id]]);
                    }
                },
                'message' => 'Agenda rapat dengan nomor surat tersebut sudah dibuat.',
            ],
            [['tgl_kegiatan', 'created_by', 'updated_by', 'created_at', 'updated_at', 'id_sub_unit', 'id_jadwal'], 'integer'],
            [['tempat'], 'string', 'max' => 200],
            [['id_sub_unit'], 'exist', 'skipOnError' => true, 'targetClass' => DataSubUnit::class, 'targetAttribute' => ['id_sub_unit' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nama_rapat' => 'Nama Rapat/Kegiatan',
            'tgl_kegiatan' => 'Tgl Kegiatan',
            'id_sub_unit' => 'Id Sub Unit',
            'tempat' => 'Tempat',
            'no_surat' => 'No Surat',
            'asal_surat' => 'Asal Surat',
            'no_surat_bappeda' => 'No Surat Bappeda',
            'catatan' => 'Catatan',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'id_jadwal' => 'Jadwal Ruang Rapat',
        ];
    }

    /**
     * Gets query for [[AgendaDisposisis]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDisposisi()
    {
        return $this->hasMany(AgendaDisposisi::class, ['id_agenda' => 'id']);
    }

    public function getData()
    {
        return $this->hasMany(AgendaDataDisposisi::class, ['id' => 'id_disposisi'])->viaTable('agenda_disposisi', ['id_agenda' => 'id']);
    }

    /**
     * Gets query for [[AgendaFiles]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getFiles()
    {
        return $this->hasMany(AgendaFile::class, ['id_kegiatan' => 'id']);
    }

    /**
     * Gets query for [[JadwalRapats]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJadwalRapats()
    {
        return $this->hasMany(JadwalRapat::class, ['id_kegiatan' => 'id']);
    }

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

    public function getSubUnit()
    {
        return $this->hasOne(DataSubUnit::class, ['id' => 'id_sub_unit']);
    }

    public function getDokumentasi()
    {
        return $this->hasMany(AgendaDokumentasiKegiatan::class, ['id_kegiatan' => 'id'])
                    ->orderBy(['kategori' => SORT_ASC, 'created_at' => SORT_DESC]);
    }

    public function getDokumentasiCount()
    {
        return $this->getDokumentasi()->count();
    }

    public function getDokumentasiByKategori($kategori)
    {
        return $this->getDokumentasi()->where(['kategori' => $kategori]);
    }
}
