<?php

namespace app\models;

use Yii;
use yii\behaviors\BlameableBehavior;
use yii\behaviors\TimestampBehavior;

/**
 * This is the model class for table "agenda_disposisi".
 *
 * @property int $id
 * @property int|null $id_disposisi
 * @property int $id_agenda
 * @property int $created_by
 * @property int $updated_by
 * @property int $created_at
 * @property int $updated_at
 *
 * @property AgendaKegiatan $agenda
 * @property AgendaDataDisposisi $disposisi
 */
class AgendaDisposisi extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'agenda_disposisi';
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
            [['id_disposisi', 'id_agenda', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['id_agenda', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'required'],
            [['id_disposisi'], 'exist', 'skipOnError' => true, 'targetClass' => AgendaDataDisposisi::class, 'targetAttribute' => ['id_disposisi' => 'id']],
            [['id_agenda'], 'exist', 'skipOnError' => true, 'targetClass' => AgendaKegiatan::class, 'targetAttribute' => ['id_agenda' => 'id']],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'id_disposisi' => 'Id Disposisi',
            'id_agenda' => 'Id Agenda',
            'created_by' => 'Created By',
            'updated_by' => 'Updated By',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Gets query for [[Agenda]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getAgenda()
    {
        return $this->hasOne(AgendaKegiatan::class, ['id' => 'id_agenda']);
    }

    /**
     * Gets query for [[Disposisi]].
     *
     * @return \yii\db\ActiveQuery
     */
    public function getDisposisi()
    {
        return $this->hasOne(AgendaDataDisposisi::class, ['id' => 'id_disposisi']);
    }
}
