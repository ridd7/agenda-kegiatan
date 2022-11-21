<?php

use app\models\Pegawai;
use app\models\User;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\PegawaiBidang $model */

$this->title = $model->nama_bidang;
$this->params['breadcrumbs'][] = ['label' => 'Daftar Bidang', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="pegawai-bidang-view">


    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'nama_bidang',
            [
                'attribute' => 'created_by',
                'value' => function ($model) {
                    $user = User::findOne(['id' => $model->created_by]);
                    if ($user->id_pegawai) {
                        $pegawai = Pegawai::findOne(['id' => $user->id_pegawai]);
                        return $pegawai->nama_pegawai;
                    } else {
                        return $user->username;
                    }
                }
            ],
            [
                'attribute' => 'updated_by',
                'value' => function ($model) {
                    $user = User::findOne(['id' => $model->updated_by]);
                    if ($user->id_pegawai) {
                        $pegawai = Pegawai::findOne(['id' => $user->id_pegawai]);
                        return $pegawai->nama_pegawai;
                    } else {
                        return $user->username;
                    }
                }
            ],
            [
                'attribute' => 'created_at',
                'value' => function ($model) {
                    return date('Y-m-d H:i:s', $model->created_at);
                }
            ],
            [
                'attribute' => 'updated_at',
                'value' => function ($model) {
                    return date('Y-m-d H:i:s', $model->updated_at);
                }
            ],
        ],
    ]) ?>

</div>