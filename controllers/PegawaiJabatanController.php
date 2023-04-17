<?php

namespace app\controllers;

use app\models\PegawaiJabatan;
use app\models\PegawaiJabatanSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

/**
 * PegawaiJabatanController implements the CRUD actions for PegawaiJabatan model.
 */
class PegawaiJabatanController extends Controller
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
     * Lists all PegawaiJabatan models.
     *
     * @return string
     */
    public function actionIndex()
    {

        $searchModel = new PegawaiJabatanSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        $role = Yii::$app->manajemen->getPenugasan();
        if ($role != "admin_sistem") {
            $sub_unit = Yii::$app->manajemen->getIDSKPD();
            $dataProvider->query->andWhere(['id_sub_unit' => $sub_unit]);
        }
        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single PegawaiJabatan model.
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
     * Creates a new PegawaiJabatan model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new PegawaiJabatan();
        $role = Yii::$app->manajemen->getPenugasan();
        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                if ($model->load($this->request->post())) {
                    if ($role != "admin_sistem") {
                        $sub_unit = Yii::$app->manajemen->getIDSKPD();
                        $model->id_sub_unit = $sub_unit;
                    }
                    if ($model->save()) {
                        return $this->redirect(['index']);
                    };
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->renderAjax('create', [
            'model' => $model,
            'role' => $role,
        ]);
    }

    /**
     * Updates an existing PegawaiJabatan model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $role = Yii::$app->manajemen->getPenugasan();
        if ($this->request->isPost && $model->load($this->request->post())) {
            if ($role != "admin_sistem") {
                $sub_unit = Yii::$app->manajemen->getIDSKPD();
                $model->id_sub_unit = $sub_unit;
            }
            if ($model->save()) {
                return $this->redirect(['index']);
            };
        }

        return $this->renderAjax('update', [
            'model' => $model,
            'role' => $role,

        ]);
    }

    /**
     * Deletes an existing PegawaiJabatan model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the PegawaiJabatan model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return PegawaiJabatan the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = PegawaiJabatan::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
