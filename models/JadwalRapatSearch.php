<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use Yii;

date_default_timezone_set("Asia/Jakarta");

class JadwalRapatSearch extends JadwalRapat
{
    public $nama_tempat;
    public $pengusul;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['id', 'id_kegiatan', 'id_tempat', 'jumlah_peserta', 'status'], 
                'integer'
            ],
            [
                ['nama_rapat', 'nama_tempat', 'pengusul', 'waktu_mulai', 'waktu_selesai'], 
                'safe'
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     * Membuat data provider dengan query yang sudah difilter
     */
    public function search($params)
    {
        $role = Yii::$app->manajemen->getPenugasan();
        $tableName = self::tableName(); // 'jadwal_rapat'

        // Query dasar: kalau role bidang_bappeda hanya lihat datanya sendiri
        if ($role == "bidang_bappeda") {
            $query = self::find()->where([$tableName . '.created_by' => Yii::$app->user->id]);
        } else {
            $query = self::find();
        }

        // Join dengan user dan pegawai (untuk pencarian pengusul)
        $query->joinWith(['createdBy' => function ($q) {
            $q->joinWith('pegawaii');
        }]);

        // Join dengan tempat rapat
        $query->leftJoin('jadwal_rapat_tempat tempat', $tableName . '.id_tempat = tempat.id');

        // DataProvider setup
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => ['pageSize' => 20],
            'sort' => [
                'defaultOrder' => [
                    'waktu_mulai' => SORT_DESC,
                ],
            ],
        ]);

        // Sorting custom
        $dataProvider->sort->attributes['pengusul'] = [
            'asc' => ['pegawai.nama_pegawai' => SORT_ASC],
            'desc' => ['pegawai.nama_pegawai' => SORT_DESC],
        ];

        $dataProvider->sort->attributes['nama_tempat'] = [
            'asc' => ['tempat.nama_tempat' => SORT_ASC],
            'desc' => ['tempat.nama_tempat' => SORT_DESC],
        ];

        // Load parameter filter dari GET/POST
        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // Filter dasar
        $query->andFilterWhere([
            $tableName . '.id' => $this->id,
            $tableName . '.id_kegiatan' => $this->id_kegiatan,
            $tableName . '.id_tempat' => $this->id_tempat,
            $tableName . '.jumlah_peserta' => $this->jumlah_peserta,
            $tableName . '.status' => $this->status,
        ]);

        // Filter berdasarkan nama rapat
        $query->andFilterWhere(['like', $tableName . '.nama_rapat', $this->nama_rapat]);

        // Filter berdasarkan nama tempat
        $query->andFilterWhere(['like', 'tempat.nama_tempat', $this->nama_tempat]);

        // Filter berdasarkan nama pengusul (pegawai)
        if (!empty($this->pengusul)) {
            $query->andFilterWhere(['like', 'pegawai.nama_pegawai', $this->pengusul]);
        }

        // Filter waktu mulai (tanggal harian)
        if (!empty($this->waktu_mulai)) {
            $hariMulai = strtotime($this->waktu_mulai);
            $start = strtotime(date('Y-m-d 00:00:00', $hariMulai));
            $end = strtotime(date('Y-m-d 23:59:59', $hariMulai));
            $query->andFilterWhere(['between', $tableName . '.waktu_mulai', $start, $end]);
        }

        // Filter waktu selesai (tanggal harian)
        if (!empty($this->waktu_selesai)) {
            $hariSelesai = strtotime($this->waktu_selesai);
            $start = strtotime(date('Y-m-d 00:00:00', $hariSelesai));
            $end = strtotime(date('Y-m-d 23:59:59', $hariSelesai));
            $query->andFilterWhere(['between', $tableName . '.waktu_selesai', $start, $end]);
        }

        return $dataProvider;
    }
}
