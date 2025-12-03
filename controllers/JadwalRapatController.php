<?php

namespace app\controllers;

use app\models\JadwalRapat;
use app\models\JadwalRapatFile;
use app\models\JadwalRapatSearch;
use app\models\JadwalRapatTempat;
use app\models\JadwalRapatKonsumsi;
use Yii;
use yii\helpers\Html;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;

class JadwalRapatController extends Controller
{
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $searchModel = new JadwalRapatSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->sort->defaultOrder = ['created_at' => SORT_DESC];

        return $this->render('index', compact('searchModel', 'dataProvider'));
    }

    /* ======================= VIEW DETAIL RAPAT ============================== */
    
    public function actionView($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        
        // Get konsumsi data
        $konsumsi = JadwalRapatKonsumsi::find()
            ->where(['id_rapat' => $id])
            ->all();
        
        // Get files
        $files = JadwalRapatFile::find()
            ->where(['jadwal_rapat_id' => $id])
            ->all();

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Detail Rapat: " . $model->nama_rapat,
                'content' => $this->renderAjax('view', [
                    'model' => $model,
                    'konsumsi' => $konsumsi,
                    'files' => $files
                ]),
                'footer' => Html::button('Tutup', ['class' => 'btn btn-default', 'data-dismiss' => "modal"])
            ];
        }

        return $this->render('view', [
            'model' => $model,
            'konsumsi' => $konsumsi,
            'files' => $files
        ]);
    }

    /* ======================= UPDATE RAPAT (FIXED) ============================== */
    
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {
                return [
                    'title' => '<i class="fas fa-edit"></i> Edit Waktu Rapat',
                    'content' => $this->renderAjax('update', ['model' => $model]),
                    'footer' => Html::button('Tutup', ['class' => 'btn btn-default', 'data-dismiss' => "modal"]) .
                               Html::button('Simpan', ['class' => 'btn btn-primary', 'type' => 'submit'])
                ];
            }

            // Handle POST - konversi waktu dari format DD-MM-YYYY HH:ii ke timestamp
            $postData = $request->post();
            
            if (isset($postData['JadwalRapat']['waktu_mulai']) && !empty($postData['JadwalRapat']['waktu_mulai'])) {
                $waktuMulai = $postData['JadwalRapat']['waktu_mulai'];
                // Jika bukan timestamp, konversi
                if (!is_numeric($waktuMulai)) {
                    $model->waktu_mulai = strtotime(str_replace('-', '/', $waktuMulai));
                } else {
                    $model->waktu_mulai = (int)$waktuMulai;
                }
            }
            
            if (isset($postData['JadwalRapat']['waktu_selesai']) && !empty($postData['JadwalRapat']['waktu_selesai'])) {
                $waktuSelesai = $postData['JadwalRapat']['waktu_selesai'];
                if (!is_numeric($waktuSelesai)) {
                    $model->waktu_selesai = strtotime(str_replace('-', '/', $waktuSelesai));
                } else {
                    $model->waktu_selesai = (int)$waktuSelesai;
                }
            }

            if ($model->save()) {
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Berhasil",
                    'content' => '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Waktu rapat berhasil diupdate.</div>',
                    'footer' => Html::button('Tutup', ['class' => 'btn btn-default', 'data-dismiss' => "modal"])
                ];
            }

            return [
                'title' => '<i class="fas fa-edit"></i> Edit Waktu Rapat',
                'content' => $this->renderAjax('update', ['model' => $model]),
                'footer' => Html::button('Tutup', ['class' => 'btn btn-default', 'data-dismiss' => "modal"]) .
                           Html::button('Simpan', ['class' => 'btn btn-primary', 'type' => 'submit'])
            ];
        }

        // Non-ajax fallback
        if ($model->load($request->post())) {
            // Konversi waktu
            if (!is_numeric($model->waktu_mulai)) {
                $model->waktu_mulai = strtotime(str_replace('-', '/', $model->waktu_mulai));
            }
            if (!is_numeric($model->waktu_selesai)) {
                $model->waktu_selesai = strtotime(str_replace('-', '/', $model->waktu_selesai));
            }
            
            if ($model->save()) {
                Yii::$app->session->setFlash('success', 'Jadwal rapat berhasil diupdate.');
                return $this->redirect(['index']);
            }
        }

        return $this->render('update', ['model' => $model]);
    }

    /* ======================= INPUT KONSUMSI & PESERTA ============================== */

    public function actionKonsumsi($id)
    {
        $request = Yii::$app->request;
        $model = JadwalRapat::findOne($id);
        
        if (!$model) {
            throw new NotFoundHttpException('Jadwal rapat tidak ditemukan.');
        }
        
        $konsumsi = JadwalRapatKonsumsi::findAll(['id_rapat' => $id]) ?: [];

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {
                return [
                    'title' => '<i class="fas fa-utensils"></i> Input Peserta & Konsumsi',
                    'content' => $this->renderAjax('konsumsi_form', [
                        'model' => $model,
                        'konsumsi' => $konsumsi
                    ]),
                    'footer' => Html::button("Tutup", ['class' => 'btn btn-default', 'data-dismiss' => "modal"]) .
                        Html::submitButton("Simpan", ['class' => 'btn btn-primary'])
                ];
            }

            if ($request->isPost) {
                // Simpan jumlah peserta
                $jumlahPeserta = $request->post('jumlah_peserta');
                if ($jumlahPeserta) {
                    $model->jumlah_peserta = (int)$jumlahPeserta;
                    $model->save(false);
                }

                // Hapus konsumsi lama
                JadwalRapatKonsumsi::deleteAll(['id_rapat' => $id]);

                // Simpan konsumsi baru
                if ($request->post('makanan')) {
                    foreach ($request->post('makanan') as $i => $nama) {
                        $m = new JadwalRapatKonsumsi();
                        $m->id_rapat = $id;
                        $m->nama_makanan = $nama;
                        $m->harga_satuan = str_replace(',', '', $request->post('harga')[$i]);
                        $m->sumber_dana = $request->post('sumber_dana')[$i];
                        $m->save();
                    }
                }

                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Berhasil",
                    'content' => '<div class="alert alert-success"><i class="fas fa-check-circle"></i> Data peserta dan konsumsi berhasil disimpan.</div>',
                    'footer' => Html::button('Tutup', ['class' => 'btn btn-default', 'data-dismiss' => "modal"])
                ];
            }
        }

        // Non-ajax fallback
        return $this->render('konsumsi_form', [
            'model' => $model,
            'konsumsi' => $konsumsi
        ]);
    }

    /* ======================= DELETE DATA ============================== */

    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            
            JadwalRapatFile::deleteAll(['jadwal_rapat_id' => $id]);
            JadwalRapatKonsumsi::deleteAll(['id_rapat' => $id]);
            $this->findModel($id)->delete();

            return [
                'forceClose' => true,
                'forceReload' => '#crud-datatable-pjax'
            ];
        }

        JadwalRapatFile::deleteAll(['jadwal_rapat_id' => $id]);
        JadwalRapatKonsumsi::deleteAll(['id_rapat' => $id]);
        $this->findModel($id)->delete();

        Yii::$app->session->setFlash('success', 'Jadwal rapat berhasil dihapus.');
        return $this->redirect(['index']);
    }

    protected function findModel($id)
    {
        if (($model = JadwalRapat::findOne($id)) !== null) {
            return $model;
        }
        throw new NotFoundHttpException('Jadwal rapat tidak ditemukan.');
    }
}