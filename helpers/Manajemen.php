<?php

namespace app\helpers;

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
}
