<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\JadwalRapat;
use Yii;

/**
 * JadwalRapatSearch represents the model behind the search form of `app\models\JadwalRapat`.
 */
class JadwalRapatSearch extends JadwalRapat
{
    public $nama_tempat;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'id_kegiatan', 'id_tempat', 'jumlah_peserta', 'status', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['catatan', 'nama_rapat', 'nama_tempat', 'waktu_mulai', 'waktu_selesai'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params)
    {
        $role = Yii::$app->manajemen->getPenugasan();
        if ($role == "bidang_bappeda") {
            $user = User::findOne(['id' => Yii::$app->user->identity->id]);
            $pegawai = Pegawai::findOne(['id' => $user->id_pegawai]);
            $query = JadwalRapat::find()->where(['pegawai.id_bidang' => $pegawai->id_bidang]);
            $query->leftJoin('user', 'jadwal_rapat.created_by = user.id');
            $query->leftJoin('pegawai', 'user.id_pegawai = pegawai.id');
            $query->leftJoin('pegawai_bidang', 'pegawai.id_bidang = pegawai_bidang.id');
            $query->leftJoin('jadwal_rapat_tempat', 'jadwal_rapat.id_tempat = jadwal_rapat_tempat.id');
        } else if ($role == "subbag_umum") {
            $query = JadwalRapat::find();
            $query->leftJoin('jadwal_rapat_tempat', 'jadwal_rapat.id_tempat = jadwal_rapat_tempat.id');
        } else {
            $query = JadwalRapat::find();
            $query->leftJoin('jadwal_rapat_tempat', 'jadwal_rapat.id_tempat = jadwal_rapat_tempat.id');
        }

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'id_kegiatan' => $this->id_kegiatan,
            'waktu_mulai' => ($this->waktu_mulai ? strtotime($this->waktu_mulai) : ''),
            'waktu_selesai' => ($this->waktu_selesai ? strtotime($this->waktu_selesai) : ''),
            'id_tempat' => $this->id_tempat,
            'jumlah_peserta' => $this->jumlah_peserta,
            'status' => $this->status,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'catatan', $this->catatan])
            ->andFilterWhere(['like', 'nama_rapat', $this->nama_rapat])
            ->andFilterWhere(['like', 'jadwal_rapat_tempat.nama_tempat', $this->nama_tempat]);

        return $dataProvider;
    }

    public function searchsekretaris($params)
    {

            $user = User::findOne(['id' => Yii::$app->user->identity->id]);
            $pegawai = Pegawai::findOne(['id' => $user->id_pegawai]);
            $query = JadwalRapat::find()->where(['pegawai.id_bidang' => 1]);
            $query->leftJoin('user', 'jadwal_rapat.created_by = user.id');
            $query->leftJoin('pegawai', 'user.id_pegawai = pegawai.id');
            $query->leftJoin('pegawai_bidang', 'pegawai.id_bidang = pegawai_bidang.id');
            
            $query->leftJoin('jadwal_rapat_tempat', 'jadwal_rapat.id_tempat = jadwal_rapat_tempat.id');

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'id_kegiatan' => $this->id_kegiatan,
            'waktu_mulai' => ($this->waktu_mulai ? strtotime($this->waktu_mulai) : ''),
            'waktu_selesai' => ($this->waktu_selesai ? strtotime($this->waktu_selesai) : ''),
            'id_tempat' => $this->id_tempat,
            'jumlah_peserta' => $this->jumlah_peserta,
            'status' => $this->status,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'catatan', $this->catatan])
            ->andFilterWhere(['like', 'nama_rapat', $this->nama_rapat])
            ->andFilterWhere(['like', 'jadwal_rapat_tempat.nama_tempat', $this->nama_tempat]);

        return $dataProvider;
    }

    public function searchekonomi($params)
    {

            $user = User::findOne(['id' => Yii::$app->user->identity->id]);
            $pegawai = Pegawai::findOne(['id' => $user->id_pegawai]);
            $query = JadwalRapat::find()->where(['pegawai.id_bidang' => 5]);
            $query->leftJoin('user', 'jadwal_rapat.created_by = user.id');
            $query->leftJoin('pegawai', 'user.id_pegawai = pegawai.id');
            $query->leftJoin('pegawai_bidang', 'pegawai.id_bidang = pegawai_bidang.id');
            
            $query->leftJoin('jadwal_rapat_tempat', 'jadwal_rapat.id_tempat = jadwal_rapat_tempat.id');

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'id_kegiatan' => $this->id_kegiatan,
            'waktu_mulai' => ($this->waktu_mulai ? strtotime($this->waktu_mulai) : ''),
            'waktu_selesai' => ($this->waktu_selesai ? strtotime($this->waktu_selesai) : ''),
            'id_tempat' => $this->id_tempat,
            'jumlah_peserta' => $this->jumlah_peserta,
            'status' => $this->status,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'catatan', $this->catatan])
            ->andFilterWhere(['like', 'nama_rapat', $this->nama_rapat])
            ->andFilterWhere(['like', 'jadwal_rapat_tempat.nama_tempat', $this->nama_tempat]);

        return $dataProvider;
    }

    public function searchfisik($params)
    {

            $user = User::findOne(['id' => Yii::$app->user->identity->id]);
            $pegawai = Pegawai::findOne(['id' => $user->id_pegawai]);
            $query = JadwalRapat::find()->where(['pegawai.id_bidang' => 4]);
            $query->leftJoin('user', 'jadwal_rapat.created_by = user.id');
            $query->leftJoin('pegawai', 'user.id_pegawai = pegawai.id');
            $query->leftJoin('pegawai_bidang', 'pegawai.id_bidang = pegawai_bidang.id');
            
            $query->leftJoin('jadwal_rapat_tempat', 'jadwal_rapat.id_tempat = jadwal_rapat_tempat.id');

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'id_kegiatan' => $this->id_kegiatan,
            'waktu_mulai' => ($this->waktu_mulai ? strtotime($this->waktu_mulai) : ''),
            'waktu_selesai' => ($this->waktu_selesai ? strtotime($this->waktu_selesai) : ''),
            'id_tempat' => $this->id_tempat,
            'jumlah_peserta' => $this->jumlah_peserta,
            'status' => $this->status,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'catatan', $this->catatan])
            ->andFilterWhere(['like', 'nama_rapat', $this->nama_rapat])
            ->andFilterWhere(['like', 'jadwal_rapat_tempat.nama_tempat', $this->nama_tempat]);

        return $dataProvider;
    }

    public function searchsosbud($params)
    {
            $user = User::findOne(['id' => Yii::$app->user->identity->id]);
            $pegawai = Pegawai::findOne(['id' => $user->id_pegawai]);
            $query = JadwalRapat::find()->where(['pegawai.id_bidang' => 3]);
            $query->leftJoin('user', 'jadwal_rapat.created_by = user.id');
            $query->leftJoin('pegawai', 'user.id_pegawai = pegawai.id');
            $query->leftJoin('pegawai_bidang', 'pegawai.id_bidang = pegawai_bidang.id');
            
            $query->leftJoin('jadwal_rapat_tempat', 'jadwal_rapat.id_tempat = jadwal_rapat_tempat.id');

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'id_kegiatan' => $this->id_kegiatan,
            'waktu_mulai' => ($this->waktu_mulai ? strtotime($this->waktu_mulai) : ''),
            'waktu_selesai' => ($this->waktu_selesai ? strtotime($this->waktu_selesai) : ''),
            'id_tempat' => $this->id_tempat,
            'jumlah_peserta' => $this->jumlah_peserta,
            'status' => $this->status,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'catatan', $this->catatan])
            ->andFilterWhere(['like', 'nama_rapat', $this->nama_rapat])
            ->andFilterWhere(['like', 'jadwal_rapat_tempat.nama_tempat', $this->nama_tempat]);

        return $dataProvider;
    }

    public function searchdata($params)
    {

            $user = User::findOne(['id' => Yii::$app->user->identity->id]);
            $pegawai = Pegawai::findOne(['id' => $user->id_pegawai]);
            $query = JadwalRapat::find()->where(['pegawai.id_bidang' => 2]);
            $query->leftJoin('user', 'jadwal_rapat.created_by = user.id');
            $query->leftJoin('pegawai', 'user.id_pegawai = pegawai.id');
            $query->leftJoin('pegawai_bidang', 'pegawai.id_bidang = pegawai_bidang.id');
            
            $query->leftJoin('jadwal_rapat_tempat', 'jadwal_rapat.id_tempat = jadwal_rapat_tempat.id');

        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'id_kegiatan' => $this->id_kegiatan,
            'waktu_mulai' => ($this->waktu_mulai ? strtotime($this->waktu_mulai) : ''),
            'waktu_selesai' => ($this->waktu_selesai ? strtotime($this->waktu_selesai) : ''),
            'id_tempat' => $this->id_tempat,
            'jumlah_peserta' => $this->jumlah_peserta,
            'status' => $this->status,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'catatan', $this->catatan])
            ->andFilterWhere(['like', 'nama_rapat', $this->nama_rapat])
            ->andFilterWhere(['like', 'jadwal_rapat_tempat.nama_tempat', $this->nama_tempat]);

        return $dataProvider;
    }
}
