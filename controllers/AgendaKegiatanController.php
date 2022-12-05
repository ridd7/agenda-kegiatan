<?php

namespace app\controllers;

use yii\web\UploadedFile;
use app\models\AgendaDisposisi;
use app\models\AgendaFile;
use Yii;
use app\models\AgendaKegiatan;
use app\models\AgendaKegiatanSearch;
use app\models\JadwalRapat;
use app\models\JadwalRapatFile;
use app\models\JadwalRapatKonsumsi;
use app\models\JadwalRapatTempat;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use \yii\web\Response;
use yii\helpers\Html;
use yii\helpers\Json;

/**
 * AgendaKegiatanController implements the CRUD actions for AgendaKegiatan model.
 */
class AgendaKegiatanController extends Controller
{
    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                    'bulkdelete' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all AgendaKegiatan models.
     * @return mixed
     */
    public function actionIndex()
    {
        $role = Yii::$app->manajemen->getPenugasan();
        $searchModel = new AgendaKegiatanSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'role' => $role
        ]);
    }


    /**
     * Displays a single AgendaKegiatan model.
     * @param integer $id
     * @return mixed
     */
    public function actionView($id)
    {
        $request = Yii::$app->request;
        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;
            return [
                'title' => "Agenda Kegiatan #" . $id,
                'content' => $this->renderAjax('view', [
                    'model' => $this->findModel($id),
                ]),
                'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                    Html::a(Yii::t('yii2-ajaxcrud', 'Update'), ['update', 'id' => $id], ['class' => 'btn btn-primary', 'role' => 'modal-remote'])
            ];
        } else {
            return $this->render('view', [
                'model' => $this->findModel($id),
            ]);
        }
    }

    /**
     * Creates a new AgendaKegiatan model.
     * For ajax request will return json object
     * and for non-ajax request if creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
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
        } else {
            return $this->asJson([
                'status' => false
            ]);
        }
    }

    public function actionUbah($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        $model2 = new JadwalRapat();
        $model_catatan = new \yii\base\DynamicModel(['catatan']);
        $model_catatan->addRule(['catatan'], 'safe');
        $model_makanan = new \yii\base\DynamicModel(['makanan', 'harga']);
        $model_makanan->addRule(['makanan'], 'safe');
        $model_makanan->addRule(['harga'], 'integer');
        $tempat_rapat = new JadwalRapatTempat();
        $file_rapat = new JadwalRapatFile();

        if ($request->isAjax) {
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => 'Gunakan Ruang Rapat',
                    'content' => $this->renderAjax('change', [
                        'model' => $model,
                        'model2' => $model2,
                        'tempat_rapat' => $tempat_rapat,
                        'model_makanan' => $model_makanan,
                        'model_catatan' => $model_catatan,
                        'file_rapat' => $file_rapat,
                    ]),
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button(Yii::t('yii2-ajaxcrud', 'Save'), ['class' => 'btn btn-primary', 'id' => 'tambah-form', 'type' => "submit"])
                ];
            } else if ($model->load($request->post()) && $model2->load($request->post()) && $tempat_rapat->load($request->post()) && $model_makanan->load($request->post()) && $file_rapat->load($request->post())) {
                $model2->nama_rapat = $model->nama_rapat;
                $model2->waktu_mulai = strtotime($model2->waktu_mulai);
                $model2->waktu_selesai = strtotime($model2->waktu_selesai);
                $model2->status = 1;
                $model2->id_kegiatan = $model->id;
                $tempat = JadwalRapatTempat::findOne(['nama_tempat' => $tempat_rapat->nama_tempat]);
                $model2->id_tempat = $tempat->id;
                if ($model2->save()) {
                    $rapat_id = $model2->id;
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
                    if ($file_rapat) {
                        $file = UploadedFile::getInstances($file_rapat, 'nama_file_asli');
                        foreach ($file as $files) {
                            $model_files = new JadwalRapatFile();
                            $eks = $files->extension;
                            $nama_file_asli = Yii::$app->getSecurity()->generateRandomString(32);
                            $files->saveAs('@app/web/uploads/' . $nama_file_asli . '.' . $eks);
                            $model_files->nama_file = $nama_file_asli . '.' . $eks;
                            $model_files->jadwal_rapat_id = $model2->id;
                            $model_files->mime_type = $files->type;
                            $model_files->nama_file_asli = $files->name;
                            $model_files->save();
                        }
                    }
                }
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => "Tersimpan",
                    'content' => 'Data Berhasil Disimpan <i class="fa fa-check text-success"></i>',
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"])
                ];
            } else {
                return [
                    'title' => 'Gunakan Ruang Rapat',
                    'content' => $this->renderAjax('change', [
                        'model' => $model,
                        'model2' => $model2,
                        'model_catatan' => $model_catatan,
                        'file_rapat' => $file_rapat,
                    ]),
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button(Yii::t('yii2-ajaxcrud', 'Save'), ['class' => 'btn btn-primary', 'id' => 'tambah-form', 'type' => "submit"])
                ];
            }
        } else {
            /*
            *   Process for non-ajax request
            */
            if ($model->load($request->post()) && $model->save()) {
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                return $this->render('change', [
                    'model' => $model,
                ]);
            }
        }
    }




    public function actionCreate()
    {
        $request = Yii::$app->request;
        $model = new AgendaKegiatan();
        $model2 = new \yii\base\DynamicModel(['disposisi', 'tgl_kegiatan']);
        $model2->addRule(['disposisi', 'tgl_kegiatan'], 'safe');
        $model2->addRule(['tgl_kegiatan'], 'required');
        $file_agenda = new AgendaFile();


        if ($request->isAjax) {
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => Yii::t('yii2-ajaxcrud', 'Create New') . " Agenda Kegiatan",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                        'model2' => $model2,
                        'file_agenda' => $file_agenda
                    ]),
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button(Yii::t('yii2-ajaxcrud', 'Create'), ['class' => 'btn btn-primary', 'type' => "submit"])

                ];
            } else if ($model->load($request->post()) && $model2->load($request->post()) && $file_agenda->load($request->post())) {
                $model->tgl_kegiatan = strtotime($model2->tgl_kegiatan);
                if ($model->save()) {
                    $agenda_id = $model->id;
                    if (is_array($model2->disposisi)) {
                        foreach ($model2->disposisi as $disposisi) {
                            $model_disposisi = new AgendaDisposisi();
                            $model_disposisi->id_agenda = $agenda_id;
                            $model_disposisi->id_disposisi = $disposisi;
                            $model_disposisi->save();
                        }
                    }
                    if ($file_agenda) {
                        $file = UploadedFile::getInstance($file_agenda, 'nama_file_asli');
                        if ($file) {
                            $eks = $file->extension;
                            $nama_file_asli = Yii::$app->getSecurity()->generateRandomString(32);
                            $file->saveAs('@app/web/uploads/' . $nama_file_asli . '.' . $eks);
                            $file_agenda->nama_file = $nama_file_asli . '.' . $eks;
                            $file_agenda->id_kegiatan = $agenda_id;
                            $file_agenda->mime_type = $file->type;
                            $file_agenda->nama_file_asli = $file->name;
                            $file_agenda->save();
                        }
                    }
                }
                return [
                    'forceReload' => '#crud-datatable-pjax',
                    'title' => Yii::t('yii2-ajaxcrud', 'Create New') . " Agenda Kegiatan",
                    'content' => '<span class="text-success">' . Yii::t('yii2-ajaxcrud', 'Create') . ' AgendaKegiatan ' . Yii::t('yii2-ajaxcrud', 'Success') . '</span>',
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::a(Yii::t('yii2-ajaxcrud', 'Create More'), ['create'], ['class' => 'btn btn-primary', 'role' => 'modal-remote'])

                ];
            } else {
                return [
                    'title' => Yii::t('yii2-ajaxcrud', 'Create New') . " Agenda Kegiatan",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                        'model2' => $model2,
                        'file_agenda' => $file_agenda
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
                return $this->render('create', [
                    'model' => $model,
                ]);
            }
        }
    }

    /**
     * Updates an existing AgendaKegiatan model.
     * For ajax request will return json object
     * and for non-ajax request if update is successful, the browser will be redirected to the 'view' page.
     * @param integer $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        $request = Yii::$app->request;
        $model = $this->findModel($id);
        $model2 = new \yii\base\DynamicModel(['disposisi', 'tgl_kegiatan']);
        $model2->addRule(['disposisi', 'tgl_kegiatan'], 'safe');
        $model2->addRule(['tgl_kegiatan'], 'required');
        $model2->tgl_kegiatan = date('d-m-Y H:i', $model->tgl_kegiatan);
        $model_disposisi = AgendaDisposisi::find()->andWhere(['id_agenda' => $model->id])->asArray()->all();
        $model2->disposisi = ArrayHelper::getColumn($model_disposisi, 'id_disposisi');
        $file_agenda = AgendaFile::findOne(['id_kegiatan' => $model->id]);
        if (!$file_agenda) {
            $file_agenda = new AgendaFile();
        }

        if ($request->isAjax) {
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            if ($request->isGet) {
                return [
                    'title' => Yii::t('yii2-ajaxcrud', 'Update') . " AgendaKegiatan #" . $id,
                    'content' => $this->renderAjax('update', [
                        'model' => $model,
                        'model2' => $model2,
                        'file_agenda' => $file_agenda
                    ]),
                    'footer' => Html::button(Yii::t('yii2-ajaxcrud', 'Close'), ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button(Yii::t('yii2-ajaxcrud', 'Save'), ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            } else if ($model->load($request->post()) && $model2->load($request->post())) {
                $model->tgl_kegiatan = strtotime($model2->tgl_kegiatan);
                if ($model->save()) {
                    $agenda_id = $model->id;
                    AgendaDisposisi::deleteAll(['id_agenda' => $agenda_id]);
                    if (is_array($model2->disposisi)) {
                        foreach ($model2->disposisi as $disposisi) {
                            $model_disposisi = new AgendaDisposisi();
                            $model_disposisi->id_agenda = $agenda_id;
                            $model_disposisi->id_disposisi = $disposisi;
                            $model_disposisi->save();
                        }
                    }
                }
                if ($file_agenda) {
                    $file = UploadedFile::getInstance($file_agenda, 'nama_file_asli');
                    if ($file) {
                        $eks = $file->extension;
                        $nama_file_asli = Yii::$app->getSecurity()->generateRandomString(32);
                        $file->saveAs('@app/web/uploads/' . $nama_file_asli . '.' . $eks);
                        $file_agenda->nama_file = $nama_file_asli . '.' . $eks;
                        $file_agenda->id_kegiatan = $agenda_id;
                        $file_agenda->mime_type = $file->type;
                        $file_agenda->nama_file_asli = $file->name;
                        $file_agenda->save();
                    }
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
                        'model2' => $model2,
                        'file_agenda' => $file_agenda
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
                    'model2' => $model2,
                    'file_agenda' => $file_agenda
                ]);
            }
        }
    }

    /**
     * Delete an existing AgendaKegiatan model.
     * For ajax request will return json object
     * and for non-ajax request if deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $request = Yii::$app->request;
        $file = AgendaFile::find()->where(['id_kegiatan' => $id])->all();
        if ($file) {
            foreach ($file as $file) {
                $path = Yii::getAlias('@app/web/uploads/' . $file->nama_file);
                unlink($path);
                $file->delete();
            }
        }
        AgendaDisposisi::deleteAll(['id_agenda' => $id]);
        AgendaFile::deleteAll(['id_kegiatan' => $id]);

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

    /**
     * Delete multiple existing AgendaKegiatan model.
     * For ajax request will return json object
     * and for non-ajax request if deletion is successful, the browser will be redirected to the 'index' page.
     * @param integer $id
     * @return mixed
     */
    public function actionBulkdelete()
    {
        $request = Yii::$app->request;
        $pks = explode(',', $request->post('pks')); // Array or selected records primary keys
        foreach ($pks as $pk) {
            $model = $this->findModel($pk);
            $model->delete();
        }

        if ($request->isAjax) {
            /*
            *   Process for ajax request
            */
            Yii::$app->response->format = Response::FORMAT_JSON;
            return ['forceClose' => true, 'forceReload' => '#crud-datatable-pjax'];
        } else {
            /*
            *   Process for non-ajax request
            */
            return $this->redirect(['index']);
        }
    }

    /**
     * Finds the AgendaKegiatan model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param integer $id
     * @return AgendaKegiatan the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = AgendaKegiatan::findOne($id)) !== null) {
            return $model;
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }

    public function actionHapusBerkasAjax()
    {
        if (isset($_POST['key'])) {
            $id = $_POST['key'];
            if ($id != null) {
                $file = AgendaFile::findOne(['id' => $id]);
                if ($file) {
                    $path = Yii::getAlias('@app/web/uploads/' . $file->nama_file);
                    unlink($path);
                    $file->delete();
                }
                return Json::encode(['message' => 'Berkas berhasil dihapus.']);
            }
        }
    }

    public function actionOpenFile($id)
    {
        $file = AgendaFile::findOne($id);
        $path = Yii::getAlias('@app/web/uploads/' . $file->nama_file);

        if (file_exists($path)) {
            // return Yii::$app->response->sendContentAsFile(
            //     $path,
            //     $file->nama_file,
            //     ['inline' => true, 'mimeType' => $file->mime_type]
            // );
            header('Content-type: application/pdf');
            header("Content-Length: " . filesize($path));
            return readfile($path);
        }
    }
}
