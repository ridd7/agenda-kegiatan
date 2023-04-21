<?php

use app\models\AgendaKegiatan;

$this->title = 'Beranda'; ?>

<?php
$sub_unit = Yii::$app->manajemen->getIDSKPD();
$agenda = AgendaKegiatan::find()->where(['id_sub_unit' => $sub_unit])->count();
?>
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-4 col-md-6 col-sm-6 col-12">
            <?= \hail812\adminlte\widgets\SmallBox::widget([
                'title' => $agenda,
                'text' => 'Jumlah Rapat',
                'icon' => 'fas fa-file',
            ]) ?>
        </div>

    </div>
</div>