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
<style>
/* Atur area nama pengguna di sidebar */
.sidebar .user-panel {
    text-align: center;
    padding: 10px 10px 0 10px;
    word-wrap: break-word;
    overflow-wrap: break-word;
    white-space: normal;
    width: 100%;
}

/* H5 biar tidak terlalu besar tapi tetap tebal */
.sidebar .user-panel h5 {
    font-size: 16px;
    line-height: 1.3;
    color: #fff;
    font-weight: 600;
    margin: 0;
    word-break: break-word;
}

/* Agar link tidak keluar batas */
.sidebar .user-panel .info a {
    display: inline-block;
    width: 100%;
    max-width: 180px; /* batas maksimum lebar nama */
    white-space: normal;
    overflow-wrap: break-word;
    word-wrap: break-word;
    color: #fff;
    text-decoration: none;
}
</style>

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
                'items' => MenuHelper::getAssignedMenu(Yii::$app->user->identity->id, 1)
            ]);
            ?>
        </nav>
        <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
</aside>