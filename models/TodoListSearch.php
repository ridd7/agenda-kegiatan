<?php

namespace app\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\TodoList;
use yii\data\Pagination;

/**
 * TodoListSearch represents the model behind the search form of `app\models\TodoList`.
 */
class TodoListSearch extends TodoList
{
    public $cari;
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id'], 'integer'],
            [['todo', 'tgl_input', 'tempat', 'tgl_deadline', 'jam', 'asal_surat', 'cari'], 'safe'],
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
        $query = TodoList::find();

        // add conditions that should always apply here
        $pages = new Pagination([
            'totalCount' => $query->count(),
            'pageSize' => 10,
        ]);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => $pages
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
            'tgl_input' => $this->tgl_input,
        ]);

        $query->andFilterWhere(['like', 'todo', $this->todo])
            ->andFilterWhere(['like', 'tempat', $this->tempat])
            ->andFilterWhere(['like', 'asal_surat', $this->asal_surat])
            ->andFilterWhere(['like', 'no_surat', $this->no_surat])
            ->andFilterWhere(['like', 'no_surat_bappeda', $this->no_surat])
            ->andFilterWhere(['like', 'jam', $this->jam])
            ->andFilterWhere(['like', 'tgl_deadline', $this->tgl_deadline])
            ->andFilterWhere(['like', 'disposisi', $this->disposisi])
            ->andFilterWhere(['like', 'disposisi2', $this->disposisi2])
            ->andFilterWhere(['like', 'disposisi3', $this->disposisi3])
            ->andFilterWhere(['like', 'disposisi4', $this->disposisi4])
            ->andFilterWhere(['like', 'disposisi5', $this->disposisi5])
            ->andFilterWhere(['like', 'catatan', $this->catatan]);

        $query->andWhere(
            'todo LIKE "%' . $this->cari . '%" ' . 'OR asal_surat LIKE "%' . $this->cari . '%" ' . 'OR tempat LIKE "%' . $this->cari . '%" ' . 'OR jam LIKE "%' . $this->cari . '%" ' . 'OR tgl_deadline LIKE "%' . $this->cari . '%" ' . 'OR no_surat LIKE "%' . $this->cari . '%" ' . 'OR no_surat_bappeda LIKE "%' . $this->cari . '%" ' . 'OR disposisi LIKE "%' . $this->cari . '%" ' . 'OR disposisi2 LIKE "%' . $this->cari . '%" ' . 'OR disposisi3 LIKE "%' . $this->cari . '%" ' . 'OR disposisi4 LIKE "%' . $this->cari . '%" ' . 'OR disposisi5 LIKE "%' . $this->cari . '%" '
        );

        $query->orderBy(['id' => SORT_DESC]);
        return $dataProvider;
    }
}
