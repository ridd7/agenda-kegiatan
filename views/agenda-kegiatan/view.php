<?php

use app\models\AgendaFile;
use app\models\AgendaDisposisi;
use app\models\JadwalRapat;
use yii\helpers\Html;
use yii\widgets\DetailView;

/* @var $this yii\web\View */
/* @var $model app\models\AgendaKegiatan */
?>

<style>
    .agenda-kegiatan-view .table th {
        background: linear-gradient(135deg, #285430 0%, #557153 100%);
        color: white;
        font-weight: 600;
        width: 180px;
        vertical-align: middle;
    }
    .agenda-kegiatan-view .table td {
        background: #f8f9fa;
        vertical-align: middle;
    }
    .file-link {
        display: inline-block;
        margin: 3px;
    }
    .disposisi-tag {
        display: inline-block;
        background: #17a2b8;
        color: white;
        padding: 4px 10px;
        border-radius: 15px;
        font-size: 12px;
        margin: 2px;
    }
    .lokasi-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 500;
    }
</style>

<div class="agenda-kegiatan-view">

    <?= DetailView::widget([
        'model' => $model,
        'options' => ['class' => 'table table-bordered'],
        'attributes' => [
            // Nama Kegiatan/Rapat
            [
                'attribute' => 'nama_rapat',
                'label' => 'Nama Kegiatan/Rapat',
                'format' => 'raw',
                'value' => function ($model) {
                    return '<strong style="font-size: 15px;">' . Html::encode($model->nama_rapat) . '</strong>';
                },
            ],
            
            // Jadwal Kegiatan
            [
                'attribute' => 'tgl_kegiatan',
                'label' => 'Jadwal Kegiatan',
                'format' => 'raw',
                'value' => function ($model) {
                    $tanggal = $model->tgl_indo(date('N-Y-m-d', $model->tgl_kegiatan));
                    $jam = date('H:i', $model->tgl_kegiatan);
                    return '<i class="far fa-calendar"></i> ' . $tanggal . 
                           ' &nbsp; <i class="far fa-clock"></i> ' . $jam . ' WIB';
                },
            ],
            
            // Tempat
            [
                'attribute' => 'tempat',
                'label' => 'Tempat',
                'format' => 'raw',
                'value' => function ($model) {
                    // Cek apakah menggunakan ruang rapat
                    $jadwalRapat = JadwalRapat::findOne(['id_kegiatan' => $model->id]);
                    
                    if ($jadwalRapat && $jadwalRapat->tempat) {
                        return '<span class="lokasi-badge" style="background: #10A19D; color: white;">' .
                               '<i class="fas fa-door-open"></i> ' . 
                               Html::encode($jadwalRapat->tempat->nama_tempat) .
                               '</span>';
                    } elseif ($model->tempat) {
                        return '<span class="lokasi-badge" style="background: #6c757d; color: white;">' .
                               '<i class="fas fa-map-marker-alt"></i> ' . 
                               Html::encode($model->tempat) .
                               '</span>';
                    }
                    return '<span class="text-muted">-</span>';
                },
            ],
            
            // No Surat
            [
                'attribute' => 'no_surat',
                'label' => 'No. Surat',
                'value' => function ($model) {
                    return $model->no_surat ?: '-';
                },
            ],
            
            // Asal Surat
            [
                'attribute' => 'asal_surat',
                'label' => 'Asal Surat',
                'value' => function ($model) {
                    return $model->asal_surat ?: '-';
                },
            ],
            
            // No Surat Bappeda
            [
                'attribute' => 'no_surat_bappeda',
                'label' => 'No. Surat Bappeda',
                'value' => function ($model) {
                    return $model->no_surat_bappeda ?: '-';
                },
            ],
            
            // Disposisi
            [
                'label' => 'Disposisi',
                'format' => 'raw',
                'value' => function ($model) {
                    $disposisi = AgendaDisposisi::findAll(['id_agenda' => $model->id]);
                    if ($disposisi) {
                        $html = '';
                        foreach ($disposisi as $d) {
                            $html .= '<span class="disposisi-tag">' . Html::encode($d->disposisis->nama_disposisi) . '</span>';
                        }
                        return $html;
                    }
                    return '<span class="text-muted">Tidak Ada</span>';
                },
            ],
            
            // Catatan
            [
                'attribute' => 'catatan',
                'label' => 'Catatan',
                'format' => 'raw',
                'value' => function ($model) {
                    if ($model->catatan) {
                        return '<div style="white-space: pre-wrap;">' . Html::encode($model->catatan) . '</div>';
                    }
                    return '<span class="text-muted">-</span>';
                },
            ],
            
            // File Lampiran
            [
                'label' => 'Lampiran',
                'format' => 'raw',
                'value' => function ($model) {
                    $files = AgendaFile::find()->where(['id_kegiatan' => $model->id])->all();
                    
                    if (empty($files)) {
                        return '<span class="text-muted">Tidak Ada File</span>';
                    }
                    
                    $html = '<div>';
                    foreach ($files as $file) {
                        try {
                            $url = Yii::$app->FileAgenda->getPresignedUrl(
                                Yii::$app->manajemen->getNamaSKPD() . '/' . $file->nama_file
                            );
                            $html .= Html::a(
                                '<i class="fas fa-file-pdf"></i> ' . Html::encode($file->nama_file_asli),
                                $url,
                                [
                                    'class' => 'btn btn-success btn-sm file-link',
                                    'target' => '_blank',
                                    'data-pjax' => 0,
                                    'style' => 'margin: 3px;'
                                ]
                            );
                        } catch (\Exception $e) {
                            $html .= '<span class="btn btn-warning btn-sm" style="margin: 3px;">' .
                                     '<i class="fas fa-exclamation-triangle"></i> ' . 
                                     Html::encode($file->nama_file_asli) . '</span>';
                        }
                    }
                    $html .= '</div>';
                    return $html;
                },
            ],
        ],
    ]) ?>

</div>