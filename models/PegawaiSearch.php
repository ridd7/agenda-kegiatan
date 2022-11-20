<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\Pegawai;

/**
 * PegawaiSearch represents the model behind the search form of `app\models\Pegawai`.
 */
class PegawaiSearch extends Pegawai
{
    public $nama_bidang;
    public $nama_jabatan;
    public $nama_golongan;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'id_bidang', 'id_jabatan', 'id_golongan', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['nip', 'nama_pegawai', 'nama_bidang','nama_jabatan','nama_golongan'], 'safe'],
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
        $query = Pegawai::find();
        $query->leftJoin('pegawai_bidang', 'pegawai.id_bidang = pegawai_bidang.id');
        $query->leftJoin('pegawai_jabatan', 'pegawai.id_jabatan = pegawai_jabatan.id');
        $query->leftJoin('pegawai_golongan', 'pegawai.id_golongan = pegawai_golongan.id');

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
            'id_bidang' => $this->id_bidang,
            'id_jabatan' => $this->id_jabatan,
            'id_golongan' => $this->id_golongan,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'nip', $this->nip])
            ->andFilterWhere(['like', 'nama_pegawai', $this->nama_pegawai])
            ->andFilterWhere(['like', 'pegawai_bidang.nama_bidang',$this->nama_bidang])
            ->andFilterWhere(['like', 'pegawai_jabatan.nama_jabatan',$this->nama_jabatan])
            ->andFilterWhere(['like', 'pegawai_golongan.nama_golongan',$this->nama_golongan]);

        return $dataProvider;
    }
}
