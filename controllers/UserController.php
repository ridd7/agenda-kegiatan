<?php

namespace app\controllers;

use app\models\Pegawai;
use app\models\PegawaiBidang;
use app\models\PegawaiGolongan;
use app\models\PegawaiJabatan;
use app\models\User;
use app\models\UserSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;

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
        $bidang = new PegawaiBidang();
        $golongan = new PegawaiGolongan();
        $jabatan = new PegawaiJabatan();
        $auth = \Yii::$app->authManager;
        $role = '';

        if ($this->request->isPost) {
            if ($model->load($this->request->post()) && $pegawai->load($this->request->post())) {

                $modelbidang = PegawaiBidang::findOne(['nama_bidang' =>  $this->request->post($bidang->nama_bidang)]);
                $modelgolongan = PegawaiGolongan::findOne(['nama_golongan' => $this->request->post($golongan->nama_golongan)]);
                $modeljabatan = PegawaiJabatan::findOne(['nama_jabatan' => $this->request->post($jabatan->nama_jabatan)]);
                $pegawai->id_bidang = $modelbidang->id;
                $pegawai->nip = $model->username;
                $pegawai->id_golongan = $modelgolongan->id;
                $pegawai->id_jabatan = $modeljabatan->id;
                $pegawai->save(false);
                $model->id_pegawai = $pegawai->id;
                $model->generateAuthKey();
                $model->setPassword($model->password_hash);
                if ($model->save()) {
                    $authorRole = $auth->getRole($this->request->post()['drops']);
                    $auth->assign($authorRole, $model->getId());
                }

                return $this->redirect(['index']);
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->renderAjax('create', [
            'model' => $model,
            'bidang' => $bidang,
            'golongan' => $golongan,
            'jabatan' => $jabatan,
            'pegawai' => $pegawai,
            'role' => $role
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
        $pegawai = Pegawai::findOne(['id' => $model->id_pegawai]);
        if(!$pegawai){
            $pegawai = new Pegawai();
        }
        if ($pegawai->id_bidang) {
            $bidang = PegawaiBidang::findOne(['id' => $pegawai->id_bidang]);
        } else {
            $bidang = new PegawaiBidang();
        }
        if ($pegawai->id_golongan) {
            $golongan = PegawaiGolongan::findOne(['id' => $pegawai->id_golongan]);
        } else {
            $golongan = new PegawaiGolongan();
        }
        if ($pegawai->id_jabatan) {
            $jabatan = PegawaiJabatan::findOne(['id' => $pegawai->id_jabatan]);
        } else {
            $jabatan = new PegawaiJabatan();
        }
        $auth = \Yii::$app->authManager;
        $role = $auth->getRolesByUser($id);
        $role = end($role)->name;
        if ($this->request->isPost && $model->load($this->request->post()) && $pegawai->load($this->request->post()) && $bidang->load($this->request->post()) && $golongan->load($this->request->post()) && $jabatan->load($this->request->post())) {
            $modelbidang = PegawaiBidang::findOne(['nama_bidang' =>  $bidang->nama_bidang]);
            $modelgolongan = PegawaiGolongan::findOne(['nama_golongan' => $golongan->nama_golongan]);
            $modeljabatan = PegawaiJabatan::findOne(['nama_jabatan' => $jabatan->nama_jabatan]);
            $pegawai->id_bidang = $modelbidang->id;
            $pegawai->nip = $model->username;
            $pegawai->id_golongan = $modelgolongan->id;
            $pegawai->id_jabatan = $modeljabatan->id;
            $pegawai->save();
            $model->id_pegawai = $pegawai->id;
            if ($model->save()) {
                $auth->revokeAll($model->getId());
                $authorRole = $auth->getRole($this->request->post()['drops']);
                $auth->assign($authorRole, $model->getId());
            }
            return $this->redirect(['index']);
        }

        return $this->renderAjax('update', [
            'model' => $model,
            'bidang' => $bidang,
            'golongan' => $golongan,
            'jabatan' => $jabatan,
            'pegawai' => $pegawai,
            'role' => $role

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
        
        $this->findModel($id)->delete();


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
}
