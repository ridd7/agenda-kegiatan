<?php

namespace app\models;

use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;

use Yii;

/**
 * This is the model class for table "pegawai".
 *
 * @property int $id
 * @property string $nip
 * @property string $nama_pegawai
 * @property int $id_bidang
 * @property int $id_jabatan
 * @property int $id_golongan
 * @property int $created_by
 * @property int $updated_by
 * @property int $created_at
 * @property int $updated_at
 *
 * @property PegawaiBidang $bidang
 * @property PegawaiGolongan $golongan
 * @property PegawaiJabatan $jabatan
 * @property User[] $users
 */
class Pegawai extends \yii\db\ActiveRecord
{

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
    public static function tableName()
    {
        return 'pegawai';
    }



    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_bidang', 'id_jabatan', 'id_golongan', 'id_sub_unit', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['nama_pegawai', 'id_bidang', 'id_jabatan', 'id_golongan'], 'required'],
            [['nip'], 'string', 'max' => 50],
            [['nama_pegawai'], 'string', 'max' => 150],
            [['id_sub_unit'], 'exist', 'skipOnError' => true, 'targetClass' => DataSubUnit::class, 'targetAttribute' => ['id_sub_unit' => 'id']],
            [['id_bidang'], 'exist', 'skipOnError' => true, 'targetClass' => PegawaiBidang::class, 'targetAttribute' => ['id_bidang' => 'id']],
            [['id_golongan'], 'exist', 'skipOnError' => true, 'targetClass' => PegawaiGolongan::class, 'targetAttribute' => ['id_golongan' => 'id']],
            [['id_jabatan'], 'exist', 'skipOnError' => true, 'targetClass' => PegawaiJabatan::class, 'targetAttribute' => ['id_jabatan' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'nip' => 'Nip',
            'nama_pegawai' => 'Nama Pegawai',
            'id_bidang' => 'Bidang',
            'id_jabatan' => 'Jabatan',
            'id_sub_unit' => 'Asal SKPD',
            'id_golongan' => 'Id Golongan',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Bidang]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getBidang()
    {
        return $this->hasOne(PegawaiBidang::class, ['id' => 'id_bidang']);
    }

    /**
     * Gets query for [[Golongan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getGolongan()
    {
        return $this->hasOne(PegawaiGolongan::class, ['id' => 'id_golongan']);
    }

    public function getSubUnit()
    {
        return $this->hasOne(DataSubUnit::class, ['id' => 'id_sub_unit']);
    }

    /**
     * Gets query for [[Jabatan]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getJabatan()
    {
        return $this->hasOne(PegawaiJabatan::class, ['id' => 'id_jabatan']);
    }

    /**
     * Gets query for [[Users]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getUsers()
    {
        return $this->hasMany(User::class, ['id_pegawai' => 'id']);
    }
}
