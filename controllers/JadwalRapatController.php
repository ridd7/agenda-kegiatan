<?php

namespace app\controllers;

use app\models\JadwalRapat;
use app\models\JadwalRapatFile;
use app\models\JadwalRapatSearch;
use app\models\JadwalRapatTempat;
use app\models\JadwalRapatKonsumsi;
use Yii;
use yii\bootstrap4\Html;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\Json;
use yii\web\Response;
use yii\web\UploadedFile;

/**
 * JadwalRapatController implements the CRUD actions for JadwalRapat model.
 */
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
                'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"])];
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
                    'title' => "Sewa Rapat",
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

        if (JadwalRapat::find()->where(['between', 'waktu_mulai', strtotime($waktu_mulai), strtotime($waktu_selesai)])->andWhere(['status' => 2])->andWhere(['id_tempat' => $tempat->id])->count() > 0 || JadwalRapat::find()->where(['between', 'waktu_selesai', strtotime($waktu_mulai), strtotime($waktu_selesai)])->andWhere(['status' => 2])->andWhere(['id_tempat' => $tempat->id])->count() > 0) {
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
        $model_makanan = new \yii\base\DynamicModel(['makanan', 'harga']);
        $model_makanan->addRule(['makanan'], 'safe');
        $model_makanan->addRule(['harga'], 'integer');
        $model = new JadwalRapat();
        $tempat_rapat = new JadwalRapatTempat();
        $file_rapat = new JadwalRapatFile();

        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {
                return [
                    'title' => "Sewa Rapat",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                        'tempat_rapat' => $tempat_rapat,
                        'model_makanan' => $model_makanan,
                        'file_rapat' => $file_rapat,
                    ]),
                    'footer' => Html::button("Close", ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button("Submit", ['class' => 'btn btn-primary', 'id' => 'tambah-form', 'type' => "submit"])
                ];
            } else if ($model_makanan->load($request->post()) && $model->load($request->post()) && $tempat_rapat->load($request->post()) && $file_rapat->load($request->post())) {

                $model->waktu_mulai = strtotime($model->waktu_mulai);
                $model->waktu_selesai = strtotime($model->waktu_selesai);
                $model->status = 1;
                $tempat = JadwalRapatTempat::findOne(['nama_tempat' => $tempat_rapat->nama_tempat]);
                $model->id_tempat = $tempat->id;
                if ($model->save()) {
                    $rapat_id = $model->id;
                    if (is_array($model_makanan->makanan)) {
                        for ($i = 0; $i < count($model_makanan->makanan); $i++) {
                            $model_makanans = new JadwalRapatKonsumsi();
                            $model_makanans->id_rapat = $rapat_id;
                            $model_makanans->nama_makanan = $model_makanan->makanan[$i];
                            $model_makanans->harga_satuan = str_replace(',', '', $model_makanan->harga[$i]);
                            $model_makanans->save();
                        }
                    } else {
                        $model_makanans = new JadwalRapatKonsumsi();
                        $model_makanans->id_rapat = $rapat_id;
                        $model_makanans->nama_makanan = $model_makanan->makanan;
                        $model_makanans->harga_satuan = $model_makanan->harga;
                        $model_makanans->save();
                    }
                    
                    if($file_rapat){
                        $file = UploadedFile::getInstances($file_rapat, 'nama_file_asli');
                        foreach ($file as $files) {
                        $model_files = new JadwalRapatFile();
                        $eks = $files->extension;
                        $nama_file_asli = Yii::$app->getSecurity()->generateRandomString(32);
                        $files->saveAs('@app/web/uploads/' . $nama_file_asli . '.' . $eks);
                        $model_files->nama_file = $nama_file_asli . '.' . $eks;
                        $model_files->jadwal_rapat_id = $model->id;
                        $model_files->mime_type = $files->type;
                        $model_files->nama_file_asli = $files->name;
                        $model_files->save();
                    }
                    }
                    return [
                        'forceReload' => '#crud-datatable-pjax',
                        'title' => "Data",
                        'content' => 'Data Berhasil Disimpan <i class="fa fa-check text-success"></i>',
                        'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"])
                    ];
                }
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
        $model_makanan = new \yii\base\DynamicModel(['makanan', 'harga']);
        $model_makanan->addRule(['makanan'], 'safe');
        $model_makanan->addRule(['harga'], 'integer');
        $model->waktu_selesai = date('d-m-Y H:i', $model->waktu_selesai);
        $tempat_rapat = JadwalRapatTempat::findOne(['id' => $model->id_tempat]);
        $file_rapat = JadwalRapatFile::find()->where(['jadwal_rapat_id' => $model->id])->all();
        var_dump($file_rapat);
        die;

        if ($request->isAjax) {
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => Yii::t('yii2-ajaxcrud', 'Update') . " Jadwal Rapat #" . $id,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                        'tempat_rapat' => $tempat_rapat,
                        'model_makanan' => $model_makanan,
                        'file_rapat' => $file_rapat
                    ]),
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button(Yii::t('yii2-ajaxcrud', 'Save'), ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            } else if ($model->load($request->post()) && $tempat_rapat->load($request->post())  && $model_makanan->load($request->post()) && JadwalRapatFile::loadMultiple($file_rapat,$this->request->post()) ) {
                $model->waktu_mulai = strtotime($model->waktu_mulai);
                $model->waktu_selesai = strtotime($model->waktu_selesai);
                $model->status = 1;
                $tempat = JadwalRapatTempat::findOne(['nama_tempat' => $tempat_rapat->nama_tempat]);
                $model->id_tempat = $tempat->id;
                if ($model->save()) {
                    $rapat_id = $model->id;
                    $modelk = JadwalRapatKonsumsi::find()->where(['id_rapat' => $rapat_id])->all();
                    foreach ($modelk as $modelk) {
                        $modelk->delete();
                    }
                    $modelk->delete();
                    if (is_array($model_makanan->makanan)) {
                        for ($i = 0; $i < count($model_makanan->makanan); $i++) {
                            $model_makanans = new JadwalRapatKonsumsi();
                            $model_makanans->id_rapat = $rapat_id;
                            $model_makanans->nama_makanan = $model_makanan->makanan[$i];
                            $model_makanans->harga_satuan = str_replace(',', '', $model_makanan->harga[$i]);
                            $model_makanans->save();
                        }
                    } else {
                        $model_makanans = new JadwalRapatKonsumsi();
                        $model_makanans->id_rapat = $rapat_id;
                        $model_makanans->nama_makanan = $model_makanan->makanan;
                        $model_makanans->harga_satuan = $model_makanan->harga;
                        $model_makanans->save();
                    }

                    if($file_rapat){

                    }



                    return [
                        'forceReload' => '#crud-datatable-pjax',
                        'title' => "Data",
                        'content' => 'Data Berhasil Disimpan <i class="fa fa-check text-success"></i>',
                        'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"])
                    ];
                }
            } else {
                return [
                    'title' => Yii::t('yii2-ajaxcrud', 'Update') . " AgendaKegiatan #" . $id,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                        'tempat_rapat' => $tempat_rapat,
                        'model_makanan' => $model_makanan,
                        'file_rapat' => $file_rapat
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
                    'model_makanan' => $model_makanan,
                    'file_rapat' => $file_rapat
                ]);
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

    public function actionUploadFile($id)
    {
        $model = JadwalRapatFile::find()->where(['jadwal_rapat_id' => $id])->all();
        var_dump($model);
        die;
        if (!$model) {
            $model = new JadwalRapatFile();
        }
        $request = Yii::$app->request;

        if ($request->isAjax) {
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => 'Upload File',
                    'content' => $this->renderAjax('upload', [
                        'model' => $model,
                    ]),
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button(Yii::t('yii2-ajaxcrud', 'Save'), ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            } else if ($this->request->isPost) {
                if(JadwalRapatFile::loadMultiple($model,$this->request->post())){
                    $file = UploadedFile::getInstances($model, 'nama_file_asli');
                    foreach ($file as $files) {
                        $model_files = new JadwalRapatFile();
                        $eks = $files->extension;
                        $nama_file_asli = Yii::$app->getSecurity()->generateRandomString(32);
                        $files->saveAs('@app/web/uploads/' . $nama_file_asli . '.' . $eks);
                        $model_files->nama_file = $nama_file_asli . '.' . $eks;
                        $model_files->jadwal_rapat_id = $id;
                        $model_files->mime_type = $files->type;
                        $model_files->nama_file_asli = $files->name;
                        $model_files->save();
                    }
                    return [
                        'forceReload' => '#crud-datatable-pjax',
                        'title' => "Berhasil Menyimpan",
                        'content' => 'File Berhasil Diupload <i class="fa fa-check text-success"></i>',
                        'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                            Html::button(Yii::t('yii2-ajaxcrud', 'Update'), ['class' => 'btn btn-primary', 'type' => "submit"])
                    ];
                }else{
                    $file = UploadedFile::getInstances($model, 'nama_file_asli');
                    foreach ($file as $files) {
                        $model_files = new JadwalRapatFile();
                        $eks = $files->extension;
                        $nama_file_asli = Yii::$app->getSecurity()->generateRandomString(32);
                        $files->saveAs('@app/web/uploads/' . $nama_file_asli . '.' . $eks);
                        $model_files->nama_file = $nama_file_asli . '.' . $eks;
                        $model_files->jadwal_rapat_id = $id;
                        $model_files->mime_type = $files->type;
                        $model_files->nama_file_asli = $files->name;
                        $model_files->save();
                }
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Berhasil Menyimpan",
                    'content' => 'File Berhasil Diupload <i class="fa fa-check text-success"></i>',
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button(Yii::t('yii2-ajaxcrud', 'Update'), ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            }
            } else {
                return [
                    'title' => Yii::t('yii2-ajaxcrud', 'Update') . " AgendaKegiatan #" . $id,
                    'content' => $this->renderAjax('upload', [
                        'model' => $model,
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
                return $this->render('upload', [
                    'model' => $model,
                ]);
            }
        }
    }

    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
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
                    $path = Yii::getAlias('@app/web/uploads/' . $file->nama_file);
                    unlink($path);
                    $file->delete();
                    return Json::encode(['message' => 'Berkas berhasil dihapus.']);
                }
            }
        }
    }

}
