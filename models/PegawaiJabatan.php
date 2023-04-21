<?php

namespace app\models;

use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use Yii;

/**
 * This is the model class for table "pegawai_jabatan".
 *
 * @property int $id
 * @property string $nama_jabatan
 * @property int $created_by
 * @property int $updated_by
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Pegawai[] $pegawais
 */
class PegawaiJabatan extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pegawai_jabatan';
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
            [['nama_jabatan'], 'required'],
            [['id_sub_unit','created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['nama_jabatan'], 'string', 'max' => 220],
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
            'nama_jabatan' => 'Nama Jabatan',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
            'id_sub_unit' => 'Asal SKPD',
        ];
    }

    /**
     * Gets query for [[Pegawais]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPegawais()
    {
        return $this->hasMany(Pegawai::class, ['id_jabatan' => 'id']);
    }

    public function getSubUnit()
    {
        return $this->hasOne(DataSubUnit::class, ['id' => 'id_sub_unit']);
    }
}
