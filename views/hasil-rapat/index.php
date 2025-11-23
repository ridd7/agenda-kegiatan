<?php

use app\models\JadwalRapatTempat;
use app\models\User;
use yii\helpers\Html;
use kartik\grid\GridView;
use yii\bootstrap4\Modal;
use yii\helpers\ArrayHelper;
use yii\web\View;
use yii\widgets\Pjax;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapatSearch $searchModel */
/** @var yii\data\ActiveDataProvider $dataProvider */

$this->title = 'Hasil Rapat';
$this->params['breadcrumbs'][] = $this->title;

// Register CSS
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
    
    .divider-text {
        font-weight: 700;
        color: #557153;
        padding: 5px 0;
    }
    
    .konsumsi-item {
        background: #f8f9fa;
        padding: 8px;
        margin: 3px 0;
        border-radius: 4px;
        border-left: 3px solid #28a745;
    }
    
    .total-badge {
        background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
        color: white;
        padding: 8px 15px;
        border-radius: 20px;
        font-weight: 600;
        display: inline-block;
    }
    
    .file-link {
        display: block;
        padding: 5px 10px;
        margin: 3px 0;
        background: #e3f2fd;
        border-radius: 4px;
        color: #1976d2;
        text-decoration: none;
        transition: all 0.3s;
    }
    
    .file-link:hover {
        background: #1976d2;
        color: white;
        text-decoration: none;
        transform: translateX(5px);
    }
    
    .file-link i {
        margin-right: 5px;
    }
    
    .btn-lihat-deskripsi {
        background: linear-gradient(135deg, #17a2b8 0%, #138496 100%);
        color: white;
        border: none;
        padding: 8px 20px;
        border-radius: 20px;
        font-weight: 500;
        transition: all 0.3s;
    }
    
    .btn-lihat-deskripsi:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 8px rgba(0,0,0,0.2);
        color: white;
    }
    
    .user-info {
        line-height: 1.8;
    }
    
    .user-name {
        font-weight: 600;
        color: #333;
    }
    
    .user-bidang {
        color: #6c757d;
        font-size: 13px;
    }
    
    .modal-header {
        background: linear-gradient(135deg, #557153 0%, #285430 100%);
        color: white;
    }
    
    .deskripsi-content {
        line-height: 1.8;
        padding: 20px;
        background: #f8f9fa;
        border-radius: 8px;
        white-space: pre-line;
    }
");
?>

<?php Pjax::begin(['id' => 'hasil-rapat-pjax', 'enablePushState' => false]) ?>

<div class="hasil-rapat-index">
    
    <div class="main-card">
        <!-- Header -->
        <div class="page-header">
            <h6>
                <i class="fas fa-file-alt"></i>
                <?= Html::encode($this->title) ?>
            </h6>
        </div>

        <!-- Body -->
        <div class="grid-container">
            
            <!-- Info Card -->
            <div class="row mb-3">
                <div class="col-md-12">
                    <div class="info-card">
                        <i class="fas fa-info-circle icon"></i>
                        <strong>Informasi:</strong> Halaman ini menampilkan rapat yang telah selesai dilaksanakan beserta data konsumsi dan dokumentasi.
                    </div>
                </div>
            </div>

            <!-- Grid View -->
            <div class="table-responsive">
                <?= GridView::widget([
                    'id' => 'hasil-rapat-grid',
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
                            'header' => 'Jadwal Rapat',
                            'format' => 'raw',
                            'headerOptions' => ['style' => 'min-width: 200px;'],
                            'contentOptions' => ['style' => 'text-align: center;'],
                            'value' => function ($model) {
                                $mulai_tgl = $model->tgl_indo(date('N-Y-m-d', $model->waktu_mulai));
                                $mulai_jam = date('H:i', $model->waktu_mulai);
                                $seles_tgl = $model->tgl_indo(date('N-Y-m-d', $model->waktu_selesai));
                                $seles_jam = date('H:i', $model->waktu_selesai);

                                return '<div class="datetime-display">' .
                                       '<span class="date-text">' . $mulai_tgl . '</span>' .
                                       '<span class="time-text"><i class="far fa-clock"></i>' . $mulai_jam . ' WIB</span>' .
                                       '<span class="divider-text">s/d</span>' .
                                       '<span class="date-text">' . $seles_tgl . '</span>' .
                                       '<span class="time-text"><i class="far fa-clock"></i>' . $seles_jam . ' WIB</span>' .
                                       '</div>';
                            },
                        ],

                        [
                            'header' => 'Lokasi & Peserta',
                            'attribute' => 'nama_tempat',
                            'filter' => ArrayHelper::map(JadwalRapatTempat::find()->asArray()->all(), 'nama_tempat', 'nama_tempat'),
                            'filterType' => GridView::FILTER_SELECT2,
                            'filterWidgetOptions' => [
                                'options' => ['placeholder' => 'Semua Lokasi'],
                                'pluginOptions' => ['allowClear' => true],
                            ],
                            'headerOptions' => ['style' => 'min-width: 150px;'],
                            'contentOptions' => ['style' => 'text-align: center;'],
                            'format' => 'raw',
                            'value' => function ($model) {
                                $lokasi = $model->tempat->nama_tempat ?? '-';
                                $peserta = $model->jumlah_peserta . ' Orang';
                                
                                return '<div style="line-height: 1.8;">' .
                                       '<span class="badge badge-info" style="font-size: 13px; padding: 8px 12px; display: block; margin-bottom: 8px;">' .
                                       '<i class="fas fa-map-marker-alt"></i> ' . Html::encode($lokasi) .
                                       '</span>' .
                                       '<span class="badge badge-secondary" style="font-size: 13px; padding: 8px 12px;">' .
                                       '<i class="fas fa-users"></i> ' . $peserta .
                                       '</span>' .
                                       '</div>';
                            },
                        ],

                        [
                        'header' => 'Pengusul',
                        'attribute' => 'pengusul', // bukan created_by lagi!
                        'headerOptions' => ['style' => 'min-width: 150px;'],
                        'format' => 'raw',
                        'value' => function ($model) {
                            $user = \app\models\User::findOne($model->created_by);
                            if ($user && $user->pegawaii) {
                                $nama = Html::encode($user->pegawaii->nama_pegawai);
                                $bidang = $user->pegawaii->bidang->nama_bidang ?? 'Tidak Ada Bidang';
                                return "<div><strong>$nama</strong><br><small><i class='fas fa-building'></i> $bidang</small></div>";
                            }
                            return '<span class=\"text-muted\">Belum Diinput</span>';
                        },
                        'filter' => Html::input('text', 'JadwalRapatSearch[pengusul]', $searchModel->pengusul, [
                            'class' => 'form-control',
                            'placeholder' => 'Cari nama pengusul...'
                        ]),
                    ],

                        [
                            'header' => 'Konsumsi & Anggaran',
                            'format' => 'raw',
                            'headerOptions' => ['style' => 'min-width: 250px;'],
                            'contentOptions' => ['style' => 'text-align: left;'],
                            'value' => function ($model) {
                                if (!$model->konsumsi || count($model->konsumsi) === 0) {
                                    return '<i class="text-muted">Belum Diinput</i>';
                                }
                                
                                $sumberDana = $model->konsumsi[0]->sumber_dana ?? 'Tidak Ada';
                                $html = '<div style="margin-bottom: 10px;">' .
                                        '<strong style="color: #557153;"><i class="fas fa-wallet"></i> Sumber:</strong> ' . 
                                        Html::encode($sumberDana) . 
                                        '</div>';
                                
                                $html .= '<div style="margin-top: 10px;"><strong style="color: #557153;">Rincian:</strong></div>';
                                $total = 0;
                                
                                foreach ($model->konsumsi as $k) {
                                    $subtotal = $k->harga_satuan * $model->jumlah_peserta;
                                    $total += $subtotal;
                                    
                                    $html .= '<div class="konsumsi-item">' .
                                            '<strong>' . Html::encode($k->nama_makanan) . '</strong><br>' .
                                            '<small>@ Rp ' . number_format($k->harga_satuan, 0, ',', '.') . 
                                            ' × ' . $model->jumlah_peserta . ' = Rp ' . number_format($subtotal, 0, ',', '.') . '</small>' .
                                            '</div>';
                                }
                                
                                $html .= '<div style="margin-top: 10px; text-align: right;">' .
                                        '<span class="total-badge">' .
                                        '<i class="fas fa-calculator"></i> Total: Rp ' . number_format($total, 0, ',', '.') .
                                        '</span>' .
                                        '</div>';
                                
                                return $html;
                            },
                        ],

                        [
                            'header' => 'Bahan Rapat',
                            'format' => 'raw',
                            'headerOptions' => ['style' => 'min-width: 250px;'],
                            'contentOptions' => ['style' => 'text-align: left;'],
                            'value' => function ($model) {
                                $generateFileList = function($filterKeyword) use ($model) {
                                    $files = array_filter($model->files, function($f) use ($filterKeyword) {
                                        return stripos($f->keterangan, $filterKeyword) !== false;
                                    });
                                    
                                    if (empty($files)) {
                                        return '<div style="padding: 5px; color: #999;"><i>Tidak Ada</i></div>';
                                    }
                                    
                                    $html = '';
                                    foreach ($files as $f) {
                                        $html .= Html::a(
                                            '<i class="fas fa-file-download"></i> ' . Html::encode($f->nama_file_asli),
                                            Yii::$app->FileAgenda->getPresignedUrl($f->nama_file),
                                            [
                                                'class' => 'file-link',
                                                'target' => '_blank',
                                                'data-pjax' => 0
                                            ]
                                        );
                                    }
                                    return $html;
                                };

                                return '<div style="line-height: 1.8;">' .
                                       '<strong style="color: #557153;"><i class="fas fa-clipboard-check"></i> Absensi:</strong>' .
                                       $generateFileList('absen') .
                                       '<strong style="color: #557153; margin-top: 10px; display: block;"><i class="fas fa-video"></i> Video:</strong>' .
                                       $generateFileList('video') .
                                       '<strong style="color: #557153; margin-top: 10px; display: block;"><i class="fas fa-file-alt"></i> Notulensi:</strong>' .
                                       $generateFileList('notu') .
                                       '</div>';
                            },
                        ],

                        [
                            'header' => 'Deskripsi Hasil',
                            'format' => 'raw',
                            'headerOptions' => ['style' => 'min-width: 250px;'],
                            'contentOptions' => ['style' => 'text-align: left;'],
                            'value' => function ($model) {
                                if (!$model->deskripsi_hasil_rapat) {
                                    return '<i class="text-muted">Tidak ada deskripsi</i>';
                                }

                                $preview = mb_substr($model->deskripsi_hasil_rapat, 0, 150);
                                if (mb_strlen($model->deskripsi_hasil_rapat) > 150) {
                                    $preview .= '...';
                                }

                                return '<div style="line-height: 1.6;">' .
                                       nl2br(Html::encode($preview)) . 
                                       '</div>' .
                                       '<div style="margin-top: 10px;">' .
                                       Html::button(
                                           '<i class="fas fa-eye"></i> Lihat Selengkapnya',
                                           [
                                               'class' => 'btn btn-sm btn-lihat-deskripsi',
                                               'data-id' => $model->id,
                                               'data-deskripsi' => base64_encode($model->deskripsi_hasil_rapat),
                                               'data-nama' => $model->nama_rapat
                                           ]
                                       ) .
                                       '</div>';
                            },
                        ],
                    ],
                ]); ?>
            </div>
        </div>
    </div>
