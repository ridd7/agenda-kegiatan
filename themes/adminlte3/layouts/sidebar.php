<?php

use app\models\Pegawai;
use app\models\User;
use mdm\admin\components\MenuHelper;


$user = User::findOne(['id' => Yii::$app->user->identity->id]);
$pegawai = Pegawai::findOne(['id' => $user->id_pegawai]);
if (!$user->id_pegawai) {
    $username = $user->username;
} else {
    $username = $pegawai->nama_pegawai;
}
?>

<aside class="main-sidebar sidebar-dark-primary elevation-4" style="background-image: url('img/backgroundxx.png')">
    <!-- Brand Logo -->
    <div class="brand-link">
        <!-- <img src="/img/AdminLTELogo.png" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8"> -->
        <!-- <span class="brand-text font-weight-light">Admin</span> -->
    </div>

    <div class="sidebar">

        <div class="user-panel mt-3 pb-3 mb-3 " style="text-align:center ;">

            <div class="info">
                <a href="#" class="d-block"><b>
                        <h5><?= $username ?></h5>
                    </b></a>
            </div>
        </div>

        <!-- Sidebar Menu -->
        <nav class="mt-2">
            <?php
            echo \hail812\adminlte\widgets\Menu::widget([
                'options' => ['class' => 'site nav nav-pills nav-sidebar flex-column nav-child-indent nav-fixed nav-flatt', 'data-widget' => 'treeview', 'style' => ''],
                'items' => MenuHelper::getAssignedMenu(Yii::$app->user->identity->id, 7)
            ]);
            ?>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>