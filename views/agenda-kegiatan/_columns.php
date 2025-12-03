<?php

use app\models\AgendaDataDisposisi;
use app\models\AgendaDisposisi;
use app\models\AgendaFile;
use kartik\grid\GridView;
use kartik\widgets\DatePicker;
use app\models\JadwalRapat;
use mdm\admin\components\Helper;
use yii\helpers\ArrayHelper;
use yii\helpers\Html;
use yii\helpers\Url;

$role = Yii::$app->manajemen->getPenugasan();
$canUpload = ($role == 'subbag_umum' || $role == 'agenda_rapat');

// Style umum untuk border vertikal
$headerBorder = 'border-right: 1px solid rgba(255,255,255,0.3);';
$cellBorder = 'border-right: 1px solid #dee2e6;';

return [

    // Kolom Nomor Urut
    [
        'class' => 'kartik\grid\SerialColumn',
        'header' => 'No',
        'headerOptions' => ['style' => 'width: 50px; text-align: center; background-color: #285430; color: white; font-weight: 600; vertical-align: middle; ' . $headerBorder],
        'contentOptions' => ['style' => 'text-align: center; font-weight: 600; vertical-align: middle; ' . $cellBorder],
    ],

    // Nama Kegiatan (dengan text-wrapping)
    [
        'attribute' => 'nama_rapat',
        'format' => 'raw',
        'enableSorting' => false,
        'headerOptions' => ['style' => 'width: 150px; text-align: center; background-color: #285430; color: white; font-weight: 600; vertical-align: middle; ' . $headerBorder],
        'contentOptions' => [
            'style' => '
                text-align: left; 
                vertical-align: middle; 
                padding: 8px;
                white-space: normal;
                word-wrap: break-word;
                overflow-wrap: break-word;
                line-height: 1.4;
                ' . $cellBorder
        ],
        'value' => function ($model) {
            return '<div style="font-weight: 500; font-size: 16px; line-height: 1.5;">' . Html::encode($model->nama_rapat) . '</div>';
        }
    ],

    // Jadwal Kegiatan (Tanggal + Jam) - dikompakkan
    [
        'header' => 'Jadwal Kegiatan',
        'format' => 'raw',
        'enableSorting' => false,
        'filter' => kartik\date\DatePicker::widget([
            'model' => $searchModel,
            'attribute' => 'tgl_kegiatan',
            'pjaxContainerId' => 'crud-datatable-pjax',
            'pluginOptions' => [
                'autoclose' => true,
                'format' => 'yyyy-mm-dd',
                'todayHighlight' => true
            ],
            'options' => [
                'autocomplete' => 'off',
                'placeholder' => 'Pilih tanggal...'
            ]
        ]),
        'headerOptions' => ['style' => 'width: 130px; text-align: center; background-color: #285430; color: white; font-weight: 600; vertical-align: middle; ' . $headerBorder],
        'contentOptions' => [
            'style' => '
                text-align: center; 
                vertical-align: middle; 
                padding: 8px;
                white-space: normal;
                word-wrap: break-word;
                ' . $cellBorder
        ],
        'value' => function ($model) {
            $tanggal = $model->tgl_indo(date('N-Y-m-d', $model->tgl_kegiatan));
            $jam = date('H:i', $model->tgl_kegiatan);
            return '<div style="line-height: 1.6;">' .
                   '<div style="font-weight: 600; color: #2c3e50; font-size: 16px;">' . $tanggal . '</div>' .
                   '<div style="color: #040404ff; font-size: 16px;">' .
                   '<i class="far fa-clock" style="font-size: 16px;"></i> ' . $jam . ' WIB' .
                   '</div></div>';
        }
    ],

    // Tempat
    [
        'attribute' => 'Lokasi',
        'enableSorting' => false,
        'format' => 'raw',
        'headerOptions' => [
            'style' => '
                width: 90px; 
                text-align: center; 
                background-color: #285430; 
                color: white; 
                font-weight: 600; 
                vertical-align: middle;
                ' . $headerBorder
        ],
        'contentOptions' => [
            'style' => '
                text-align: center;
                vertical-align: middle;
                font-size: 16px;
                white-space: normal;
                word-wrap: break-word;
                padding: 8px;
                line-height: 1.3;
                ' . $cellBorder
        ],
        'value' => function ($model) {

            $html = '<div style="line-height: 1.5;">';

            // Prioritas 1: Dari jadwal rapat (ruang rapat)
            $jadwalRapat = JadwalRapat::findOne(['id_kegiatan' => $model->id]);

            if ($jadwalRapat && $jadwalRapat->tempat) {
                $html .= '<small style="color: #10A19D; font-weight: 600;">'
                    . '<i class="fas fa-door-open" style="color: #10A19D;"></i> '
                    . Html::encode($jadwalRapat->tempat->nama_tempat)
                    . '</small>';
            }
            // Prioritas 2: Dari kolom tempat di agenda_kegiatan
            elseif ($model->tempat) {
                $html .= '<small style="color: #495057; font-weight: 600; font-size: 14px;">'
                    . '<i class="fas fa-map-marker-alt" style="color: #6c757d;"></i> '
                    . Html::encode($model->tempat)
                    . '</small>';
            }
            else {
                $html .= '<span class="text-muted">-</span>';
            }

            $html .= '</div>';

            return $html;
        }
    ],


    // No Surat (dengan text-wrapping)
    [
        'attribute' => 'no_surat',
        'enableSorting' => false,
        'headerOptions' => ['style' => 'width: 90px; text-align: center; background-color: #285430; color: white; font-weight: 600; vertical-align: middle; ' . $headerBorder],
        'contentOptions' => [
            'style' => '
                text-align: center; 
                vertical-align: middle; 
                font-size: 16px;
                white-space: normal;
                word-wrap: break-word;
                overflow-wrap: break-word;
                line-height: 1.3;
                padding: 8px;
                ' . $cellBorder
        ],
    ],

    // Asal Surat
    [
        'attribute' => 'asal_surat',
        'enableSorting' => false,
        'headerOptions' => ['style' => 'width: 110px; text-align: center; background-color: #285430; color: white; font-weight: 600; vertical-align: middle; ' . $headerBorder],
        'contentOptions' => ['style' => 'text-align: center; vertical-align: middle; font-size: 16px; ' . $cellBorder],
    ],

    // No Surat Bappeda
    [
        'attribute' => 'no_surat_bappeda',
        'enableSorting' => false,
        'headerOptions' => ['style' => 'width: 110px; text-align: center; background-color: #285430; color: white; font-weight: 600; vertical-align: middle; ' . $headerBorder],
        'contentOptions' => ['style' => 'text-align: center; vertical-align: middle; font-size: 16px; ' . $cellBorder],
    ],

    // Disposisi (dengan text-wrapping, style seperti contoh)
    [
        'attribute' => 'disposisi',
        'filter' => ArrayHelper::map(
            app\models\AgendaDataDisposisi::find()->where(['id_sub_unit' => $sub_unit])->asArray()->all(),
            'nama_disposisi',
            'nama_disposisi'
        ),
        'filterType' => GridView::FILTER_SELECT2,
        'filterWidgetOptions' => [
            'options' => ['placeholder' => 'Semua Disposisi'],
            'pluginOptions' => ['allowClear' => true],
        ],
        'format' => 'raw',
        'enableSorting' => false,
        'value' => function ($model) {
            $disposisi = app\models\AgendaDisposisi::findAll(['id_agenda' => $model->id]);
            if ($disposisi) {
                $list = [];
                foreach ($disposisi as $d) {
                    $list[] = Html::encode($d->disposisis->nama_disposisi);
                }
                // Gunakan badge kecil agar muat di kolom sempit
                return '<div style="
                            white-space: normal;
                            line-height: 1.3;
                            text-align: center;
                            display: inline-block;
                            max-width: 90px;
                            word-wrap: break-word;
                            overflow-wrap: break-word;
                        ">' .
                        '<span class="badge badge-info" style="font-size:11px; padding:4px 6px; display:inline-block; white-space:normal;">' .
                        implode('</span><br><span class="badge badge-info" style="font-size:11px; padding:4px 6px; display:inline-block; white-space:normal;">', $list) .
                        '</span></div>';
            }
            return '<span class="text-muted" style="font-size: 12px;">Tidak Ada</span>';
        },
        'headerOptions' => ['style' => 'width: 80px; text-align: center; background-color: #285430; color: white; font-weight: 600; vertical-align: middle; ' . $headerBorder],
        'contentOptions' => [
            'style' => '
                text-align: center;
                vertical-align: middle;
                font-size: 12px;
                white-space: normal;
                word-wrap: break-word;
                overflow-wrap: break-word;
                max-width: 90px;
                padding: 8px;
                ' . $cellBorder
        ],
    ],

    // Catatan
    [
        'attribute' => 'catatan',
        'format' => 'raw',
        'enableSorting' => false,
        'headerOptions' => ['style' => 'width: 130px; text-align: center; background-color: #285430; color: white; font-weight: 600; vertical-align: middle; ' . $headerBorder],
        'contentOptions' => ['style' => 'text-align: left; vertical-align: middle; font-size: 16px; padding: 12px; ' . $cellBorder],
        'value' => function ($model) {
            if (!$model->catatan) return '<span class="text-muted">-</span>';
            $preview = mb_substr($model->catatan, 0, 60);
            if (mb_strlen($model->catatan) > 60) $preview .= '...';
            return '<div style="line-height: 1.4;">' . Html::encode($preview) . '</div>';
        }
    ],

// File Lampiran - FIXED untuk LocalStorage
[
    'header' => 'Lampiran',
    'format' => 'raw',
    'enableSorting' => false,
    'value' => function ($model) {
        $files = AgendaFile::find()->where(['id_kegiatan' => $model->id])->all();
        if (!$files) {
            return '<span class="text-muted" style="font-size: 13px;">Tidak Ada File</span>';
        }

        $html = '<div style="display:flex; flex-direction:column; gap:6px;">';

        foreach ($files as $f) {
            try {
                $path = Yii::$app->manajemen->getNamaSKPD() . '/' . $f->nama_file;
                $url = Yii::$app->FileAgenda->getPresignedUrl($path);


                $html .= '<div style="background:#ecf0f1; padding:8px 10px; border-radius:4px; border-left:3px solid #3498db;">';

                $html .= Html::a(
                    '<i class="fas fa-eye"></i> Lihat File',
                    $url,
                    [
                        'class' => 'btn btn-xs btn-info',
                        'target' => '_blank',
                        'data-pjax' => 0,
                        'style' => 'font-size:11px; padding:4px 10px; border-radius:4px; text-decoration:none;'
                    ]
                );

                $html .= '<div style="font-size:11px; color:#34495e; margin-top:4px;">
                            <i class="fas fa-paperclip" style="font-size:10px;"></i> '
                            . Html::encode($f->nama_file_asli) .
                          '</div>';

                $html .= '</div>';
                
            } catch (\Exception $e) {
                $html .= '<div style="padding:6px 10px; background:#fff3cd; 
                               border-left:3px solid #ffc107; border-radius:4px;">
                            <i class="fas fa-exclamation-triangle"></i> '
                            . Html::encode($f->nama_file_asli) .
                            '<div style="font-size:10px; margin-top:2px; color:#856404;">Error: ' . $e->getMessage() . '</div>
                          </div>';
            }
        }

        $html .= '</div>';
        return $html;
    },
    'headerOptions' => ['style' => 'min-width:150px; text-align:center; background-color:#285430; color:white; font-weight:600; ' . $headerBorder],
    'contentOptions' => ['style' => 'text-align:left; padding:12px; ' . $cellBorder],
],

// Bahan Kegiatan - BUTTON VERSION (keterangan WAJIB tampil)
[
    'header' => 'Bahan Kegiatan',
    'format' => 'raw',
    'enableSorting' => false,
    'value' => function ($model) use ($canUpload) {
        $files = \app\models\AgendaBahanKegiatan::find()->where(['id_kegiatan' => $model->id])->all();
        
        $html = '<div style="display: flex; flex-direction: column; gap: 6px;">';
        
        if (!empty($files)) {
            foreach ($files as $f) {
                $html .= '<div style="display: flex; flex-direction: column; background: #ecf0f1; padding: 10px; border-radius: 4px; border-left: 3px solid #e74c3c; margin-bottom: 6px;">';
                
                // Baris 1: Tombol Lihat File + Tombol Hapus
                $html .= '<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 6px;">';
                
                $html .= Html::a(
                    '<i class="fas fa-eye"></i> Lihat File',
                    Yii::$app->FileAgenda->getPresignedUrl(Yii::$app->manajemen->getNamaSKPD() . '/bahan/' . $f->nama_file),
                    [
                        'class' => 'btn btn-xs btn-info',
                        'target' => '_blank',
                        'style' => 'font-size: 11px; padding: 4px 10px; text-decoration: none;',
                        'data-pjax' => 0
                    ]
                );
                
                // Tombol hapus hanya untuk admin
                if ($canUpload) {
                    $html .= Html::a(
                        '<i class="fas fa-trash"></i>',
                        ['agenda-kegiatan/hapus-bahan', 'id' => $f->id],
                        [
                            'class' => 'btn btn-xs btn-danger',
                            'role' => 'modal-remote',
                            'data-toggle' => 'tooltip',
                            'title' => 'Hapus File',
                            'data-confirm' => false,
                            'data-method' => false,
                            'data-request-method' => 'post',
                            'data-confirm-title' => 'Konfirmasi Hapus',
                            'data-confirm-message' => 'Apakah Anda yakin ingin menghapus file ini?',
                            'data-pjax' => 0,
                            'style' => 'padding: 4px 8px; font-size: 11px; border-radius: 3px; margin-left: 8px;'
                        ]
                    );
                }
                
                $html .= '</div>';
                
            // Baris 2: Keterangan (lebih ringkas, tanpa label "Keterangan:")
            $keterangan = $f->keterangan ?: '(Tidak ada keterangan)';
            $html .= '<div style="font-size: 14px; color: #2c3e50; background: #fff; padding: 6px 8px; border-radius: 3px; line-height: 1.4;">' .
                    '<i class="fas fa-tag" style="font-size: 12px; color: #285430; margin-right: 4px;"></i>' .
                    Html::encode($keterangan) .
                    '</div>';
            $html .= '</div>';
            }
        } else {
            $html .= '<div style="text-align: center; padding: 8px; color: #95a5a6; font-size: 13px;">';
            $html .= '<i class="fas fa-folder-open" style="font-size: 20px; opacity: 0.5; display: block; margin-bottom: 5px;"></i>';
            $html .= 'Belum ada bahan';
            $html .= '</div>';
        }
        
        // Tampilkan tombol hanya jika user punya akses
        if ($canUpload) {
            $html .= Html::a(
                '<i class="fas fa-plus-circle"></i> Tambah File',
                ['agenda-kegiatan/upload-bahan', 'id' => $model->id],
                [
                    'class' => 'btn btn-sm btn-success',
                    'role' => 'modal-remote',
                    'data-pjax' => 0,
                    'style' => 'width: 100%; margin-top: 8px; font-size: 12px; padding: 6px; border-radius: 4px; font-weight: 500;'
                ]
            );
        }
        
        $html .= '</div>';
        return $html;
    },
    'headerOptions' => ['style' => 'min-width: 200px; text-align: center; background-color: #285430; color: white; font-weight: 600; vertical-align: middle; ' . $headerBorder],
    'contentOptions' => ['style' => 'text-align: left; vertical-align: middle; padding: 12px; background: #fafafa; ' . $cellBorder],
],

    // Dokumentasi Kegiatan - INLINE PER KATEGORI (tombol upload/hapus per baris)
[
    'header' => 'Dokumentasi',
    'format' => 'raw',
    'enableSorting' => false,
    'value' => function ($model) use ($canUpload) {

        $dok = \app\models\AgendaDokumentasiKegiatan::find()
            ->where(['id_kegiatan' => $model->id])
            ->orderBy(['kategori' => SORT_ASC])
            ->all();

        // Kelompokkan file per kategori
        $absensi = [];
        $fotoVideo = [];
        $notulensi = [];

        foreach ($dok as $d) {
            if ($d->kategori == 'Absensi') $absensi[] = $d;
            if ($d->kategori == 'Foto/Video') $fotoVideo[] = $d;
            if ($d->kategori == 'Notulensi') $notulensi[] = $d;
        }

        $html = '<div style="display:flex; flex-direction:column; gap:8px;">';

        // FUNGSI RENDER KATEGORI dengan upload inline
        $renderKategori = function($icon, $title, $items, $kategori, $accept, $kegiatanId) use ($canUpload) {
            $out = "<div style='background:#f8f9fa; padding:10px; border-radius:6px; border-left:3px solid #285430;'>";
            
            // Header kategori
            $out .= "<div style='font-weight:600; color:#285430; margin-bottom:8px; font-size:13px; display:flex; align-items:center; gap:6px;'>";
            $out .= "{$icon} {$title}";
            $out .= "</div>";

            if (empty($items)) {
                // TAMPILKAN FORM UPLOAD jika belum ada file
                if ($canUpload) {
                    $formId = 'upload-form-' . strtolower(str_replace('/', '-', $kategori)) . '-' . $kegiatanId;
                    
                    $out .= "<form id='{$formId}' method='post' enctype='multipart/form-data' 
                                   action='" . \yii\helpers\Url::to(['agenda-kegiatan/upload-dokumentasi-inline']) . "' 
                                   style='margin:0;'>
                            <input type='hidden' name='" . Yii::$app->request->csrfParam . "' value='" . Yii::$app->request->csrfToken . "'>
                            <input type='hidden' name='id_kegiatan' value='{$kegiatanId}'>
                            <input type='hidden' name='kategori' value='{$kategori}'>
                            
                            <div style='display:flex; gap:6px; align-items:center;'>
                                <input type='file' name='file' required 
                                       accept='{$accept}'
                                       style='flex:1; font-size:11px; padding:4px; border:1px solid #ddd; border-radius:4px;'>
                                <button type='submit' class='btn btn-xs btn-success' 
                                        style='padding:5px 10px; font-size:11px; white-space:nowrap;'>
                                    <i class='fas fa-upload'></i> Upload
                                </button>
                            </div>
                        </form>";
                    
                    // Loading indicator per form
                    $out .= "<script>
                        document.getElementById('{$formId}').addEventListener('submit', function() {
                            this.querySelector('button').innerHTML = '<i class=\"fas fa-spinner fa-spin\"></i> Uploading...';
                            this.querySelector('button').disabled = true;
                        });
                    </script>";
                } else {
                    $out .= "<div style='text-align:center; padding:6px; color:#999; font-size:12px; font-style:italic;'>Tidak Ada File</div>";
                }
            } else {
                // TAMPILKAN FILE dengan tombol LIHAT & HAPUS
                foreach ($items as $file) {
                    $out .= "<div style='display:flex; align-items:center; justify-content:space-between; gap:6px; background:#fff; padding:6px 8px; border-radius:4px; margin-bottom:4px;'>";
                    
                    // Tombol Lihat File
                    $out .= "<div style='flex:1;'>";
                    
                    // Build correct path
                    $folder = strtolower(str_replace(['/', ' '], ['-', ''], $file->kategori));
                    $fullPath = Yii::$app->manajemen->getNamaSKPD() . "/dokumentasi/{$folder}/" . $file->nama_file;

                    $url = Yii::$app->FileAgenda->getPresignedUrl($fullPath);
                    
                    $out .= Html::a(
                        '<i class="fas fa-eye"></i> Lihat File',
                        $url,
                        [
                            'class' => 'btn btn-xs btn-info',
                            'target' => '_blank',
                            'style' => 'font-size:11px; padding:4px 10px; text-decoration:none; white-space:nowrap;',
                            'data-pjax' => 0
                        ]
                    );
                    $out .= "</div>";
                    
                    // Tombol Hapus (inline form)
                    if ($canUpload) {
                        $out .= "<form method='post' 
                                      action='" . \yii\helpers\Url::to(['agenda-kegiatan/hapus-dokumentasi-inline']) . "'
                                      onsubmit='return confirm(\"Yakin hapus file ini?\")' 
                                      style='margin:0;'>
                                    <input type='hidden' name='" . Yii::$app->request->csrfParam . "' value='" . Yii::$app->request->csrfToken . "'>
                                    <input type='hidden' name='id' value='{$file->id}'>
                                    <button type='submit' class='btn btn-xs btn-danger' 
                                            style='padding:4px 8px; font-size:11px;'>
                                        <i class='fas fa-trash'></i>
                                    </button>
                                </form>";
                    }
                    
                    $out .= "</div>";
                }
            }

            return $out . "</div>";
        };

        // Render tiap kategori dengan accept type masing-masing
        $html .= $renderKategori(
            "<i class='fas fa-clipboard-check'></i>", 
            "Absensi", 
            $absensi,
            "Absensi",
            ".pdf,.doc,.docx,.xls,.xlsx",
            $model->id
        );
        
        $html .= $renderKategori(
            "<i class='fas fa-camera'></i>", 
            "Foto/Video", 
            $fotoVideo,
            "Foto/Video",
            "image/*,video/*",
            $model->id
        );
        
        $html .= $renderKategori(
            "<i class='fas fa-file-alt'></i>", 
            "Notulensi", 
            $notulensi,
            "Notulensi",
            ".pdf,.doc,.docx",
            $model->id
        );

        return $html . '</div>';
    },
    'headerOptions' => [
        'style' => 'min-width: 220px; text-align:center; background-color:#285430; color:white; vertical-align:middle; font-weight:600; ' . $headerBorder
    ],
    'contentOptions' => [
        'style' => 'text-align:left; vertical-align:top; padding:12px; background:#fafafa; ' . $cellBorder
    ]
],

    // Aksi (kolom terakhir tanpa border kanan)
    [
        'class' => 'kartik\grid\ActionColumn',
        'header' => 'Aksi',
        'headerOptions' => ['style' => 'min-width: 150px; text-align: center; background-color: #285430; color: white; font-weight: 600; vertical-align: middle;'],
        'contentOptions' => ['style' => 'text-align: center; vertical-align: middle; padding: 12px;'],
        'template' => Helper::filterActionColumn('{view} {update} {delete}'),
        'urlCreator' => function ($action, $model, $key, $index) {
            return Url::to([$action, 'id' => $key]);
        },
        'buttons' => [
            'view' => function ($url, $model) {
                return Html::a(
                    '<i class="fas fa-eye"></i>',
                    $url,
                    [
                        'class' => 'btn btn-sm btn-info',
                        'role' => 'modal-remote',
                        'title' => 'Lihat Ringkasan',
                        'data-toggle' => 'tooltip',
                        'style' => 'border-radius: 4px; margin: 2px; padding: 6px 10px;'
                    ]
                );
            },
            'update' => function ($url, $model) {
                return Html::a(
                    '<i class="fas fa-edit"></i>',
                    $url,
                    [
                        'class' => 'btn btn-sm btn-warning',
                        'role' => 'modal-remote',
                        'title' => 'Edit',
                        'data-toggle' => 'tooltip',
                        'style' => 'border-radius: 4px; margin: 2px; padding: 6px 10px;'
                    ]
                );
            },
            'delete' => function ($url, $model) {
                return Html::a(
                    '<i class="fas fa-trash"></i>',
                    $url,
                    [
                        'class' => 'btn btn-sm btn-danger',
                        'role' => 'modal-remote',
                        'title' => 'Hapus',
                        'data-toggle' => 'tooltip',
                        'data-request-method' => 'post',
                        'data-confirm-title' => 'Konfirmasi',
                        'data-confirm-message' => 'Apakah Anda yakin ingin menghapus data ini?',
                        'style' => 'border-radius: 4px; margin: 2px; padding: 6px 10px;'
                    ]
                );
            },
        ],
    ],
];