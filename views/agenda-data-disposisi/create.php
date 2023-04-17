<?php

use yii\helpers\Html;

/** @var yii\web\View $this */
/** @var app\models\AgendaDataDisposisi $model */

$this->title = 'Create Agenda Data Disposisi';
$this->params['breadcrumbs'][] = ['label' => 'Agenda Data Disposisis', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="agenda-data-disposisi-create">

    <?= $this->render('_form', [
        'model' => $model,
        'role' => $role

    ]) ?>

</div>