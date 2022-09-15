<?php

namespace app\models;

use Yii;

/**
 * This is the model class for table "todo_list".
 *
 * @property int $id
 * @property string $todo
 * @property string $tgl_input
 * @property string $tempat
 * @property string|null $tgl_deadline
 * @property string|null $jam
 * @property string $asal_surat
 * @property string $disposisi
 * @property string $catatan
 */
class TodoList extends \yii\db\ActiveRecord
{
    public $hours;
    public $minutes;

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'todo_list';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['todo', 'tempat'], 'required'],
            [['todo', 'no_surat', 'asal_surat', 'no_surat_bappeda', 'disposisi', 'catatan', 'nama_file'], 'string'],
            [['tgl_input', 'tgl_deadline', 'asal_surat', 'disposisi', 'disposisi2', 'disposisi3', 'disposisi4', 'disposisi5', 'catatan', 'hours', 'minutes', 'nama_hari'], 'safe'],
            [['tempat', 'jam'], 'string', 'max' => 255],
            [['mime_type'], 'string', 'max' => 20],
            [['nama_file'], 'file', 'skipOnEmpty' => true, 'extensions' => 'pdf', 'mimeTypes' => 'application/pdf'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'todo' => 'Nama Rapat',
            'tgl_input' => 'Tgl Input',
            'tempat' => 'Tempat',
            'tgl_deadline' => 'Waktu Acara Mulai',
            'jam' => 'Jam',
            'hours' => 'Jam',
            'minutes' => 'Menit',
            'no_surat' => 'Nomor Surat Asal',
            'no_surat_bappeda' => 'Nomor Surat Bappeda',
            'asal_surat' => 'Asal Surat',
            'disposisi' =>  'Disposisi',
            'disposisi2' => 'Disposisi',
            'disposisi3' => 'Disposisi',
            'disposisi4' => 'Disposisi',
            'disposisi5' => 'Disposisi',
            'catatan' => 'Catatan',
            'nama_file' => 'Nama File',
            'mime_type' => 'Mime Type',
        ];
    }
}
