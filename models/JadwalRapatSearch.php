<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\JadwalRapat;
use Yii;
date_default_timezone_set("Asia/Jakarta");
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
            [[ 'nama_rapat', 'nama_tempat', 'waktu_mulai', 'waktu_selesai'], 'safe'],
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
            $query = JadwalRapat::find()->where(['jadwal_rapat.created_by' => Yii::$app->user->identity->id]);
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

        if(isset($this->waktu_mulai) && $this->waktu_mulai>1000){

            //     $this->tgl_kegiatan = strtotime($this->tgl_kegiatan);
                $day = strtotime($this->waktu_mulai)+(3600*7);
                $day = date('Y-m-d', $day);
                // echo $day; die;
                $day_mulai = strtotime($day);
                $day_mulai_final = $day_mulai+(3600*24)-1;
            }

        if(isset($this->waktu_selesai) && $this->waktu_selesai>1000){
        //     $this->tgl_kegiatan = strtotime($this->tgl_kegiatan);
                $days = strtotime($this->waktu_selesai)+(3600*7);
                $days = date('Y-m-d', $days);
                // echo $day; die;
                $day_selesai = strtotime($days);
                $day_selesai_final = $day_selesai+(3600*24)-1;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'id' => $this->id,
            'id_kegiatan' => $this->id_kegiatan,
            'id_tempat' => $this->id_tempat,
            'jumlah_peserta' => $this->jumlah_peserta,
            'status' => $this->status,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        if(isset($this->waktu_mulai)&& $this->waktu_mulai>1000){
            $query->andFilterWhere(['between','waktu_mulai', $day_mulai , $day_mulai_final]);
            // echo $query->createCommand()->getRawSql();
            // die;
        }

        if(isset($this->waktu_selesai)&& $this->waktu_selesai>1000){
            $query->andFilterWhere(['between','waktu_selesai', $day_selesai , $day_selesai_final]);
            // echo $query->createCommand()->getRawSql();
            // die;
        }

        $query->andFilterWhere(['like', 'nama_rapat', $this->nama_rapat])
            ->andFilterWhere(['like', 'jadwal_rapat_tempat.nama_tempat', $this->nama_tempat]);

        return $dataProvider;
    }
}
