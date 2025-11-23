<?php

namespace app\controllers;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use app\models\JadwalRapat;
use app\models\JadwalRapatSearch;

class HasilRapatController extends Controller
{
    public function actionIndex()
    {
        $searchModel = new JadwalRapatSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams, true); // true = hanya status 4

         $dataProvider->sort->defaultOrder = [
        'waktu_mulai' => SORT_DESC
    ];
        return $this->render('index', [
            'searchModel'  => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id)
    {
        $model = JadwalRapat::find()
            ->with(['tempat','konsumsi'])
            ->where([JadwalRapat::tableName().'.id' => $id])
            ->one();

        if (!$model) {
            throw new NotFoundHttpException('Data tidak ditemukan.');
        }

        return $this->render('view', ['model' => $model]);
    }
}
