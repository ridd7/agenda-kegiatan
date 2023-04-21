<?php

namespace app\helpers;

use app\models\DataSubUnit;
use app\models\Pegawai;
use app\models\User;
use Yii;
use yii\base\Component;

class Manajemen extends Component
{
    public function getNamaKabupatenKota()
    {
        return "Kota Medan";
    }

    public function getTinyMceApi()
    {
        return "9mo3erj8jc8sv5xxe2id37ocz5sy6q9k3lvz4p1pcqon3h2z";
    }

    public function getPenugasan($id = 0)
    {
        if ($id == 0) $id = Yii::$app->user->getId();
        $value = Yii::$app->authManager->getRolesByUser($id);

        return isset(end($value)->name) ? end($value)->name : 'Guest';
    }

    public function getIDSKPD($id = 0)
    {
        if ($id == 0) $id = Yii::$app->user->getId();
        $user = User::findOne(['id' => $id]);
        $pegawai = Pegawai::findOne(['id' => $user->id_pegawai]);
        return $pegawai->id_sub_unit;
    }

    public function getNamaSKPD($id = 0)
    {
        if ($id == 0) $id = Yii::$app->user->getId();
        $user = User::findOne(['id' => $id]);
        $pegawai = Pegawai::findOne(['id' => $user->id_pegawai]);
        $sub_unit = DataSubUnit::findOne(['id' => $pegawai->id_sub_unit]);
        return $sub_unit->sub_unit;
    }
}
