<?php

namespace app\models;

use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use Yii;

/**
 * This is the model class for table "jadwal_rapat_tempat".
 *
 * @property int $id
 * @property string $nama_tempat
 * @property int $maks_peserta
 * @property int $created_by
 * @property int $updated_by
 * @property int $created_at
 * @property int $updated_at
 *
 * @property JadwalRapat[] $jadwalRapats
 */
class JadwalRapatTempat extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'jadwal_rapat_tempat';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['nama_tempat', 'maks_peserta'], 'required'],
            [['maks_peserta', 'id_sub_unit', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['nama_tempat'], 'string', 'max' => 255],
            [['id_sub_unit'], 'exist', 'skipOnError' => true, 'targetClass' => DataSubUnit::class, 'targetAttribute' => ['id_sub_unit' => 'id']],
        ];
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
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_sub_unit' => 'Asal SKPD',
            'nama_tempat' => 'Nama Tempat',
            'maks_peserta' => 'Maks Peserta',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[JadwalRapats]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJadwalRapats()
    {
        return $this->hasMany(JadwalRapat::class, ['id_tempat' => 'id']);
    }

    public function getSubUnit()
    {
        return $this->hasOne(DataSubUnit::class, ['id' => 'id_sub_unit']);
    }
}
