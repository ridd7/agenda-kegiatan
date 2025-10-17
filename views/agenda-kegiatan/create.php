<?php

use yii\helpers\Html;


/* @var $this yii\web\View */
/* @var $model app\models\AgendaKegiatan */

use yii\bootstrap4\Alert;

if (Yii::$app->session->hasFlash('error')) {
    echo Alert::widget([
        'options' => ['class' => 'alert-danger'],
        'body' => Yii::$app->session->getFlash('error'),
    ]);
}

if (Yii::$app->session->hasFlash('success')) {
    echo Alert::widget([
        'options' => ['class' => 'alert-success'],
        'body' => Yii::$app->session->getFlash('success'),
    ]);
}


?>
<div class="agenda-kegiatan-create">
    <?= $this->render('_form', [
        'model' => $model,
        'model2' => $model2,
        'file_agenda' => $file_agenda,
        'sub_unit' => $sub_unit,

    ]) ?>
</div>