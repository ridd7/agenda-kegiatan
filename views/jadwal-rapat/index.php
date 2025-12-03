<?php

use app\models\JadwalRapat;
use app\models\JadwalRapatTempat;
use app\models\AgendaDataDisposisi;
use yii\helpers\Html;
use yii\helpers\Url;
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
    
    /* Disposisi Badge */
    .disposisi-badge {
        display: inline-block;
        background: #e9ecef;
        color: #495057;
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 12px;
        margin: 2px;
    }
    
    /* Anggaran Display */
    .anggaran-display {
        font-weight: 600;
        color: #285430;
    }
    
    .anggaran-display.has-value {
        color: #28a745;
    }
    
    /* Peserta Badge */
    .peserta-badge {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
        color: white;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }
    
    .peserta-badge.empty {
        background: #ffc107;
        color: #856404;
    }
    
    /* Konsumsi Item */
    .konsumsi-item {
        font-size: 13px;
        color: #495057;
        line-height: 1.6;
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

// Ambil data disposisi untuk filter dropdown
$disposisiList = ArrayHelper::map(
    AgendaDataDisposisi::find()->orderBy('nama_disposisi')->all(),
    'nama_disposisi',
    'nama_disposisi'
);
?>

<?php Pjax::begin(['id' => 'jadwal-rapat-pjax', 'enablePushState' => false]) ?>

<!-- Modals -->
<?php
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
                        <strong>Informasi:</strong> Halaman ini menampilkan jadwal penggunaan ruang rapat Bappeda. Untuk input jumlah peserta dan konsumsi, klik tombol <i class="fas fa-utensils"></i>.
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
                                $html = '<div style="line-height: 1.6;">' . Html::encode($model->nama_rapat) . '</div>';
                                if ($model->id_kegiatan) {
                                    $html .= '<small class="text-muted"><i class="fas fa-link"></i> Dari Agenda Kegiatan</small>';
                                }
                                return $html;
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
                            'headerOptions' => ['style' => 'min-width: 150px;'],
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
                            'headerOptions' => ['style' => 'min-width: 150px;'],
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
                            'headerOptions' => ['style' => 'min-width: 130px;'],
                            'contentOptions' => ['style' => 'text-align: center;'],
                            'format' => 'raw',
                            'value' => function ($model) {
                                // Prioritas: 1. Dari relasi tempat (id_tempat), 2. Dari agenda_kegiatan.tempat
                                $namaTempat = null;
                                
                                // Cek dari relasi id_tempat
                                if ($model->id_tempat && $model->tempat) {
                                    $namaTempat = $model->tempat->nama_tempat;
                                }
                                // Jika tidak ada, cek dari agenda_kegiatan.tempat
                                elseif ($model->id_kegiatan && $model->agendaKegiatan && $model->agendaKegiatan->tempat) {
                                    $namaTempat = $model->agendaKegiatan->tempat;
                                }
                                
                                if ($namaTempat) {
                                    return '<span class="badge badge-info" style="font-size: 13px; padding: 8px 12px;">' .
                                           '<i class="fas fa-map-marker-alt"></i> ' .
                                           Html::encode($namaTempat) .
                                           '</span>';
                                }
                                
                                return '<span class="text-muted">-</span>';
                            },
                        ],

                        // === KOLOM DISPOSISI dengan FILTER ===
                        [
                            'header' => 'Disposisi/Bidang',
                            'attribute' => 'disposisi',
                            'filter' => $disposisiList,
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions' => [
                                'options' => ['placeholder' => 'Semua Disposisi'],
                                'pluginOptions' => ['allowClear' => true],
                            ],
                            'headerOptions' => ['style' => 'min-width: 150px;'],
                            'contentOptions' => ['style' => 'text-align: center;'],
                            'format' => 'raw',
                            'value' => function ($model) {
                                $disposisiList = $model->getDisposisiList();
                                if (empty($disposisiList)) {
                                    return '<span class="text-muted">-</span>';
                                }
                                $html = '<div style="max-width: 200px;">';
                                foreach ($disposisiList as $d) {
                                    $html .= '<span class="disposisi-badge">' . Html::encode($d) . '</span>';
                                }
                                $html .= '</div>';
                                return $html;
                            },
                        ],

                        // === KOLOM JUMLAH PESERTA ===
                        [
                            'header' => 'Peserta',
                            'attribute' => 'jumlah_peserta',
                            'headerOptions' => ['style' => 'width: 100px; text-align: center;'],
                            'contentOptions' => ['style' => 'text-align: center;'],
                            'format' => 'raw',
                            'value' => function ($model) {
                                if ($model->jumlah_peserta) {
                                    return '<span class="peserta-badge"><i class="fas fa-users"></i> ' . $model->jumlah_peserta . '</span>';
                                }
                                return '<span class="peserta-badge empty"><i class="fas fa-exclamation-triangle"></i> Belum diisi</span>';
                            },
                        ],

                        // === KOLOM KONSUMSI & ANGGARAN (FIXED) ===
                        [
                            'header' => 'Konsumsi & Anggaran',
                            'headerOptions' => ['style' => 'min-width: 180px;'],
                            'contentOptions' => ['style' => 'text-align: center;'],
                            'format' => 'raw',
                            'value' => function ($model) {
                                $konsumsiList = $model->konsumsi;
                                $totalAnggaran = $model->getTotalAnggaran();
                                
                                if (count($konsumsiList) == 0) {
                                    return '<span class="text-muted">Belum diinput</span>';
                                }
                                
                                $html = '<div class="konsumsi-item">';
                                
                                // Tampilkan nama item konsumsi
                                $items = [];
                                foreach ($konsumsiList as $k) {
                                    $items[] = Html::encode($k->nama_makanan);
                                }
                                $html .= implode(', ', $items);
                                
                                // Tampilkan total anggaran
                                $html .= '<div class="anggaran-display has-value" style="margin-top: 5px;">';
                                $html .= 'Rp ' . number_format($totalAnggaran, 0, ',', '.');
                                $html .= '</div>';
                                $html .= '</div>';
                                
                                return $html;
                            },
                        ],

                        // === KOLOM AKSI (HANYA VIEW & KONSUMSI) ===
                        [
                            'class' => '\kartik\grid\ActionColumn',
                            'header' => 'Aksi',
                            'headerOptions' => ['style' => 'min-width: 100px; text-align: center;'],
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
                                    
                                    // Cek apakah user bidang_bappeda dan disposisi cocok dengan bidangnya
                                    $isBidangMatch = false;
                                    if ($role == 'bidang_bappeda') {
                                        $user = \app\models\User::findOne($userId);
                                        if ($user && $user->pegawaii && $user->pegawaii->bidang) {
                                            $namaBidang = $user->pegawaii->bidang->nama_bidang;
                                            $disposisiList = $model->getDisposisiList();
                                            
                                            foreach ($disposisiList as $disposisi) {
                                                // Cek apakah disposisi mengandung nama bidang
                                                if (stripos($disposisi, $namaBidang) !== false || 
                                                    stripos($namaBidang, $disposisi) !== false ||
                                                    // Khusus Sekretariat ↔ Sekretaris
                                                    (strtolower($namaBidang) == 'sekretariat' && stripos($disposisi, 'sekretaris') !== false) ||
                                                    (stripos($namaBidang, 'sekretaris') !== false && strtolower($disposisi) == 'sekretariat')) {
                                                    $isBidangMatch = true;
                                                    break;
                                                }
                                            }
                                        }
                                    }
                                    
                                    // User bisa edit jika: owner, admin, atau bidang cocok dengan disposisi
                                    $canEdit = ($isOwner || $isAdmin || $isBidangMatch);
                                    
                                    $buttons = '<div class="action-btn-group">';
                                    
                                    // View Button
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

                                    // Input Peserta & Konsumsi
                                    if ($canEdit) {
                                        $buttons .= Html::a(
                                            '<i class="fas fa-utensils"></i>',
                                            Url::toRoute(['jadwal-rapat/konsumsi', 'id' => $model->id]),
                                            [
                                                'class' => 'btn btn-sm btn-warning btn-action',
                                                'role' => 'modal-remote',
                                                'data-toggle' => 'tooltip',
                                                'title' => 'Input Peserta & Konsumsi',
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