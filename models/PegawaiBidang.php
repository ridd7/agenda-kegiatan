<?php

namespace app\models;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use Yii;

/**
 * This is the model class for table "pegawai_bidang".
 *
 * @property int $id
 * @property string $nama_bidang
 * @property int $created_by
 * @property int $updated_by
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Pegawai[] $pegawais
 */
class PegawaiBidang extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'pegawai_bidang';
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
            [['nama_bidang'], 'required'],
            [['id_sub_unit','created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['nama_bidang'], 'string', 'max' => 220],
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
            'nama_bidang' => 'Nama Bidang',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'id_sub_unit' => 'Asal SKPD',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Pegawais]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getPegawais()
    {
        return $this->hasMany(Pegawai::class, ['id_bidang' => 'id']);
    }

    public function getSubUnit()
    {
        return $this->hasOne(DataSubUnit::class, ['id' => 'id_sub_unit']);
    }
}
