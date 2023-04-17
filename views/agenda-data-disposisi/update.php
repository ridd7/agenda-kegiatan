<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\AgendaDataDisposisi $model */

$this->title = 'Update Agenda Data Disposisi: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Agenda Data Disposisis', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="agenda-data-disposisi-update">


    <?= $this->render('_form', [
        'model' => $model,
        'role' => $role

    ]) ?>

</div>