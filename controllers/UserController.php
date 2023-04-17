<?php

namespace app\controllers;

use app\models\Pegawai;
use app\models\PegawaiBidang;
use app\models\PegawaiGolongan;
use app\models\PegawaiJabatan;
use app\models\User;
use app\models\UserSearch;
use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\helpers\ArrayHelper;
use yii\helpers\Json;

/**
 * UserController implements the CRUD actions for User model.
 */
class UserController extends Controller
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
     * Lists all User models.
     *
     * @return string
     */
    public function actionIndex()
    {
        $searchModel = new UserSearch();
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
     * Displays a single User model.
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
     * Creates a new User model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return string|\yii\web\Response
     */
    public function actionCreate()
    {
        $model = new User();
        $pegawai = new Pegawai();
        $auth = \Yii::$app->authManager;
        $role = '';
        $roles = Yii::$app->manajemen->getPenugasan();


        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $pegawai->load($this->request->post())) {
                if ($roles != 'admin_sistem') {
                    $sub_unit = Yii::$app->manajemen->getIDSKPD();
                    $pegawai->id_sub_unit = $sub_unit;
                }
                $pegawai->nip = $model->username;
                if ($pegawai->save()) {
                    $model->id_pegawai = $pegawai->id;
                    $model->generateAuthKey();
                    $model->setPassword($model->password_hash);
                    if ($model->save()) {
                        if ($roles == 'admin_sistem') {
                            $authorRole = $auth->getRole($this->request->post()['drops']);
                            var_dump($authorRole);
                            die;
                            $auth->assign($authorRole, $model->getId());
                        } else {
                            $authorRole = $auth->getRole($this->request->post()['drops']);
                            $auth->assign($authorRole, $model->getId());
                        }
                        return $this->redirect(['index']);
                    }
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->renderAjax('create', [
            'model' => $model,
            'pegawai' => $pegawai,
            'role' => $role,
            'roles' => $roles,
        ]);
    }

    /**
     * Updates an existing User model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return string|\yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUbah($id)
    {
        $user = $this->findModel($id);

        if ($user->load($this->request->post())) {

            if ($user->validate()) {
                $user->setPassword($user->password_hash);
                $user->generateAuthKey();
                $user->save(false);
            }
            return $this->redirect(['index']);
        }

        return $this->renderAjax('change-password', [
            'user' => $user,
        ]);
    }

    public function actionUpdate($id)
    {
        $model = $this->findModel($id);
        $roles = Yii::$app->manajemen->getPenugasan();
        $pegawai = Pegawai::findOne(['id' => $model->id_pegawai]);
        $auth = \Yii::$app->authManager;
        $role = $auth->getRolesByUser($id);
        $role = end($role)->name;
        if ($this->request->isPost && $model->load($this->request->post()) && $pegawai->load($this->request->post())) {
            $pegawai->nip = $model->username;
            $pegawai->save();
            $model->id_pegawai = $pegawai->id;
            if ($model->save()) {
                if ($roles == "admin_sistem") {
                    $auth->revokeAll($model->getId());
                    $authorRole = $auth->getRole($this->request->post()['drops']);
                    $auth->assign($authorRole, $model->getId());
                }
            }
            return $this->redirect(['index']);
        }

        return $this->renderAjax('update', [
            'model' => $model,
            'pegawai' => $pegawai,
            'role' => $role,
            'roles' => $roles

        ]);
    }

    /**
     * Deletes an existing User model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return \yii\web\Response
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $pegawai = Pegawai::findOne(['id' => $model->id_pegawai]);
        if ($pegawai->delete()) {
            $model->delete();
        }


        return $this->redirect(['index']);
    }

    /**
     * Finds the User model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return User the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = User::findOne(['id' => $id])) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }

    public function actionSubJabatan()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = [];
        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $cat_id = $parents[0];
                $out = PegawaiJabatan::find()->where(['id_sub_unit' => $cat_id])->select(['id AS id', 'nama_jabatan AS name'])->asArray()->all();
                return ['output' => $out, 'selected' => ''];
            }
        }
        return ['output' => $out, 'selected' => ''];
    }

    public function actionSubBidang()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        $out = [];
        if (isset($_POST['depdrop_parents'])) {
            $parents = $_POST['depdrop_parents'];
            if ($parents != null) {
                $cat_id = $parents[0];
                $out = PegawaiBidang::find()->where(['id_sub_unit' => $cat_id])->select(['id AS id', 'nama_bidang AS name'])->asArray()->all();
                return ['output' => $out, 'selected' => ''];
            }
        }
        return ['output' => $out, 'selected' => ''];
    }
}
