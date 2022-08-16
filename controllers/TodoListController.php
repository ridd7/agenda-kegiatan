<?php

namespace app\controllers;

use yii\helpers\ArrayHelper;
use app\models\TodoList;
use app\models\TodoListSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/**
 * TodoListController implements the CRUD actions for TodoList model.
 */
class TodoListController extends Controller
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
     * Lists all TodoList models.
     * @return mixed
     */
    public function actionIndex()
    {
        $searchModel = new TodoListSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single TodoList model.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new TodoList model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        $model = new TodoList();
        $time = time();

        if ($model->load(Yii::$app->request->post())) {
            $model->tgl_input = Yii::$app->formatter->asDate($time, 'Y-MM-dd H:i:s');
            // $model->disposisi_gabungan = $model->disposisi . "," . $model->disposisi2 . "," . $model->disposisi3 . "," . $model->disposisi4 . "," . $model->disposisi5;
            $model->jam = $model->hours . ":" . $model->minutes;
            $file = UploadedFile::getInstance($model, 'nama_file');
            if ($file) {
                $file->saveAs('@app/web/uploads/' . $file->name);
                $model->nama_file = $file->name;
                $model->mime_type = $file->type;
                $model->save();
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                $model->save();
                return $this->redirect(['view', 'id' => $model->id]);
            }
        };

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    public function actionDownload($id)
    {
        $file = TodoList::findOne($id);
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

    /**
     * Updates an existing TodoList model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        $model = $this->findModel($id);

        $time = time();
        if ($model->load(Yii::$app->request->post())) {
            $model->tgl_input = Yii::$app->formatter->asDate($time, 'Y-MM-dd H:i:s');
            // $model->disposisi_gabungan = $model->disposisi . "," . $model->disposisi2 . "," . $model->disposisi3 . "," . $model->disposisi4 . "," . $model->disposisi5;
            $model->jam = $model->hours . ":" . $model->minutes;
            $file = UploadedFile::getInstance($model, 'nama_file');
            if ($file) {
                $file->saveAs('@app/web/uploads/' . $file->name);
                $model->nama_file = $file->name;
                $model->mime_type = $file->type;
                $model->save();
                return $this->redirect(['view', 'id' => $model->id]);
            } else {
                $model->nama_file = NULL;
                $model->mime_type = NULL;
                $model->save();
                return $this->redirect(['view', 'id' => $model->id]);
            }
            return $this->redirect(['view', 'id' => $model->id]);
        };

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing TodoList model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Finds the TodoList model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return TodoList the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = TodoList::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
