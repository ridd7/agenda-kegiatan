<?php $this->title = 'Beranda'; ?>

<div class="container-fluid">
    <div class="row">
        <?php if ($role == "admin_sistem") { ?>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <?= \hail812\adminlte\widgets\SmallBox::widget([
                    'title' => $model_user,
                    'text' => 'Jumlah Pengguna',
                    'icon' => 'fas fa-user',
                ]) ?>

            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <?= \hail812\adminlte\widgets\SmallBox::widget([
                    'title' => $rapat,
                    'text' => 'Jumlah Kegiatan Rapat',
                    'icon' => 'fas fa-file',
                    'theme' => 'success'
                ]) ?>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <?= \hail812\adminlte\widgets\SmallBox::widget([
                    'title' => $agenda,
                    'text' => 'Jumlah Kegiatan Rapat',
                    'icon' => 'fas fa-file',
                    'theme' => 'danger'
                ]) ?>
            </div>
        <?php } else { ?>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <?= \hail812\adminlte\widgets\SmallBox::widget([
                    'title' => $agenda,
                    'text' => 'Jumlah Rapat',
                    'icon' => 'fas fa-file',
                ]) ?>
            </div>
            <div class="col-lg-4 col-md-6 col-sm-6 col-12">
                <?= \hail812\adminlte\widgets\SmallBox::widget([
                    'title' => $agenda,
                    'text' => 'Jumlah Rapat',
                    'icon' => 'fas fa-file',
                    'theme' => 'danger'
                ]) ?>
            </div>
        <?php } ?>
    </div>
    <div class="row">

    </div>
</div>
</div>