<?php

namespace app\controllers;

use app\models\AgendaKegiatan;
use app\models\JadwalRapat;
use app\models\JadwalRapatFile;
use app\models\JadwalRapatSearch;
use app\models\JadwalRapatTempat;
use app\models\JadwalRapatKonsumsi;
use dominus77\sweetalert2\Alert;
use Yii;
use yii\base\DynamicModel;
use yii\helpers\Html;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Json;
use yii\web\Response;
use yii\web\UploadedFile;
use yii\data\ActiveDataProvider;
use yii\db\Expression;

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

        // Rapat selesai otomatis → ubah status ke 4
        $done = JadwalRapat::find()
            ->where(['<=', 'waktu_selesai', strtotime(date("Y-m-d H:i"))])
            ->andWhere(['status' => 3])
            ->all();

        foreach ($done as $d) {
            $d->status = 4;
            $d->save(false);
        }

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
                'footer' => Html::button('Close', ['class' => 'btn btn-default', 'data-dismiss' => "modal"])
            ];
        }

        return $this->render('view', [
            'model' => $model,
            'konsumsi' => $konsumsi,
            'files' => $files
        ]);
    }

    /* ======================= UPDATE RAPAT ============================== */
    
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {
                return [
                    'title' => "Edit Jadwal Rapat",
                    'content' => $this->renderAjax('update', ['model' => $model]),
                    'footer' => Html::button('Close', ['class' => 'btn btn-default', 'data-dismiss' => "modal"]) .
                               Html::button('Simpan', ['class' => 'btn btn-primary', 'type' => 'submit'])
                ];
            }

            if ($model->load($request->post()) && $model->save()) {
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Berhasil",
                    'content' => 'Jadwal rapat berhasil diupdate.',
                    'footer' => Html::button('Close', ['class' => 'btn btn-default', 'data-dismiss' => "modal"])
                ];
            }

            return [
                'title' => "Edit Jadwal Rapat",
                'content' => $this->renderAjax('update', ['model' => $model]),
                'footer' => Html::button('Close', ['class' => 'btn btn-default', 'data-dismiss' => "modal"]) .
                           Html::button('Simpan', ['class' => 'btn btn-primary', 'type' => 'submit'])
            ];
        }

        if ($model->load($request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Jadwal rapat berhasil diupdate.');
            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    /* ======================= UPLOAD FILE PENDUKUNG (ALIAS untuk actionUploadHasil) ============================== */
    
    public function actionUpload($id)
    {
        // Redirect ke actionUploadHasil untuk backward compatibility
        return $this->actionUploadHasil($id);
    }

    /* ======================= UBAH STATUS RAPAT ============================== */
    
    public function actionUbahStatus($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {
                return [
                    'title' => "Ubah Status Rapat",
                    'content' => $this->renderAjax('ubah_status', ['model' => $model]),
                    'footer' => Html::button('Close', ['class' => 'btn btn-default', 'data-dismiss' => "modal"]) .
                               Html::button('Simpan', ['class' => 'btn btn-primary', 'type' => 'submit'])
                ];
            }

            if ($model->load($request->post()) && $model->save()) {
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Berhasil",
                    'content' => 'Status rapat berhasil diubah.',
                    'footer' => Html::button('Close', ['class' => 'btn btn-default', 'data-dismiss' => "modal"])
                ];
            }
        }

        if ($model->load($request->post()) && $model->save()) {
            Yii::$app->session->setFlash('success', 'Status rapat berhasil diubah.');
            return $this->redirect(['index']);
        }

        return $this->render('ubah_status', ['model' => $model]);
    }

    /* ======================= INPUT KONSUMSI ============================== */

    public function actionKonsumsi($id)
    {
        $request = Yii::$app->request;
        $model = JadwalRapat::findOne($id);
        $konsumsi = JadwalRapatKonsumsi::findAll(['id_rapat' => $id]) ?: [];

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {
                return [
                    'title' => "Input Konsumsi Rapat",
                    'content' => $this->renderAjax('konsumsi_form', [
                        'model' => $model,
                        'konsumsi' => $konsumsi
                    ]),
                    'footer' => Html::button("Close", ['class' => 'btn btn-default', 'data-dismiss' => "modal"]) .
                        Html::submitButton("Simpan", ['class' => 'btn btn-primary'])
                ];
            }

            if ($request->isPost) {
                JadwalRapatKonsumsi::deleteAll(['id_rapat' => $id]);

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
                    'content' => 'Konsumsi berhasil disimpan.',
                    'footer' => Html::button('Close', ['class' => 'btn btn-default', 'data-dismiss' => "modal"])
                ];
            }
        }
    }

    /* ======================= UPLOAD HASIL RAPAT ============================== */

    public function actionUploadHasil($id)
    {
        $request = Yii::$app->request;
        $model = JadwalRapat::findOne($id);
        if (!$model) {
            throw new NotFoundHttpException('Jadwal rapat tidak ditemukan.');
        }

        // 4 dynamic models utk form file input
        $file_absensi    = new DynamicModel(['file_absensi']);
        $file_video      = new DynamicModel(['file_video']);
        $file_notulensi  = new DynamicModel(['file_notulensi']);
        $file_hasil_rapat= new DynamicModel(['file_hasil_rapat']);

        $file_absensi->addRule('file_absensi', 'file', [
            'skipOnEmpty' => true, 'maxFiles' => 20,
            'extensions' => ['pdf','doc','docx','xls','xlsx']
        ]);
        $file_video->addRule('file_video', 'file', [
            'skipOnEmpty' => true, 'maxFiles' => 20,
            'extensions' => ['mp4','mov','avi','mkv']
        ]);
        $file_notulensi->addRule('file_notulensi', 'file', [
            'skipOnEmpty' => true, 'maxFiles' => 20,
            'extensions' => ['pdf','doc','docx']
        ]);
        $file_hasil_rapat->addRule('file_hasil_rapat', 'file', [
            'skipOnEmpty' => true, 'maxFiles' => 20,
            'extensions' => ['pdf','doc','docx']
        ]);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {
                return [
                    'title' => "Upload File & Deskripsi Hasil Rapat",
                    'content' => $this->renderAjax('upload_hasil_form', [
                        'model' => $model,
                        'file_absensi' => $file_absensi,
                        'file_video' => $file_video,
                        'file_notulensi' => $file_notulensi,
                        'file_hasil_rapat' => $file_hasil_rapat,
                    ]),
                    'footer' => Html::button("Close", ['class' => 'btn btn-default', 'data-dismiss' => "modal"]) .
                                Html::submitButton("Upload", ['class' => 'btn btn-primary'])
                ];
            }

            // POST
            $model->load($request->post());
            // simpan deskripsi jika ada
            if (isset($model->deskripsi_hasil_rapat)) {
                $model->save(false);
            }

            // Ambil berkas dari masing2 dynamic model
            $absensiFiles   = UploadedFile::getInstances($file_absensi, 'file_absensi');
            $videoFiles     = UploadedFile::getInstances($file_video, 'file_video');
            $notulensiFiles = UploadedFile::getInstances($file_notulensi, 'file_notulensi');
            $hasilFiles     = UploadedFile::getInstances($file_hasil_rapat, 'file_hasil_rapat');

            // Simpan file sesuai label
            foreach ($absensiFiles as $f) {
                Yii::$app->saveFile->saveFile(
                    $f, [$f->type], ['.' . $f->extension],
                    ['jadwal_rapat_id' => $id], 'Berkas Absensi',
                    'JadwalRapatFile', 'FileAgenda', Yii::$app->manajemen->getNamaSKPD() . '/'
                );
            }
            foreach ($videoFiles as $f) {
                Yii::$app->saveFile->saveFile(
                    $f, [$f->type], ['.' . $f->extension],
                    ['jadwal_rapat_id' => $id], 'File Video Rapat',
                    'JadwalRapatFile', 'FileAgenda', Yii::$app->manajemen->getNamaSKPD() . '/'
                );
            }
            foreach ($notulensiFiles as $f) {
                Yii::$app->saveFile->saveFile(
                    $f, [$f->type], ['.' . $f->extension],
                    ['jadwal_rapat_id' => $id], 'Berkas Notulensi',
                    'JadwalRapatFile', 'FileAgenda', Yii::$app->manajemen->getNamaSKPD() . '/'
                );
            }
            foreach ($hasilFiles as $f) {
                Yii::$app->saveFile->saveFile(
                    $f, [$f->type], ['.' . $f->extension],
                    ['jadwal_rapat_id' => $id], 'Deskripsi Hasil Rapat',
                    'JadwalRapatFile', 'FileAgenda', Yii::$app->manajemen->getNamaSKPD() . '/'
                );
            }

            return [
                'forceReload' => '#crud-datatable-pjax',
                'title' => "Berhasil",
                'content' => 'Hasil rapat berhasil diupload.',
                'footer' => Html::button('Close', ['class' => 'btn btn-default', 'data-dismiss' => "modal"])
            ];
        }

        // Non-ajax (opsional)
        return $this->render('upload_hasil_form', [
            'model' => $model,
            'file_absensi' => $file_absensi,
            'file_video' => $file_video,
            'file_notulensi' => $file_notulensi,
            'file_hasil_rapat' => $file_hasil_rapat,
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