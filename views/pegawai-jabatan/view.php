<?php

use app\models\Pegawai;
use app\models\User;
use yii\helpers\Html;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\PegawaiJabatan $model */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Pegawai Jabatans', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="pegawai-jabatan-view">


    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'nama_jabatan',
            [
                'attribute' => 'created_by',
                'label' => 'Dibuat Oleh',
                'value' => function ($model) {
                    $user = User::findOne(['id' => $model->created_by]);
                    if ($user) {
                        if ($user->id_pegawai) {
                            $pegawai = Pegawai::findOne(['id' => $user->id_pegawai]);
                            return $pegawai->nama_pegawai;
                        } else {
                            return $user->username;
                        }
                    } else {
                        return '';
                    }
                }
            ],
            [
                'attribute' => 'updated_by',
                'label' => 'Diperbarui Oleh',
                'value' => function ($model) {
                    $user = User::findOne(['id' => $model->updated_by]);
                    if ($user) {
                        if ($user->id_pegawai) {
                            $pegawai = Pegawai::findOne(['id' => $user->id_pegawai]);
                            return $pegawai->nama_pegawai;
                        } else {
                            return $user->username;
                        }
                    } else {
                        return '';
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