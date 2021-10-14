<?php

use yii\bootstrap4\Html;
use yii\bootstrap4\ActiveForm;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link href='https://cdn.jsdelivr.net/npm/boxicons@2.0.5/css/boxicons.min.css' rel='stylesheet'>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
    <title>Login</title>
</head>

<body>
    <div class="h-100 w-100 position-absolute overflow-hidden d-flex ornamen align-items-center">
        <div class="img-big left"></div>
        <div class="img-big right "></div>
    </div>

    <div class="container pt-xl-5">
        <div class="content content-boxed overflow-hidden">
            <div class="row justify-content-center js-appear-enabled">
                <div class="col col-md-9 col-lg-6">
                    <div class="align-items-center text-center px-0 px-md-2">
                        <div class="w3-animate-zoom">
                            <img class="animasi" src="img/logo_pemko.png" style="margin-left: auto; margin-right:auto; "
                                width="200px">
                        </div>
                        <!-- <p class="title mt-3 text-white font-weight-bold"><span>Data
                                Barang</span></p> -->
                    </div>

                    <div class="w3-animate-zoom">
                        <?php $form = ActiveForm::begin(['id' => 'login-form']) ?>
                        <div class="form-control mt-xl-2 ">
                            <?= $form->field($model, 'username')->label(false)->textInput(['autofocus' => true, 'class' => "login__input", 'placeholder' => 'Username']) ?>
                        </div>
                        <br>
                        <div class="form-control mt-xl-2">
                            <?= $form->field($model, 'password')->label(false)->passwordInput(['class' => "login__input", 'placeholder' => 'Password']) ?>
                        </div>
                        <br>
                        <?= $form->field($model, 'rememberMe', ['labelOptions' => ['style' => 'color:white']])->checkbox([
                            'template' => "<div class=\"offset-lg-0 col-lg-5 custom-control custom-checkbox\">{input} {label}</div>\n
                        <div class=\"col-lg-8\">{error}</div>",
                        ]) ?>

                        <div class="form-group mt-3 text-center">
                            <?= Html::submitButton('LOGIN', ['class' => 'btn btn-block js-click-ripple-enabled', 'style' => 'background-color: #b9934e; color:white']) ?>
                            <?php ActiveForm::end(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
</body>

</html>