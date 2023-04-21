<?php

namespace app\controllers;

use app\models\Pegawai;
use app\models\PegawaiBidang;
use app\models\PegawaiJabatan;
use app\models\PegawaiGolongan;
use app\models\PegawaiSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * PegawaiController implements the CRUD actions for Pegawai model.
 */
class PegawaiController extends Controller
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
     * Lists all Pegawai models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new PegawaiSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        $role = Yii::$app->manajemen->getPenugasan();
        if ($role != "admin_sistem") {
            $sub_unit = Yii::$app->manajemen->getIDSKPD();
            $dataProvider->query->andWhere(['pegawai.id_sub_unit' => $sub_unit]);
        }
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single Pegawai model.
     * @param int $id ID
     * @return string
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->renderAjax('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new Pegawai model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new Pegawai();
        $bidang = new PegawaiBidang();
        $golongan = new PegawaiGolongan();
        $jabatan = new PegawaiJabatan();

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $bidang->load($this->request->post()) && $golongan->load($this->request->post()) && $jabatan->load($this->request->post())) {
                $bidangmodel = PegawaiBidang::findOne(['nama_bidang' => $bidang->nama_bidang]);
                $model->id_bidang = $bidangmodel->id;
                $jabatanmodel = PegawaiJabatan::findOne(['nama_jabatan' => $jabatan->nama_jabatan]);
                $model->id_jabatan = $jabatanmodel->id;
                $golonganmodel = PegawaiGolongan::findOne(['nama_golongan' => $golongan->nama_golongan]);
                $model->id_golongan = $golonganmodel->id;
                $model->save();
                return $this->redirect(['index']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
            'bidang' => $bidang,
            'golongan' => $golongan,
            'jabatan' => $jabatan,
        ]);
    }

    /**
     * Updates an existing Pegawai model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing Pegawai model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        if ($this->findModel($id)->delete())

            return $this->redirect(['index']);
    }

    /**
     * Finds the Pegawai model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return Pegawai the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = Pegawai::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
