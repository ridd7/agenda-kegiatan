<?php

use yii\helpers\Html;
use yii\bootstrap4\ActiveForm;

/* @var $this yii\web\View */
/* @var $form yii\bootstrap\ActiveForm */
/* @var $model \mdm\admin\models\form\ChangePassword */

$this->title = 'Ubah Password';
$this->params['breadcrumbs'][] = $this->title;

?>
<div class="row">

    <div class="col-md-12">
        <?php $form = ActiveForm::begin(['id' => 'user-update']); ?>
        <?= $form->field($user, 'password_hash')->passwordInput(['value' => ''])->label('Password Baru') ?>
        <?= $form->field($user, 'retypePassword')->passwordInput()->label('Ketik Ulang Password Baru') ?>

        <div class="form-group">
            <?= Html::submitButton('Save', ['class' => 'btn btn-primary']) ?>
        </div>

        <?php ActiveForm::end(); ?>
    </div>
</div>