<?php

namespace app\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use app\models\AgendaKegiatan;

date_default_timezone_set("Asia/Jakarta");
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
            [['id', 'tgl_kegiatan', 'created_by', 'updated_by', 'id_sub_unit', 'created_at', 'updated_at', 'id_jadwal'], 'integer'],
            [['nama_rapat', 'tempat', 'no_surat', 'asal_surat', 'no_surat_bappeda', 'catatan', 'disposisi'], 'safe'],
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
        // if(isset($this->tgl_kegiatan)){
        //     $this->tgl_kegiatan = strtotime($this->tgl_kegiatan);
        // }
        // var_dump(strtotime($this->tgl_kegiatan));
        // if (!$this->validate()) {
        //     // uncomment the following line if you do not want to return any records when validation fails
        //     // $query->where('0=1');
        //     return $dataProvider;
        // }

        if (isset($this->tgl_kegiatan) && $this->tgl_kegiatan > 1000) {
            //     $this->tgl_kegiatan = strtotime($this->tgl_kegiatan);
            $day = strtotime($this->tgl_kegiatan) + (3600 * 7);

            $day = date('Y-m-d', $day);
            // echo $day; die;
            $day = strtotime($day);
            $day_end = $day + (3600 * 24) - 1;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'id_sub_unit' => $this->id_sub_unit,
            'id_jadwal' => $this->id_jadwal,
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
            ->andFilterWhere(['like', 'agenda_data_disposisi.nama_disposisi', $this->disposisi]);

        if (isset($this->tgl_kegiatan) && $this->tgl_kegiatan > 1000) {
            $query->andFilterWhere(['between', 'tgl_kegiatan', $day, $day_end]);
            // echo $query->createCommand()->getRawSql();
            // die;
        }

        return $dataProvider;
    }
}
