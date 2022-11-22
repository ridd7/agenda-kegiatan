<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\JadwalRapatTempat;

/**
 * JadwalRapatTempatSearch represents the model behind the search form of `app\models\JadwalRapatTempat`.
 */
class JadwalRapatTempatSearch extends JadwalRapatTempat
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'maks_peserta', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['nama_tempat'], 'safe'],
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
        $query = JadwalRapatTempat::find();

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
            'maks_peserta' => $this->maks_peserta,
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'nama_tempat', $this->nama_tempat]);

        return $dataProvider;
    }
}
