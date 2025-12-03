<?php

use kartik\date\DatePicker;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\bootstrap4\Modal;
use kartik\grid\GridView;
use yii2ajaxcrud\ajaxcrud\CrudAsset;
use yii\bootstrap4\ActiveForm;
use yii\web\View;
use yii\widgets\Pjax;

CrudAsset::register($this);

$this->title = 'Agenda Kegiatan';
$this->params['breadcrumbs'][] = $this->title;

// Register CSS - Enhanced theme matching jadwal rapat
$this->registerCss("
    /* Main Card & Header */
    .page-header {
        background: linear-gradient(135deg, #557153 0%, #285430 100%);
        padding: 25px;
        border-radius: 10px 10px 0 0;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .page-header h6 {
        color: white;
        font-size: 20px;
        font-weight: 600;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .main-card {
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        overflow: hidden;
    }

    .grid-container {
        background: white;
        padding: 20px;
    }

    /* Info Card */
    .info-card {
        background: #f8f9fa;
        border-left: 4px solid #557153;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 6px;
        display: flex;
        align-items: center;
    }

    .info-card .icon {
        font-size: 24px;
        color: #557153;
        margin-right: 10px;
    }

    /* Cetak Card */
    .cetak-card {
        border: none;
        border-radius: 10px;
        box-shadow: 0 2px 6px rgba(0,0,0,0.08);
        margin-bottom: 20px;
        overflow: hidden;
    }

    .cetak-card-header {
        background: linear-gradient(135deg, #557153 0%, #285430 100%);
        color: white;
        padding: 15px 20px;
    }

    .cetak-card-header h6 {
        margin: 0;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .cetak-card-body {
        padding: 20px;
        background: #f8f9fa;
    }

    /* Grid Table */
    .kv-grid-table thead th {
        background: linear-gradient(135deg, #285430 0%, #557153 100%) !important;
        color: white !important;
        font-weight: 600;
        padding: 15px 10px !important;
        border: none !important;
    }

    .kv-grid-table tbody tr:hover {
        background-color: #f1f8f4 !important;
        transition: background-color 0.3s;
    }

    .kv-grid-table tbody tr {
        transition: all 0.3s ease;
    }

    /* Buttons */
    .btn-action {
        padding: 8px 16px;
        border-radius: 20px;
        transition: all 0.3s;
        font-size: 16px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }

    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }

    .btn-primary.btn-action {
        background: linear-gradient(135deg, #557153 0%, #285430 100%);
        border: none;
    }

    .btn-success.btn-action {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        border: none;
    }

    /* Form Enhancements */
    .form-control:focus {
        border-color: #557153;
        box-shadow: 0 0 0 0.2rem rgba(85, 113, 83, 0.25);
    }

    .datepicker-dropdown {
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }

    /* Table Responsive */
    .table-responsive {
        border-radius: 8px;
        overflow-x: auto;
    }

    /* Modal */
    .modal-header {
        background: linear-gradient(135deg, #557153 0%, #285430 100%);
        color: white;
        border-radius: 0;
    }

    .modal-header h3,
    .modal-header h4,
    .modal-header h5 {
        margin: 0;
        font-weight: 600;
        color: white;
    }

    .modal-header .close {
        color: white;
        opacity: 0.8;
        text-shadow: none;
    }

    .modal-header .close:hover {
        opacity: 1;
    }

    /* Action Button Container */
    .action-buttons-container {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        padding: 15px;
        background: linear-gradient(135deg, rgba(85, 113, 83, 0.05) 0%, rgba(40, 84, 48, 0.05) 100%);
        border-radius: 8px;
    }

    /* Loading State */
    .grid-view-loading {
        background: rgba(255,255,255,0.9);
    }

    /* Pagination */
    .pagination {
        margin-top: 20px;
    }

    .pagination .page-link {
        color: #557153;
        border-color: #dee2e6;
    }

    .pagination .page-item.active .page-link {
        background: linear-gradient(135deg, #557153 0%, #285430 100%);
        border-color: #557153;
    }

    .pagination .page-link:hover {
        color: #285430;
        background-color: #f1f8f4;
    }

    /* Tooltip Enhancement */
    .tooltip-inner {
        background: #285430;
        border-radius: 6px;
        padding: 8px 12px;
    }

    .tooltip.bs-tooltip-top .arrow::before {
        border-top-color: #285430;
    }

    .tooltip.bs-tooltip-bottom .arrow::before {
        border-bottom-color: #285430;
    }
");
?>

<?php Pjax::begin(['id' => 'agenda-kegiatan-pjax', 'enablePushState' => false]) ?>

<!-- Modal untuk Ajax CRUD -->
<?php
Modal::begin([
    'id' => 'ajaxCrudModal',
    'size' => 'modal-lg',
    'options' => ['class' => 'fade'],
    'footer' => '',
]);
Modal::end();
?>

<div class="agenda-kegiatan-index">
    <div class="main-card">
        <!-- Header -->
        <div class="page-header">
            <h6>
                <i class="fas fa-calendar-check"></i>
                <?= Html::encode($this->title) ?>
            </h6>
        </div>

        <!-- Body -->
        <div class="grid-container">

            <!-- Info Card -->
            <div class="row">
                <div class="col-md-12">
                    <div class="info-card">
                        <i class="fas fa-info-circle icon"></i>
                        <div>
                            <strong>Informasi:</strong> Halaman ini menampilkan daftar seluruh agenda kegiatan Bappeda yang telah diinput oleh Sub Bagian Umum.
                        </div>
                    </div>
                </div>
            </div>

            <!-- Form Cetak Agenda -->
            <div class="cetak-card">
                <div class="cetak-card-header">
                    <h6>
                        <i class="fas fa-file-pdf"></i>
                        Cetak Agenda Kegiatan
                    </h6>
                </div>
                <div class="cetak-card-body">
                    <?php $form = ActiveForm::begin([
                        'action' => ['cetak-agenda'],
                        'options' => ['target' => '_blank'],
                    ]); ?>

                    <div class="row">
                        <div class="col-md-8 offset-md-2">
                            <?= $form->field($model_search, 'tanggal')->widget(DatePicker::classname(), [
                                'options' => [
                                    'placeholder' => 'Pilih Tanggal Kegiatan',
                                    'class' => 'form-control',
                                ],
                                'pluginOptions' => [
                                    'autoclose' => true,
                                    'format' => 'dd-mm-yyyy',
                                    'todayHighlight' => true,
                                    'orientation' => 'bottom'
                                ]
                            ])->label('Tanggal Kegiatan', ['class' => 'font-weight-600']) ?>

                            <div class="form-group text-center mt-3">
                                <?= Html::submitButton(
                                    '<i class="fas fa-download"></i> Cetak Data',
                                [
                                    'class' => 'btn btn-action btn-success btn-lg',
                                    'style' => '
                                        min-width: 300px;
                                        display: inline-flex;
                                        align-items: center;
                                        justify-content: center;
                                        gap: 8px;
                                        font-weight: 600;
                                        text-align: center;
                                    '
                                ]
                                ) ?>
                            </div>
                        </div>
                    </div>

                    <?php ActiveForm::end(); ?>
                </div>
            </div>

            <!-- Action Buttons Container -->
            <div class="action-buttons-container">
                <div>
                    <span style="color: #557153; font-weight: 600;">
                        <i class="fas fa-list"></i> Daftar Agenda Kegiatan
                    </span>
                </div>
                <div>
                    <?php if ($role == 'subbag_umum' || $role == 'agenda_rapat'): ?>
                        <?= Html::a(
                            '<i class="fa fa-plus-circle"></i> Tambah Agenda Kegiatan',
                            ['agenda-kegiatan/create'],
                            [
                                'class' => 'btn btn-primary btn-action',
                                'role' => 'modal-remote',
                                'data-toggle' => 'tooltip',
                                'title' => 'Tambah Agenda Baru'
                            ]
                        ) ?>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Tabel Data -->
            <div class="table-responsive">
                <?= GridView::widget([
                    'id' => 'crud-datatable',
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'pjax' => true,
                    'responsive' => true,
                    'hover' => true,
                    'striped' => false,
                    'condensed' => false,
                    'bordered' => false,
                    'panel' => false,
                    'pager' => [
                        'class' => \yii\bootstrap4\LinkPager::class,
                        'options' => ['class' => 'pagination justify-content-center']
                    ],
                    'columns' => require(__DIR__ . '/_columns.php'),
                ]) ?>
            </div>
        </div>
    </div>
</div>

<?php Pjax::end() ?>

<?php
$js = <<<JS
(function() {
    'use strict';

    // Initialize tooltips
    $(document).ready(function() {
        \$('[data-toggle="tooltip"]').tooltip();
        
        // Enhance datepicker
        \$('.datepicker-dropdown').addClass('shadow');
    });

    // Reinitialize tooltips after pjax
    $(document).on('pjax:success', function() {
        \$('[data-toggle="tooltip"]').tooltip();
    });

    // Clean up modal on close
    $(document).on('hidden.bs.modal', '.modal', function() {
        \$(this).removeData('bs.modal');
    });

    // Loading state enhancement
    $(document).on('pjax:send', function() {
        \$('.grid-container').css('opacity', '0.6');
    });

    $(document).on('pjax:complete', function() {
        \$('.grid-container').css('opacity', '1');
    });

})();
JS;

$this->registerJs($js, View::POS_END);
?>