</div>

<?php Pjax::end() ?>

<?php
Modal::begin([
    'id' => 'modal-deskripsi',
    'size' => 'modal-lg',
    'options' => ['class' => 'fade']
]);
?>
<div class="modal-header">
    <h5 class="modal-title" id="modal-deskripsi-title">
        <i class="fas fa-file-alt"></i> Deskripsi Hasil Rapat
    </h5>
    <button type="button" class="close" data-dismiss="modal" style="color: white;">
        <span>&times;</span>
    </button>
</div>
<div class="modal-body">
    <div id="modal-deskripsi-content" class="deskripsi-content"></div>
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">
        <i class="fas fa-times"></i> Tutup
    </button>
</div>
<?php Modal::end(); ?>

<?php
$js = <<<JS
(function() {
    'use strict';
    
    // Initialize tooltips
    $(document).ready(function() {
        $('[data-toggle="tooltip"]').tooltip();
    });
    
    // Handle lihat deskripsi button
    $(document).on('click', '.btn-lihat-deskripsi', function(e) {
        e.preventDefault();
        
        var namaRapat = $(this).data('nama');
        var deskripsi = atob($(this).data('deskripsi'));
        
        $('#modal-deskripsi-title').html('<i class="fas fa-file-alt"></i> Deskripsi: ' + namaRapat);
        $('#modal-deskripsi-content').text(deskripsi);
        $('#modal-deskripsi').modal('show');
    });
    
    // Reinitialize tooltips after pjax
    $(document).on('pjax:success', function() {
        $('[data-toggle="tooltip"]').tooltip();
    });
    
})();
JS;

$this->registerJs($js, View::POS_END);
?>