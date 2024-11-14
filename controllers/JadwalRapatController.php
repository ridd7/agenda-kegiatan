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
use yii\bootstrap4\Html;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Json;
use yii\web\Response;
use yii\web\UploadedFile;
use yii\data\ActiveDataProvider;

class JadwalRapatController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all JadwalRapat models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new JadwalRapatSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->sort->defaultOrder = ['created_at' => SORT_DESC];
        $model = JadwalRapat::find()->where(['<=', 'waktu_selesai', strtotime(date("Y-m-d H:i"))])->andWhere(['status' => 3])->all();
        foreach ($model as $models) {
            $models->status = 4;
            $models->save();
        }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single JadwalRapat model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Jadwal Penggunaan Ruang Rapat #" . $id,
                'content' => $this->renderAjax('view', [
                    'model' => $this->findModel($id),
                ]),
                'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"])
            ];
        } else {
            return $this->render('view', [
                'model' => $this->findModel($id),
            ]);
        }
    }

    /**
     * Creates a new JadwalRapat model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */

    public function actionUbahStatus($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {
                return [
                    'title' => "Status Ruang Rapat",
                    'content' => $this->renderAjax('status', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button("Close", ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button("Submit", ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            } else if ($model->load($request->post())) {
                $model->save();
            }
            return [
                'forceReload' => '#crud-datatable-pjax',
                'title' => "Update Status",
                'content' => 'Status Berhasil Diubah <i class="fa fa-check text-success"></i>',
                'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"])
            ];
        }
    }

    public function actionCheckTime()
    {
        $waktu_mulai = $this->request->post('waktu_mulai');
        $waktu_selesai = $this->request->post('waktu_selesai');
        $tempat = $this->request->post('tempat');
        $tempat = JadwalRapatTempat::findOne(['nama_tempat' => $tempat]);

        if (JadwalRapat::find()->where(['between', 'waktu_mulai', strtotime($waktu_mulai), strtotime($waktu_selesai)])->andWhere(['status' => 3])->andWhere(['id_tempat' => $tempat->id])->count() > 0 || JadwalRapat::find()->where(['between', 'waktu_selesai', strtotime($waktu_mulai), strtotime($waktu_selesai)])->andWhere(['status' => 3])->andWhere(['id_tempat' => $tempat->id])->count() > 0) {
            return $this->asJson([
                'status' => true
            ]);
        } else if (JadwalRapat::find()->where(['between', 'waktu_mulai', strtotime($waktu_mulai), strtotime($waktu_selesai)])->andWhere(['status' => 1])->andWhere(['id_tempat' => $tempat->id])->count() > 0 || JadwalRapat::find()->where(['between', 'waktu_selesai', strtotime($waktu_mulai), strtotime($waktu_selesai)])->andWhere(['status' => 1])->andWhere(['id_tempat' => $tempat->id])->count() > 0) {
            return $this->asJson([
                'status' => true
            ]);
        } else if (JadwalRapat::find()->where(['between', 'waktu_mulai', strtotime($waktu_mulai), strtotime($waktu_selesai)])->andWhere(['status' => 4])->andWhere(['id_tempat' => $tempat->id])->count() > 0 || JadwalRapat::find()->where(['between', 'waktu_selesai', strtotime($waktu_mulai), strtotime($waktu_selesai)])->andWhere(['status' => 4])->andWhere(['id_tempat' => $tempat->id])->count() > 0) {
            return $this->asJson([
                'status' => true
            ]);
        } else {
            return $this->asJson([
                'status' => false
            ]);
        }
    }

    public function actionCreate()
    {
        $request = Yii::$app->request;
        $model = new JadwalRapat();
        $tempat_rapat = new JadwalRapatTempat();
        $sub_unit = Yii::$app->manajemen->getIDSKPD();

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {

                return [
                    'title' => "Jadwalkan Ruang Rapat",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                        'tempat_rapat' => $tempat_rapat,
                    ]),
                    'footer' => Html::button("Close", ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button("Submit", ['class' => 'btn btn-primary', 'id' => 'tambah-form', 'type' => "submit"])
                ];
            } else if ($model->load($request->post()) && $tempat_rapat->load($request->post())) {

                $model->waktu_mulai = strtotime($model->waktu_mulai);
                $model->waktu_selesai = strtotime($model->waktu_selesai);
                $model->status = 1;
                $model->id_sub_unit = $sub_unit;
                $tempat = JadwalRapatTempat::findOne(['nama_tempat' => $tempat_rapat->nama_tempat]);
                $model->id_tempat = $tempat->id;
                $model->save();
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Data",
                    'content' => 'Data Berhasil Disimpan <i class="fa fa-check text-success"></i>',
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'id' => 'tambah-form', 'data-dismiss' => "modal"])
                ];
            }
        }
    }

    /**
     * Updates an existing JadwalRapat model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        $model->waktu_mulai = date('d-m-Y H:i', $model->waktu_mulai);
        $model->waktu_selesai = date('d-m-Y H:i', $model->waktu_selesai);
        $tempat_rapat = JadwalRapatTempat::findOne(['id' => $model->id_tempat]);
        if ($request->isAjax) {

            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'tabindex' => false,
                    'title' => Yii::t('yii2-ajaxcrud', 'Update') . " Jadwal Rapat #" . $id,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                        'tempat_rapat' => $tempat_rapat,
                    ]),
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button(Yii::t('yii2-ajaxcrud', 'Save'), ['class' => 'btn btn-primary', 'id' => 'tambah-form', 'type' => "submit"])
                ];
            } else if ($model->load($request->post()) && $tempat_rapat->load($request->post())) {
                $model->waktu_mulai = strtotime($model->waktu_mulai);
                $model->waktu_selesai = strtotime($model->waktu_selesai);
                $model->status = 1;
                $tempat = JadwalRapatTempat::findOne(['nama_tempat' => $tempat_rapat->nama_tempat]);
                $model->id_tempat = $tempat->id;
                if ($model->save()) {
                    $model2 = AgendaKegiatan::findOne(['id_jadwal' => $model->id]);
                    $model2->nama_rapat = $model->nama_rapat;
                    $model2->tgl_kegiatan = $model->waktu_mulai;
                    $model2->save();
                }

                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Data",
                    'content' => 'Data Berhasil Disimpan <i class="fa fa-check text-success"></i>',
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"])
                ];
            } else {
                return [
                    'title' => Yii::t('yii2-ajaxcrud', 'Update') . " AgendaKegiatan #" . $id,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                        'tempat_rapat' => $tempat_rapat,

                    ]),
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button(Yii::t('yii2-ajaxcrud', 'Save'), ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            }
        } else {
            /*
            *   Process for non-ajax request
            */
            if ($model->load($request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('update', [
                    'model' => $model,
                    'tempat_rapat' => $tempat_rapat,
                ]);
            }
        }
    }

    public function actionUpload($id)
    {
        $request = Yii::$app->request;
        $model_makanan = new \yii\base\DynamicModel(['makanan', 'harga', 'sumber_dana']);
        $model_makanan->addRule(['makanan', 'sumber_dana', 'harga'], 'required');
        $model_makanan->addRule(['harga'], 'integer');
        $file_absensi = new \yii\base\DynamicModel(['file_absensi']);
        $file_video = new \yii\base\DynamicModel(['file_video']);
        $file_notulensi = new \yii\base\DynamicModel(['file_notulensi']);
        $file_hasil_rapat = new \yii\base\DynamicModel(['file_hasil_rapat']);
        $file_absensi->addRule(['file_absensi'], 'safe');
        $file_video->addRule(['file_video'], 'safe');
        $file_notulensi->addRule(['file_notulensi'], 'safe');
        $file_hasil_rapat->addRule(['file_hasil_rapat'], 'safe');

        $old_makanan = JadwalRapatKonsumsi::findOne(['id_rapat' => $id]);
        if (!$old_makanan) {
            $old_makanan = new JadwalRapatKonsumsi();
        }

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {
                return [
                    'title' => "Informasi Tambahan",
                    'content' => $this->renderAjax('upload', [
                        'model_makanan' => $model_makanan,
                        'old_makanan' => $old_makanan,
                        'id' => $id,
                        'file_absensi' => $file_absensi,
                        'file_video' => $file_video,
                        'file_notulensi' => $file_notulensi,
                        'file_hasil_rapat' => $file_hasil_rapat
                    ]),
                    'footer' => Html::button("Close", ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button("Simpan", ['class' => 'btn btn-primary', 'id' => 'tambah-form', 'type' => "submit"])
                ];
            } else if ($model_makanan->load($request->post())  && $file_absensi->load($request->post()) && $file_video->load($request->post()) && $file_notulensi->load($request->post()) && $file_hasil_rapat->load($request->post())) {
                if (empty($model_makanan->makanan)) {

                    Yii::$app->session->setFlash(Alert::TYPE_ERROR, [
                        'title' => 'Gagal',
                        'text' => 'Konsumsi Ruang Rapat Tidak Boleh Kosong',
                    ]);
                    return [
                        'title' => "Informasi Tambahan",
                        'content' => $this->renderAjax('upload', [
                            'model_makanan' => $model_makanan,
                            'old_makanan' => $old_makanan,
                            'id' => $id,
                            'file_absensi' => $file_absensi,
                            'file_video' => $file_video,
                            'file_notulensi' => $file_notulensi,
                            'file_hasil_rapat' => $file_hasil_rapat
                        ]),
                        'footer' => Html::button("Close", ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                            Html::button("Simpan", ['class' => 'btn btn-primary', 'id' => 'tambah-form', 'type' => "submit"])
                    ];
                } else {
                    $modelk = JadwalRapatKonsumsi::find()->where(['id_rapat' => $id])->all();
                    if ($file_absensi) {
                        $file_absen = UploadedFile::getInstances($file_absensi, 'file_absensi');
                        foreach ($file_absen as $file_absen_) {
                            $file_mime_type = [$file_absen_->type];
                            $file_extension = ['.' . $file_absen_->extension];
                            $field = ["jadwal_rapat_id" => $id];
                            Yii::$app->saveFile->saveFile($file_absen_, $file_mime_type, $file_extension, $field,  'Berkas Absensi', 'JadwalRapatFile', 'FileAgenda', Yii::$app->manajemen->getNamaSKPD() . '/');
                        }
                    }
                    if ($file_video) {
                        $file_vid = UploadedFile::getInstances($file_video, 'file_video');
                        foreach ($file_vid as $file_vid_) {
                            $file_mime_type = [$file_vid_->type];
                            $file_extension = ['.' . $file_vid_->extension];
                            $field = ["jadwal_rapat_id" => $id];
                            Yii::$app->saveFile->saveFile($file_vid_, $file_mime_type, $file_extension, $field, 'File Video Rapat', 'JadwalRapatFile', 'FileAgenda', Yii::$app->manajemen->getNamaSKPD() . '/');
                        }
                    }

                    if ($file_notulensi) {
                        $file_notu = UploadedFile::getInstances($file_notulensi, 'file_notulensi');
                        foreach ($file_notu as $file_notu_) {
                            $file_mime_type = [$file_notu_->type];
                            $file_extension = ['.' . $file_notu_->extension];
                            $field = ["jadwal_rapat_id" => $id];
                            Yii::$app->saveFile->saveFile($file_notu_, $file_mime_type, $file_extension, $field, 'Berkas Notulensi', 'JadwalRapatFile', 'FileAgenda', Yii::$app->manajemen->getNamaSKPD() . '/');
                        }
                    }
                    if ($file_hasil_rapat) {
                        $file_rapat = UploadedFile::getInstances($file_hasil_rapat, 'file_hasil_rapat');
                        foreach ($file_rapat as $file_rapat_) {
                            $file_mime_type = [$file_rapat_->type];
                            $file_extension = ['.' . $file_rapat_->extension];
                            $field = ["jadwal_rapat_id" => $id];
                            Yii::$app->saveFile->saveFile($file_rapat_, $file_mime_type, $file_extension, $field, 'Deskripsi Hasil Rapat', 'JadwalRapatFile', 'FileAgenda', Yii::$app->manajemen->getNamaSKPD() . '/');
                        }
                    }
                    if ($modelk) {
                        foreach ($modelk as $modelk) {
                            $modelk->delete();
                        }
                    }
                    if (is_array($model_makanan->makanan)) {
                        for ($i = 0; $i < count($model_makanan->makanan); $i++) {
                            $model_makanans = new JadwalRapatKonsumsi();
                            $model_makanans->id_rapat = $id;
                            $model_makanans->nama_makanan = $model_makanan->makanan[$i];
                            $model_makanans->harga_satuan = str_replace(',', '', $model_makanan->harga[$i]);
                            $model_makanans->sumber_dana = $model_makanan->sumber_dana;
                            $model_makanans->save();
                        }
                    } else {
                        $model_makanans = new JadwalRapatKonsumsi();
                        $model_makanans->id_rapat = $id;
                        $model_makanans->nama_makanan = $model_makanan->makanan;
                        $model_makanans->harga_satuan = $model_makanan->harga;
                        $model_makanans->sumber_dana = $model_makanan->sumber_dana;
                        $model_makanans->save();
                    }


                    return [
                        'forceReload' => '#crud-datatable-pjax',
                        'title' => "Berhasil",
                        'content' => 'Data Berhasil Disimpan <i class="fa fa-check text-success"></i>',
                        'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"])
                    ];
                }
            }
        }
    }

    /**
     * Deletes an existing JadwalRapat model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */

    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        $file = JadwalRapatFile::find()->where(['jadwal_rapat_id' => $id])->all();
        if ($file) {
            foreach ($file as $file) {
                Yii::$app->FileAgenda->delete(Yii::$app->manajemen->getNamaSKPD() . '/' . $file->nama_file);
            }
        }
        JadwalRapatKonsumsi::deleteAll(['id_rapat' => $id]);
        JadwalRapatFile::deleteAll(['jadwal_rapat_id' => $id]);

        $this->findModel($id)->delete();
        if ($request->isAjax) {
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'forceClose' => true,
                'title' => "Data",
                'content' => 'Data Berhasil Dihapus <i class="fa fa-check text-success"></i>',
                'forceReload' => '#crud-datatable-pjax'
            ];
        } else {
            /*
            *   Process for non-ajax request
            */
            return $this->redirect(['index']);
        }
    }

    public function actionLihatFile($id)
    {
        $searchModel = new JadwalRapatSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        $request = Yii::$app->request;
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "File Rapat",
                'content' => $this->renderAjax('file', [
                    'provider' => $dataProvider,
                ]),
                'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"])
            ];
        } else {
            return $this->render('file', [
                'provider' => $dataProvider,
            ]);
        }
    }

    /**
     * Finds the JadwalRapat model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return JadwalRapat the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = JadwalRapat::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionHapusBerkasAjax()
    {
        if (isset($_POST['key'])) {
            $id = $_POST['key'];
            if ($id != null) {
                $file = JadwalRapatFile::findOne(['id' => $id]);
                if ($file) {
                    Yii::$app->FileAgenda->delete(Yii::$app->manajemen->getNamaSKPD() . '/' . $file->nama_file);
                    $file->delete();
                }
                return Json::encode(['message' => 'Berkas berhasil dihapus.']);
            }
        }
    }
}
