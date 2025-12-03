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
    public $disposisi; // Filter untuk disposisi

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [
                ['id', 'id_kegiatan', 'id_tempat', 'jumlah_peserta'], 
                'integer'
            ],
            [
                ['nama_rapat', 'nama_tempat', 'pengusul', 'waktu_mulai', 'waktu_selesai', 'disposisi'], 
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
     * Mendapatkan nama bidang dari user yang login
     * @return string|null
     */
    private function getBidangUser()
    {
        $user = User::findOne(Yii::$app->user->id);
        if ($user && $user->pegawaii && $user->pegawaii->bidang) {
            return $user->pegawaii->bidang->nama_bidang;
        }
        return null;
    }

    /**
     * Mapping nama bidang ke pola disposisi
     * Contoh: "Infrastruktur dan Kewilayahan" → cocok dengan "Kabid Infrastruktur dan Kewilayahan"
     * 
     * @param string $namaBidang
     * @return array - array of possible disposisi patterns
     */
    private function getDisposisiPatterns($namaBidang)
    {
        if (empty($namaBidang)) {
            return [];
        }

        $patterns = [];
        
        // Pattern 1: Nama bidang langsung
        $patterns[] = $namaBidang;
        
        // Pattern 2: Dengan prefix "Kabid"
        $patterns[] = 'Kabid ' . $namaBidang;
        
        // Pattern 3: Khusus untuk Sekretariat ↔ Sekretaris
        if (strtolower($namaBidang) == 'sekretariat') {
            $patterns[] = 'Sekretaris';
        }
        if (strtolower($namaBidang) == 'sekretaris') {
            $patterns[] = 'Sekretariat';
        }

        return $patterns;
    }

    /**
     * Membuat data provider dengan query yang sudah difilter
     */
    public function search($params)
    {
        $role = Yii::$app->manajemen->getPenugasan();
        $tableName = self::tableName(); // 'jadwal_rapat'
        $userId = Yii::$app->user->id;

        // Query dasar
        $query = self::find();

        // Join dengan user dan pegawai
        $query->joinWith(['createdBy' => function ($q) {
            $q->joinWith('pegawaii');
        }]);

        // Join dengan tempat rapat
        $query->leftJoin('jadwal_rapat_tempat tempat', $tableName . '.id_tempat = tempat.id');

        // Join dengan agenda_kegiatan dan disposisi
        $query->leftJoin('agenda_kegiatan ak', $tableName . '.id_kegiatan = ak.id');
        $query->leftJoin('agenda_disposisi ad', 'ak.id = ad.id_agenda');
        $query->leftJoin('agenda_data_disposisi add_t', 'ad.id_disposisi = add_t.id');

        // Join untuk mendapatkan bidang dari user pembuat (untuk data lama)
        $query->leftJoin('user u_creator', $tableName . '.created_by = u_creator.id');
        $query->leftJoin('pegawai p_creator', 'u_creator.id_pegawai = p_creator.id');
        $query->leftJoin('pegawai_bidang pb_creator', 'p_creator.id_bidang = pb_creator.id');

        // =====================================================
        // FILTER BERDASARKAN ROLE
        // =====================================================
        if ($role == "bidang_bappeda") {
            // Dapatkan nama bidang user yang login
            $namaBidang = $this->getBidangUser();
            
            if ($namaBidang) {
                // Dapatkan pola disposisi yang cocok dengan bidang user
                $patterns = $this->getDisposisiPatterns($namaBidang);
                
                // Build kondisi OR:
                // 1. Disposisi cocok dengan bidang user (data baru dari subbag_umum)
                // 2. Bidang pembuat sama dengan bidang user (data lama)
                // 3. Dibuat oleh user sendiri (fallback)
                
                $conditions = ['or'];
                
                // Kondisi 1: Disposisi cocok dengan pola bidang
                foreach ($patterns as $pattern) {
                    $conditions[] = ['like', 'add_t.nama_disposisi', $pattern];
                }
                
                // Kondisi 2: Bidang pembuat sama dengan bidang user (untuk data lama tanpa id_kegiatan)
                $conditions[] = ['and', 
                    [$tableName . '.id_kegiatan' => null],
                    ['like', 'pb_creator.nama_bidang', $namaBidang]
                ];
                
                // Kondisi 3: Dibuat oleh user sendiri
                $conditions[] = [$tableName . '.created_by' => $userId];
                
                $query->andWhere($conditions);
            } else {
                // Jika user tidak punya bidang, hanya tampilkan yang dibuat sendiri
                $query->andWhere([$tableName . '.created_by' => $userId]);
            }
        }
        // Jika bukan bidang_bappeda (misal subbag_umum), tampilkan semua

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
        ]);

        // Filter berdasarkan nama rapat
        $query->andFilterWhere(['like', $tableName . '.nama_rapat', $this->nama_rapat]);

        // Filter berdasarkan nama tempat
        $query->andFilterWhere(['like', 'tempat.nama_tempat', $this->nama_tempat]);

        // Filter berdasarkan nama pengusul (pegawai)
        if (!empty($this->pengusul)) {
            $query->andFilterWhere(['like', 'pegawai.nama_pegawai', $this->pengusul]);
        }

        // Filter berdasarkan disposisi (dropdown filter)
        if (!empty($this->disposisi)) {
            $query->andFilterWhere(['like', 'add_t.nama_disposisi', $this->disposisi]);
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

        // Distinct untuk menghindari duplikasi karena join disposisi
        $query->distinct();

        return $dataProvider;
    }
}