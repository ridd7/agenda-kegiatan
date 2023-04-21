<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\AgendaKegiatan */

?>
<div class="agenda-kegiatan-create">
    <?= $this->render('_form', [
        'model' => $model,
        'model2' => $model2,
        'file_agenda' => $file_agenda,
        'sub_unit' => $sub_unit,

    ]) ?>
</div>