<?php

use app\models\JadwalRapat;
use app\models\JadwalRapatTempat;
use Carbon\Carbon;
use app\models\User;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use kartik\grid\GridView;
use kartik\widgets\DatePicker;
use yii\bootstrap4\Modal;
use yii2ajaxcrud\ajaxcrud\CrudAsset;
use yii\helpers\ArrayHelper;
use yii\web\View;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapatSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

CrudAsset::register($this);
$this->title = 'Jadwal Penggunaan Ruang Rapat';
$this->params['breadcrumbs'][] = $this->title;

// Register custom CSS
$this->registerCss("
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
    
    /* Status Badges Improvement */
    .status-badge {
        display: inline-block;
        padding: 6px 16px;
        border-radius: 20px;
        font-weight: 500;
        font-size: 13px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        transition: all 0.3s;
    }
    
    .status-diproses {
        background: #ffc107;
        color: #856404;
        border: 2px solid #ffcd39;
    }
    
    .status-ditolak {
        background: #dc3545;
        color: white;
        border: 2px solid #c82333;
    }
    
    .status-diterima {
        background: #28a745;
        color: white;
        border: 2px solid #218838;
    }
    
    .status-selesai {
        background: #17a2b8;
        color: white;
        border: 2px solid #138496;
    }
    
    .status-badge:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    
    /* Action Buttons Improvement */
    .action-btn-group {
        display: flex;
        gap: 5px;
        justify-content: center;
        flex-wrap: wrap;
    }
    
    .btn-action {
        padding: 8px 12px;
        border-radius: 6px;
        transition: all 0.3s;
        font-size: 13px;
        font-weight: 500;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
    }
    
    /* Info Cards */
    .info-card {
        background: #f8f9fa;
        border-left: 4px solid #557153;
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 6px;
    }
    
    .info-card .icon {
        font-size: 24px;
        color: #557153;
        margin-right: 10px;
    }
    
    /* Table Header Custom */
    .kv-grid-table thead th {
        background: linear-gradient(135deg, #285430 0%, #557153 100%) !important;
        color: white !important;
        font-weight: 600;
        padding: 15px 10px !important;
        border: none !important;
    }
    
    /* Table Row Hover */
    .kv-grid-table tbody tr:hover {
        background-color: #f1f8f4 !important;
        transition: background-color 0.3s;
    }
    
    /* DateTime Display */
    .datetime-display {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 5px;
    }
    
    .date-text {
        font-weight: 600;
        color: #285430;
    }
    
    .time-text {
        font-size: 13px;
        color: #666;
        display: flex;
        align-items: center;
        gap: 5px;
    }
    
    /* Loading State */
    .grid-view-loading {
        background: rgba(255,255,255,0.9);
    }
    
    /* Responsive Table */
    .table-responsive {
        border-radius: 8px;
        overflow-x: auto;
    }
    
    /* Modal Enhancement */
    .modal-header {
        background: linear-gradient(135deg, #557153 0%, #285430 100%);
        color: white;
    }
    
    .modal-header h3 {
        margin: 0;
        font-weight: 600;
    }
");
?>

<?php Pjax::begin(['id' => 'jadwal-rapat-pjax', 'enablePushState' => false]) ?>

<!-- Modals -->
<?php
Modal::begin([
    'title' => '<h3><i class="fas fa-plus-circle"></i> Sewa Ruang Rapat</h3>',
    'id' => 'modalsopen',
    'size' => "modal-lg",
    'options' => ['class' => 'fade']
]);
echo "<div id='modalContent'></div>";
Modal::end();

Modal::begin([
    'title' => '<h3><i class="fas fa-edit"></i> Ubah Disposisi</h3>',
    'id' => 'openview',
    'size' => "modal-lg",
    'options' => ['class' => 'fade']
]);
echo "<div id='modalContent'></div>";
Modal::end();

Modal::begin([
    'id' => 'viewdata',
    'size' => "modal-lg",
    'options' => ['class' => 'fade']
]);
echo "<div id='modalContent'></div>";
Modal::end();

Modal::begin([
    'id' => "ajaxCrudModal",
    'footer' => '',
    'size' => "modal-lg",
    'options' => ['class' => 'fade']
]);
Modal::end();
?>

<div class="jadwal-rapat-index">
    
    <div class="main-card">
        <!-- Header -->
        <div class="page-header">
            <h6>
                <i class="fas fa-calendar-alt"></i>
                <?= Html::encode($this->title) ?>
            </h6>
        </div>

        <!-- Body -->
        <div class="grid-container">
            
            <!-- Info Cards -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="info-card">
                        <i class="fas fa-info-circle icon"></i>
                        <strong>Informasi:</strong> Klik pada status rapat untuk mengubah disposisi (hanya untuk Subbag Umum). 
                        Rapat yang sudah selesai dapat ditambahkan file pendukung.
                    </div>
                </div>
            </div>

            <!-- Grid View -->
            <div class="table-responsive">
                <?= GridView::widget([
                    'id' => 'crud-datatable',
                    'pjax' => true,
                    'dataProvider' => $dataProvider,
                    'filterModel' => $searchModel,
                    'responsive' => true,
                    'hover' => true,
                    'panel' => false,
                    'bordered' => false,
                    'striped' => false,
                    'pager' => [
                        'class' => \yii\bootstrap4\LinkPager::class,
                        'options' => ['class' => 'pagination justify-content-center']
                    ],
                    'columns' => [
                        [
                            'class' => 'kartik\grid\SerialColumn',
                            'header' => 'No',
                            'headerOptions' => ['style' => 'width: 50px; text-align: center;'],
                            'contentOptions' => ['style' => 'text-align: center; font-weight: 600;'],
                        ],

                        [
                            'header' => 'Nama Rapat',
                            'attribute' => 'nama_rapat',
                            'headerOptions' => ['style' => 'min-width: 200px;'],
                            'contentOptions' => ['style' => 'font-weight: 500;'],
                            'format' => 'raw',
                            'value' => function ($model) {
                                return '<div style="line-height: 1.6;">' . 
                                       Html::encode($model->nama_rapat) . 
                                       '</div>';
                            }
                        ],

                        [
                            'header' => 'Waktu Mulai',
                            'format' => 'raw',
                            'filter' => DatePicker::widget([
                                'model' => $searchModel,
                                'attribute' => 'waktu_mulai',
                                'pluginOptions' => [
                                    'autoclose' => true,
                                    'format' => 'yyyy-mm-dd',
                                    'todayHighlight' => true
                                ],
                                'options' => [
                                    'autocomplete' => "off",
                                    'placeholder' => 'Pilih Tanggal'
                                ],
                            ]),
                            'headerOptions' => ['style' => 'min-width: 180px;'],
                            'contentOptions' => ['style' => 'text-align: center;'],
                            'value' => function ($model) {
                                $tanggal = $model->tgl_indo(date('N-Y-m-d', $model->waktu_mulai));
                                $waktu = date('H:i', $model->waktu_mulai);
                                return '<div class="datetime-display">' .
                                       '<span class="date-text">' . $tanggal . '</span>' .
                                       '<span class="time-text"><i class="far fa-clock"></i>' . $waktu . ' WIB</span>' .
                                       '</div>';
                            },
                        ],

                        [
                            'header' => 'Waktu Selesai',
                            'format' => 'raw',
                            'filter' => DatePicker::widget([
                                'model' => $searchModel,
                                'attribute' => 'waktu_selesai',
                                'pluginOptions' => [
                                    'autoclose' => true,
                                    'format' => 'yyyy-mm-dd',
                                    'todayHighlight' => true
                                ],
                                'options' => [
                                    'autocomplete' => "off",
                                    'placeholder' => 'Pilih Tanggal'
                                ],
                            ]),
                            'headerOptions' => ['style' => 'min-width: 180px;'],
                            'contentOptions' => ['style' => 'text-align: center;'],
                            'value' => function ($model) {
                                $tanggal = $model->tgl_indo(date('N-Y-m-d', $model->waktu_selesai));
                                $waktu = date('H:i', $model->waktu_selesai);
                                return '<div class="datetime-display">' .
                                       '<span class="date-text">' . $tanggal . '</span>' .
                                       '<span class="time-text"><i class="far fa-clock"></i>' . $waktu . ' WIB</span>' .
                                       '</div>';
                            },
                        ],

                        [
                            'header' => 'Lokasi Rapat',
                            'attribute' => 'nama_tempat',
                            'filter' => ArrayHelper::map(
                                JadwalRapatTempat::find()->asArray()->all(),
                                'nama_tempat',
                                'nama_tempat'
                            ),
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions' => [
                                'options' => ['placeholder' => 'Semua Lokasi'],
                                'pluginOptions' => ['allowClear' => true],
                            ],
                            'headerOptions' => ['style' => 'min-width: 150px;'],
                            'contentOptions' => ['style' => 'text-align: center;'],
                            'format' => 'raw',
                            'value' => function ($model) {
                                return '<span class="badge badge-info" style="font-size: 13px; padding: 8px 12px;">' .
                                       '<i class="fas fa-map-marker-alt"></i> ' .
                                       Html::encode($model->tempat->nama_tempat) .
                                       '</span>';
                            },
                        ],

                        [
                            'header' => 'Pengusul',
                            'attribute' => 'pengusul',
                            'headerOptions' => ['style' => 'min-width: 150px;'],
                            'format' => 'raw',
                            'value' => function ($model) {
                                if ($model->createdBy && $model->createdBy->pegawaii) {
                                    $nama = Html::encode($model->createdBy->pegawaii->nama_pegawai);
                                    $bidang = $model->createdBy->pegawaii->bidang->nama_bidang ?? 'Tidak Ada Bidang';

                                    return '<div style="line-height: 1.8;">' .
                                        '<div style="font-weight: 600;">' . $nama . '</div>' .
                                        '<small class="text-muted"><i class="fas fa-building"></i> ' . $bidang . '</small>' .
                                        '</div>';
                                }
                                return '<span class="text-muted">-</span>';
                            },
                            'filter' => Html::input('text', 'JadwalRapatSearch[pengusul]', $searchModel->pengusul, [
                                'class' => 'form-control',
                                'placeholder' => 'Cari nama pengusul...'
                            ]),
                        ],

                        [
                            'header' => 'Status',
                            'format' => 'raw',
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions' => [
                                'data' => [
                                    1 => 'Diproses',
                                    2 => 'Ditolak',
                                    3 => 'Diterima',
                                    4 => 'Selesai'
                                ],
                                'options' => ['placeholder' => 'Semua Status'],
                                'pluginOptions' => ['allowClear' => true],
                            ],
                            'attribute' => 'status',
                            'headerOptions' => ['style' => 'min-width: 150px;'],
                            'contentOptions' => ['style' => 'text-align: center;'],
                            'value' => function ($model) {
                                $role = Yii::$app->manajemen->getPenugasan();
                                $statusConfig = [
                                    1 => ['label' => 'Diproses', 'class' => 'status-diproses', 'icon' => 'fa-spinner'],
                                    2 => ['label' => 'Ditolak', 'class' => 'status-ditolak', 'icon' => 'fa-times-circle'],
                                    3 => ['label' => 'Diterima', 'class' => 'status-diterima', 'icon' => 'fa-check-circle'],
                                    4 => ['label' => 'Selesai', 'class' => 'status-selesai', 'icon' => 'fa-flag-checkered']
                                ];

                                $config = $statusConfig[$model->status] ?? ['label' => 'Unknown', 'class' => '', 'icon' => 'fa-question'];
                                
                                if ($role == 'subbag_umum') {
                                    return Html::a(
                                        '<i class="fas ' . $config['icon'] . '"></i> ' . $config['label'],
                                        Url::toRoute(['jadwal-rapat/ubah-status', 'id' => $model->id]),
                                        [
                                            'class' => 'status-badge ' . $config['class'],
                                            'title' => "Klik untuk mengubah status",
                                            'role' => 'modal-remote',
                                            'data-toggle' => 'tooltip'
                                        ]
                                    );
                                } else {
                                    return '<span class="status-badge ' . $config['class'] . '">' .
                                           '<i class="fas ' . $config['icon'] . '"></i> ' . $config['label'] .
                                           '</span>';
                                }
                            },
                        ],

                        [
                            'class' => '\kartik\grid\ActionColumn',
                            'headerOptions' => ['style' => 'min-width: 280px; text-align: center;'],
                            'contentOptions' => ['style' => 'text-align: center;'],
                            'urlCreator' => function ($action, JadwalRapat $model, $key, $index, $column) {
                                return Url::toRoute([$action, 'id' => $model->id]);
                            },
                            'template' => '{custom}',
                            'buttons' => [
                                'custom' => function ($url, $model, $key) {
                                    $userId = Yii::$app->user->id;
                                    $role = Yii::$app->manajemen->getPenugasan();
                                    $isOwner = ($userId == $model->created_by);
                                    $isAdmin = ($role == 'subbag_umum');
                                    $canEdit = ($isOwner || $isAdmin) && $model->status != 4;
                                    $isSelesai = $model->status == 4;
                                    
                                    $buttons = '<div class="action-btn-group">';
                                    
                                    // View Button - Always show for owner/admin
                                    if ($isOwner || $isAdmin) {
                                        $buttons .= Html::a(
                                            '<i class="fas fa-eye"></i>',
                                            Url::toRoute(['jadwal-rapat/view', 'id' => $model->id]),
                                            [
                                                'class' => 'btn btn-sm btn-info btn-action',
                                                'role' => 'modal-remote',
                                                'data-toggle' => 'tooltip',
                                                'title' => 'Lihat Detail',
                                            ]
                                        );
                                    }
                                    
                                    // Edit Button - Only if not finished
                                    if ($canEdit) {
                                        $buttons .= Html::a(
                                            '<i class="fas fa-edit"></i>',
                                            Url::toRoute(['jadwal-rapat/update', 'id' => $model->id]),
                                            [
                                                'class' => 'btn btn-sm btn-warning btn-action',
                                                'role' => 'modal-remote',
                                                'data-toggle' => 'tooltip',
                                                'title' => 'Edit Rapat',
                                            ]
                                        );
                                    }
                                    
                                    // Delete Button - Only if not finished
                                    if ($canEdit) {
                                        $buttons .= Html::a(
                                            '<i class="fas fa-trash"></i>',
                                            Url::toRoute(['jadwal-rapat/delete', 'id' => $model->id]),
                                            [
                                                'role' => 'modal-remote',
                                                'title' => 'Hapus Rapat',
                                                'class' => 'btn btn-sm btn-danger btn-action',
                                                'data-confirm' => false,
                                                'data-method' => false,
                                                'data-request-method' => 'post',
                                                'data-toggle' => 'tooltip',
                                                'data-confirm-title' => 'Konfirmasi Hapus',
                                                'data-confirm-message' => 'Apakah Anda yakin ingin menghapus jadwal rapat ini?'
                                            ]
                                        );
                                    }
                                    
                                    // === TOMBOL KHUSUS RAPAT SELESAI ===
                                    if ($isSelesai && ($isOwner || $isAdmin)) {

                                        // 2. Input Konsumsi
                                        $buttons .= Html::a(
                                            '<i class="fas fa-utensils"></i>',
                                            Url::toRoute(['jadwal-rapat/konsumsi', 'id' => $model->id]),
                                            [
                                                'class' => 'btn btn-sm btn-warning btn-action',
                                                'role' => 'modal-remote',
                                                'title' => 'Input Konsumsi',
                                            ]
                                        );

                                        // 3. Upload Hasil Rapat
                                        $buttons .= Html::a(
                                            '<i class="fas fa-file-upload"></i>',
                                            Url::toRoute(['jadwal-rapat/upload-hasil', 'id' => $model->id]),
                                            [
                                                'class' => 'btn btn-sm btn-success btn-action',
                                                'role' => 'modal-remote',
                                                'title' => 'Upload Hasil Rapat & Deskripsi',
                                            ]
                                        );
                                    }
                                    
                                    $buttons .= '</div>';
                                    return $buttons;
                                }
                            ],
                        ],
                    ],
                ]); ?>
            </div>
        </div>
    </div>
</div>

<?php Pjax::end() ?>

<?php
$js = <<< JS
(function() {
    'use strict';
    
    // Initialize tooltips
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });
    
    // Reinitialize tooltips after pjax reload
    $(document).on('pjax:success', function() {
        $('[data-toggle="tooltip"]').tooltip();
    });
    
    // Enhanced modal handling
    $(document).on('hidden.bs.modal', '.modal', function() {
        $(this).removeData('bs.modal');
    });
    
    // Loading state
    $(document).on('pjax:send', function() {
        $('.grid-container').css('opacity', '0.5');
    });
    
    $(document).on('pjax:complete', function() {
        $('.grid-container').css('opacity', '1');
    });
    
})();
JS;

$this->registerJs($js, View::POS_END);
?>