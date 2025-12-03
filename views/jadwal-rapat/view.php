<?php

use app\models\JadwalRapatFile;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;

/** @var yii\web\View $this */
/** @var app\models\JadwalRapat $model */

$this->title = $model->nama_rapat;
$this->params['breadcrumbs'][] = ['label' => 'Jadwal Rapat', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<style>
    .detail-view th {
        background: linear-gradient(135deg, #285430 0%, #557153 100%) !important;
        color: white !important;
        width: 200px;
    }
    .detail-view td {
        background: #f8f9fa;
    }
    .info-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
    }
    .disposisi-tag {
        display: inline-block;
        background: #e9ecef;
        color: #495057;
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 12px;
        margin: 2px;
    }
</style>

<div class="jadwal-rapat-view">

    <?= DetailView::widget([
        'model' => $model,
        'options' => ['class' => 'table table-bordered detail-view'],
        'attributes' => [
            [
                'attribute' => 'nama_rapat',
                'format' => 'raw',
                'value' => function ($model) {
                    $html = '<strong style="font-size: 16px;">' . Html::encode($model->nama_rapat) . '</strong>';
                    if ($model->id_kegiatan) {
                        $html .= '<br><small class="text-muted"><i class="fas fa-link"></i> Terhubung dengan Agenda Kegiatan</small>';
                    }
                    return $html;
                },
            ],

            [
                'label' => 'Lokasi Rapat',
                'format' => 'raw',
                'value' => function ($model) {
                    // Prioritas: 1. Dari relasi tempat (id_tempat), 2. Dari agenda_kegiatan.tempat
                    $namaTempat = null;
                    
                    if ($model->id_tempat && $model->tempat) {
                        $namaTempat = $model->tempat->nama_tempat;
                    } elseif ($model->id_kegiatan && $model->agendaKegiatan && $model->agendaKegiatan->tempat) {
                        $namaTempat = $model->agendaKegiatan->tempat;
                    }
                    
                    if ($namaTempat) {
                        return '<span class="info-badge" style="background: #17a2b8; color: white;">' .
                               '<i class="fas fa-map-marker-alt"></i> ' . 
                               Html::encode($namaTempat) .
                               '</span>';
                    }
                    
                    return '<span class="text-muted">-</span>';
                },
            ],

            [
                'attribute' => 'waktu_mulai',
                'format' => 'raw',
                'value' => function ($model) {
                    return '<i class="far fa-calendar"></i> ' . $model->tgl_indo(date('N-Y-m-d', $model->waktu_mulai)) . 
                           ' <i class="far fa-clock"></i> ' . date('H:i', $model->waktu_mulai) . ' WIB';
                },
            ],

            [
                'attribute' => 'waktu_selesai',
                'format' => 'raw',
                'value' => function ($model) {
                    return '<i class="far fa-calendar"></i> ' . $model->tgl_indo(date('N-Y-m-d', $model->waktu_selesai)) . 
                           ' <i class="far fa-clock"></i> ' . date('H:i', $model->waktu_selesai) . ' WIB';
                },
            ],

            [
                'label' => 'Jumlah Peserta',
                'format' => 'raw',
                'value' => function ($model) {
                    if ($model->jumlah_peserta) {
                        return '<span class="info-badge" style="background: #6c757d; color: white;">' .
                               '<i class="fas fa-users"></i> ' . $model->jumlah_peserta . ' Orang</span>';
                    }
                    return '<span class="text-muted">Belum diinput</span>';
                },
            ],

            [
                'label' => 'Disposisi',
                'format' => 'raw',
                'value' => function ($model) {
                    $disposisiList = $model->getDisposisiList();
                    if (empty($disposisiList)) {
                        return '<span class="text-muted">-</span>';
                    }
                    $html = '';
                    foreach ($disposisiList as $d) {
                        $html .= '<span class="disposisi-tag">' . Html::encode($d) . '</span>';
                    }
                    return $html;
                },
            ],

            [
                'label' => 'Sumber Anggaran',
                'format' => 'raw',
                'value' => function ($model) {
                    foreach($model->konsumsi as $konsum){
                        return '<span class="info-badge" style="background: #28a745; color: white;">' .
                               '<i class="fas fa-wallet"></i> ' . Html::encode($konsum->sumber_dana) . '</span>';
                    }
                    return '<span class="text-muted">Belum diinput</span>';
                },
            ],

            [
                'label' => 'Konsumsi',
                'format' => 'raw',
                'value' => function ($model) {
                    if (count($model->konsumsi) == 0) {
                        return '<span class="text-muted">Belum diinput</span>';
                    }
                    $html = '<table class="table table-sm table-bordered" style="margin-bottom: 0;">';
                    $html .= '<thead><tr><th>Item</th><th>Harga Satuan</th></tr></thead><tbody>';
                    foreach ($model->konsumsi as $konsum) {
                        $html .= '<tr>';
                        $html .= '<td>' . Html::encode($konsum->nama_makanan) . '</td>';
                        $html .= '<td>Rp ' . number_format($konsum->harga_satuan, 0, ',', '.') . '</td>';
                        $html .= '</tr>';
                    }
                    $html .= '</tbody></table>';
                    return $html;
                },
            ],

            [
                'label' => 'Total Anggaran',
                'format' => 'raw',
                'value' => function ($model) {
                    $total = $model->getTotalAnggaran();
                    if ($total > 0) {
                        return '<span style="font-size: 18px; font-weight: 700; color: #28a745;">' .
                               'Rp ' . number_format($total, 0, ',', '.') . '</span>' .
                               '<br><small class="text-muted">(' . $model->jumlah_peserta . ' peserta × ' . count($model->konsumsi) . ' item)</small>';
                    }
                    return '<span class="text-muted">-</span>';
                },
            ],
        ],
    ]) ?>

</div>