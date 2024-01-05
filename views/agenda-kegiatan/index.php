<?php

use kartik\date\DatePicker;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap4\Modal;
use kartik\grid\GridView;
use kartik\select2\Select2;
use yii2ajaxcrud\ajaxcrud\CrudAsset;
use yii\bootstrap4\ActiveForm;


/* @var $this yii\web\View */
/* @var $searchModel app\models\AgendaKegiatanSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Agenda Kegiatan';
$this->params['breadcrumbs'][] = $this->title;

CrudAsset::register($this);

?>
<div class="agenda-kegiatan-index">
    <div class="card shadow mb-4">
        <div class="card-header" style="background-color:#557153">
            <h6 class="m-0 font-weight-bold" style="color: white;"><b>Cetak Agenda Kegiatan</b></h6>
        </div>
        <div class="card-body">
            <?php $form = ActiveForm::begin([
                'action' => ['cetak-agenda'],
                'options' => ['target' => '_blank'],
            ]); ?>
            <?= $form->field($model_search, 'tanggal')->widget(DatePicker::classname(), [
                'options' => ['placeholder' => 'Masukkan Tanggal Kegiatan'],
                'pluginOptions' => [
                    'autoclose' => true,
                    'format' => 'dd-mm-yyyy'
                ]
            ])->label('Tanggal Kegiatan') ?>
            <div class=" form-group" id="button_submit" style="justify-content: center;display:flex;">
                <?= Html::submitButton(' <i class="fas fa-download"></i> Cetak Data', ['class' => 'btn btn-success', 'style' => 'width:20%;']) ?>
            </div>
            <?php ActiveForm::end(); ?>

        </div>
    </div>
    <div class="card shadow mb-4">
        <div class="card-header py-3" style="background-color:#557153">
            <h6 class="m-0 font-weight-bold" style="color: white;"><b><?= Html::encode($this->title) ?></b></h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-sm-12 col-md-9 d-flex flex-row">
                    <p>
                        <?php if ($role == 'subbag_umum' || $role == 'agenda_rapat') { ?>
                            <?= Html::a('<i class="fa fa-pencil-alt"></i> Tambah Agenda Kegiatan', Url::toRoute(['agenda-kegiatan/create']), [
                                'class' => 'btn btn-primary',
                                'title' => "Tambah Agenda Kegiatan",
                                'role' => 'modal-remote',
                                'data-toggle' => 'tooltip'
                            ]) ?>
                        <?php } else if ($role == 'bidang_bappeda') { ?>

                        <?php } ?>

                        <?php if ($role == 'subbag_umum') { ?>
                            <?= Html::a('<i class="fas fa-download"></i> Cetak Data', Url::toRoute(['agenda-kegiatan/cetak-agenda']), [
                                'class' => 'btn btn-success',
                                'title' => "Tambah Agenda Kegiatan",
                            ]) ?>
                        <?php } else if ($role == 'bidang_bappeda') { ?>

                        <?php } ?>
                    </p>
                </div>

            </div>

            <div id="ajaxCrudDatatable">
                <?= GridView::widget([
                    'id' => 'crud-datatable',
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'pjax' => true,
                    'columns' => require(__DIR__ . '/_columns.php'),
                    'striped' => true,
                    'condensed' => true,
                    'responsive' => true,
                ]) ?>
            </div>
        </div>
    </div>
</div>
</div>
<?php Modal::begin([
    "id" => "ajaxCrudModal",
    'size' => "modal-lg",
    "footer" => "", // always need it for jquery plugin
    "clientOptions" => [
        "tabindex" => false,
        "backdrop" => "static",
        "keyboard" => false,
    ],
    "options" => [
        "tabindex" => false
    ]
]) ?>
<?php Modal::end(); ?>