<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\AgendaKegiatan;

/**
 * AgendaKegiatanSearch represents the model behind the search form about `app\models\AgendaKegiatan`.
 */
class AgendaKegiatanSearch extends AgendaKegiatan
{
    public $disposisi;
    /**
     * @inheritdoc
     */
    public function rules()
    {
        return [
            [['id', 'tgl_kegiatan', 'created_by', 'updated_by', 'created_at', 'updated_at'], 'integer'],
            [['nama_rapat', 'tempat', 'no_surat', 'asal_surat', 'no_surat_bappeda', 'catatan','disposisi'], 'safe'],
        ];
    }

    /**
     * @inheritdoc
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
        $query = AgendaKegiatan::find();
        $query->leftJoin('agenda_disposisi', 'agenda_kegiatan.id = agenda_disposisi.id_agenda');
        $query->leftJoin('agenda_data_disposisi', 'agenda_data_disposisi.id = agenda_disposisi.id_disposisi');
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'tgl_kegiatan' => ($this->tgl_kegiatan ? strtotime($this->tgl_kegiatan) : ''),
            'created_by' => $this->created_by,
            'updated_by' => $this->updated_by,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'nama_rapat', $this->nama_rapat])
            ->andFilterWhere(['like', 'tempat', $this->tempat])
            ->andFilterWhere(['like', 'no_surat', $this->no_surat])
            ->andFilterWhere(['like', 'asal_surat', $this->asal_surat])
            ->andFilterWhere(['like', 'no_surat_bappeda', $this->no_surat_bappeda])
            ->andFilterWhere(['like', 'catatan', $this->catatan])
            ->andFilterWhere(['like', '.agenda_data_disposisi.nama_disposisi', $this->disposisi]);

        return $dataProvider;
    }
}
