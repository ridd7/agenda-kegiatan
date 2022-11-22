<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "jadwal_rapat_konsumsi".
 *
 * @property int $id
 * @property int|null $id_rapat
 * @property string $nama_makanan
 * @property string $jenis_makanan
 * @property string $satuan
 * @property int $harga_satuan
 * @property int $created_by
 * @property int $updated_by
 * @property int $created_at
 * @property int $updated_at
 *
 * @property JadwalRapat $rapat
 */
class JadwalRapatKonsumsi extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'jadwal_rapat_konsumsi';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_rapat', 'harga_satuan', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['nama_makanan', 'jenis_makanan', 'satuan', 'harga_satuan', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'required'],
            [['satuan'], 'string'],
            [['nama_makanan', 'jenis_makanan'], 'string', 'max' => 100],
            [['id_rapat'], 'exist', 'skipOnError' => true, 'targetClass' => JadwalRapat::class, 'targetAttribute' => ['id_rapat' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_rapat' => 'Id Rapat',
            'nama_makanan' => 'Nama Makanan',
            'jenis_makanan' => 'Jenis Makanan',
            'satuan' => 'Satuan',
            'harga_satuan' => 'Harga Satuan',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Rapat]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getRapat()
    {
        return $this->hasOne(JadwalRapat::class, ['id' => 'id_rapat']);
    }
}
