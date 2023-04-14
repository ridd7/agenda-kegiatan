<?php

namespace app\models;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;
use Yii;

/**
 * This is the model class for table "agenda_data_disposisi".
 *
 * @property int $id
 * @property string|null $nama_disposisi
 * @property int $created_by
 * @property int $updated_by
 * @property int $created_at
 * @property int $updated_at
 *
 * @property AgendaDisposisi[] $agendaDisposisis
 */
class AgendaDataDisposisi extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'agenda_data_disposisi';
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
            [['created_by', 'updated_by', 'created_at', 'updated_at','id_sub_unit'], 'integer'],
            [['nama_disposisi'], 'string', 'max' => 200],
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
            'nama_disposisi' => 'Nama Disposisi',
            'id_sub_unit' => 'Asal SKPD',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[AgendaDisposisis]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAgendaDisposisis()
    {
        return $this->hasMany(AgendaDisposisi::class, ['id_disposisi' => 'id']);
    }

    public function getKegiatan()
    {
        return $this->hasMany(AgendaKegiatan::class, ['id' => 'id_agenda'])->viaTable('agenda_disposisi',['id_disposisi' => 'id']);
    }

    public function getSubUnit()
    {
        return $this->hasOne(DataSubUnit::class, ['id' => 'id_sub_unit']);
    }
}
