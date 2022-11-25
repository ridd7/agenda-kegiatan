<?php

namespace app\controllers;

use app\models\JadwalRapat;
use app\models\JadwalRapatSearch;
use app\models\JadwalRapatTempat;
use app\models\JadwalRapatKonsumsi;
use Yii;
use yii\bootstrap4\Html;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\Response;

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
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new JadwalRapat model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $request = Yii::$app->request;
        $model_hidden = new \yii\base\DynamicModel(['input']);
        $model_hidden->addRule(['input'], 'safe');

        $model_makanan = new \yii\base\DynamicModel(['makanan', 'harga']);
        $model_makanan->addRule(['makanan', 'harga'], 'safe');

        $model = new JadwalRapat();
        $tempat_rapat = new JadwalRapatTempat();

        $konsumsi = [new JadwalRapatKonsumsi()];
        $form = 1;
        if ($model_hidden->load($this->request->post())) {
            $form = $model_hidden->input;
        } else {
            $model_hidden->input = $form;
        }


        // if ($model->load($this->request->post()) && $tempat_rapat->load($this->request->post())) {
        //     $tempat = JadwalRapatTempat::findOne(['nama_tempat' => $tempat_rapat->nama_tempat]);
        //     $model->waktu_mulai = strtotime($model->waktu_mulai);
        //     $model->waktu_selesai = strtotime($model->waktu_selesai);
        //     $model->id_tempat = $tempat->id;
        //     $model->save();
        //     return $this->redirect(['index']);
        // }


        if ($request->isAjax) {
            Yii::$app->response->format = Response::FORMAT_JSON;

            if ($request->isGet) {
                return [
                    'title' => "Sewa Rapat",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                        'tempat_rapat' => $tempat_rapat,
                        'konsumsi' => $konsumsi,
                        'model_hidden' => $model_hidden,
                        'model_makanan' => $model_makanan,
                    ]),
                    'footer' => Html::button("Close", ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button("Submit", ['class' => 'btn btn-primary', 'type' => "submit"])
                ];
            } else if ($model_makanan->load($request->post())) {

                if (is_array($model_makanan->makanan)) {
                    for ($i = 0; $i < count($model_makanan->makanan); $i++) {
                        echo $model_makanan->makanan[$i] . "  -  ";
                        echo $model_makanan->harga[$i] . PHP_EOL;
                    }
                } else {
                }

                return [
                    'title' => "Sewa Rapat",
                    'content' => "",
                ];
            } else {
                return [
                    'title' => "Sewa Rapat",
                    'content' => $this->renderAjax('create', [
                        'model' => $model,
                        'tempat_rapat' => $tempat_rapat,
                        'konsumsi' => $konsumsi,
                        'model_hidden' => $model_hidden,
                        'model_makanan' => $model_makanan,
                    ]),
                    'footer' => Html::button("Close", ['class' => 'btn btn-default pull-left', 'data-dismiss' => "modal"]) .
                        Html::button("Submit", ['class' => 'btn btn-primary', 'type' => "submit"])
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
        $model = $this->findModel($id);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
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
}
