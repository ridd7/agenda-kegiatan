<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "data_sub_unit".
 *
 * @property int $id
 * @property string|null $kd_sub_unit
 * @property string|null $sub_unit
 * @property int|null $created_at
 * @property int|null $updated_at
 * @property int|null $created_by
 * @property int|null $updated_by
 *
 * @property AgendaDataDisposisi[] $agendaDataDisposisis
 * @property AgendaKegiatan[] $agendaKegiatans
 * @property JadwalRapatTempat[] $jadwalRapatTempats
 * @property JadwalRapat[] $jadwalRapats
 * @property PegawaiBidang[] $pegawaiBidangs
 * @property PegawaiJabatan[] $pegawaiJabatans
 * @property Pegawai[] $pegawais
 */
class DataSubUnit extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'data_sub_unit';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['sub_unit'], 'string'],
            [['created_at', 'updated_at', 'created_by', 'updated_by'], 'integer'],
            [['kd_sub_unit'], 'string', 'max' => 10],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'kd_sub_unit' => 'Kd Sub Unit',
            'sub_unit' => 'Sub Unit',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
        ];
    }

    /**
     * Gets query for [[AgendaDataDisposisis]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAgendaDataDisposisis()
    {
        return $this->hasMany(AgendaDataDisposisi::class, ['id_sub_unit' => 'id']);
    }

    /**
     * Gets query for [[AgendaKegiatans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAgendaKegiatans()
    {
        return $this->hasMany(AgendaKegiatan::class, ['id_sub_unit' => 'id']);
    }

    /**
     * Gets query for [[JadwalRapatTempats]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJadwalRapatTempats()
    {
        return $this->hasMany(JadwalRapatTempat::class, ['id_sub_unit' => 'id']);
    }

    /**
     * Gets query for [[JadwalRapats]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJadwalRapats()
    {
        return $this->hasMany(JadwalRapat::class, ['id_sub_unit' => 'id']);
    }

    /**
     * Gets query for [[PegawaiBidangs]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPegawaiBidangs()
    {
        return $this->hasMany(PegawaiBidang::class, ['id_sub_unit' => 'id']);
    }

    /**
     * Gets query for [[PegawaiJabatans]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPegawaiJabatans()
    {
        return $this->hasMany(PegawaiJabatan::class, ['id_sub_unit' => 'id']);
    }

    /**
     * Gets query for [[Pegawais]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPegawais()
    {
        return $this->hasMany(Pegawai::class, ['id_sub_unit' => 'id']);
    }
}
