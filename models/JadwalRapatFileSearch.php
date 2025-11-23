<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;

class JadwalRapatSearch extends JadwalRapat
{
    public $nama_tempat;
    public $tanggal;
    public $status;
    public $created_by;

    public function rules()
    {
        return [
            [['nama_rapat', 'nama_tempat', 'created_by', 'status'], 'safe'],
            [['waktu_mulai', 'waktu_selesai'], 'safe'],
        ];
    }

    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    public function search($params, $onlyFinished = false)
    {
        // Alias untuk tabel utama
        $tableName = self::tableName();
        
        // Query dengan alias
        $query = JadwalRapat::find()
            ->alias('jr')
            ->joinWith(['tempat t']);

        // Jika dipanggil untuk menu Hasil Rapat
        if ($onlyFinished === true) {
            $query->andWhere(['jr.status' => 4]);
        }

        // DataProvider
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'attributes' => [
                    'nama_rapat' => [
                        'asc' => ['jr.nama_rapat' => SORT_ASC],
                        'desc' => ['jr.nama_rapat' => SORT_DESC],
                    ],
                    'waktu_mulai' => [
                        'asc' => ['jr.waktu_mulai' => SORT_ASC],
                        'desc' => ['jr.waktu_mulai' => SORT_DESC],
                    ],
                    'waktu_selesai' => [
                        'asc' => ['jr.waktu_selesai' => SORT_ASC],
                        'desc' => ['jr.waktu_selesai' => SORT_DESC],
                    ],
                    'nama_tempat' => [
                        'asc' => ['t.nama_tempat' => SORT_ASC],
                        'desc' => ['t.nama_tempat' => SORT_DESC],
                    ],
                    'status' => [
                        'asc' => ['jr.status' => SORT_ASC],
                        'desc' => ['jr.status' => SORT_DESC],
                    ],
                    'created_by' => [
                        'asc' => ['jr.created_by' => SORT_ASC],
                        'desc' => ['jr.created_by' => SORT_DESC],
                    ],
                ],
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // Filter dengan ALIAS TABLE
        $query->andFilterWhere([
            'jr.id' => $this->id,
            'jr.status' => $this->status,
        ]);

        // Filter Nama Rapat - PAKAI ALIAS
        $query->andFilterWhere(['like', 'jr.nama_rapat', $this->nama_rapat]);

        // Filter Created By - PAKAI ALIAS
        $query->andFilterWhere(['like', 'jr.created_by', $this->created_by]);

        // Filter Lokasi Rapat - PAKAI ALIAS
        $query->andFilterWhere(['like', 't.nama_tempat', $this->nama_tempat]);

        // Filter tanggal mulai
        if (!empty($this->waktu_mulai)) {
            $startTimestamp = strtotime($this->waktu_mulai . " 00:00:00");
            $query->andWhere(['>=', 'jr.waktu_mulai', $startTimestamp]);
        }

        // Filter tanggal selesai
        if (!empty($this->waktu_selesai)) {
            $endTimestamp = strtotime($this->waktu_selesai . " 23:59:59");
            $query->andWhere(['<=', 'jr.waktu_selesai', $endTimestamp]);
        }

        return $dataProvider;
    }
}