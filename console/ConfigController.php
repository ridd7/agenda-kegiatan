<?php

namespace app\console;

use app\models\AgendaDataDisposisi;
use app\models\JadwalRapatTempat;
use app\models\PegawaiBidang;
use app\models\TodoList;
use app\models\User;
use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

class ConfigController extends Controller
{
    public function actionTambahItem($tipe, $item, $description = NULL)
    {
        $type = NULL;

        if ($tipe = 'role') {
            $type = 1;
        } elseif ($tipe = 'item') {
            $type = 2;
        }

        $model = \app\models\AuthItem::findOne(['name' => $item, 'type' => $type]);

        if (!$model) {
            $model = new \app\models\AuthItem();
        }

        $model->name = $item;
        $model->type = $type;
        $model->description = $description;

        if ($model->save()) {
            var_dump($model->name . ' done');
        } else {
            var_dump($model->errors);
        }
    }

    public function actionTambahItemChild($parent, $child)
    {
        $model = \app\models\AuthItemChild::findOne(['parent' => $parent, 'child' => $child]);

        if (!$model) {
            $model = new \app\models\AuthItemChild();
        }

        $model->parent = $parent;
        $model->child = $child;

        if ($model->save()) {
            var_dump($model->parent . ' - ' . $model->child . ' done');
        } else {
            var_dump($model->errors);
        }
    }

    public function actionTambahUser($username, $password, $role)
    {
        $model = \app\models\User::findOne(['username' => $username]);

        if (!$model) {
            $model = new \app\models\User();
        }

        $model->username = $username;
        $model->email = $username . '@mail.com';
        $model->setPassword($password);
        $model->generateAuthKey();
        $model->created_at = time();
        $model->updated_at = time();

        if ($model->save()) {
            Yii::$app->authManager->revokeAll($model->getId());
            $auth = Yii::$app->authManager;
            $authorRole = $auth->getRole($role);

            if ($auth->assign($authorRole, $model->getId())) {
                var_dump($model->username . ' done');
            }
        }
    }

    public function actionTambahDataPegawai($username, $password)
    {

        $model = new User();

        $model->username = $username;
        $model->setPassword($password);
        $model->email = $username . '$gmail.com';
        $model->generateAuthKey();
        $model->created_at = time();
        $model->updated_at = time();

        if ($model->save()) {
            $auth = Yii::$app->authManager;
            $authorRole = $auth->getRole('pegawai');

            if ($auth->assign($authorRole, $model->getId())) {
                var_dump($model->username . ' done');
            }
        } else {
            var_dump($model->errors);
        }
    }

    public function actionTambahAdmin($username, $password)
    {
        $this->actionTambahItem('role', 'admin_sistem', 'admin sistem');
        $this->actionTambahUser($username, $password, 'admin_sistem');
        $this->actionTambahItem('item', '/admin/*');
        $this->actionTambahItem('item', '/debug/*');
        $this->actionTambahItem('item', '/gii/*');
        $this->actionTambahItem('item', '/gridview/*');
        $this->actionTambahItem('item', '/user/*');
        $this->actionTambahItem('item', '/assignment/*');
        $this->actionTambahItem('item', '/role/*');
        $this->actionTambahItem('item', '/permission/*');
        $this->actionTambahItem('item', '/route/*');
        $this->actionTambahItem('item', '/rule/*');
        $this->actionTambahItem('item', '/menu/*');
        $this->actionTambahItemChild('admin_sistem', '/admin/*');
        $this->actionTambahItemChild('admin_sistem', '/debug/*');
        $this->actionTambahItemChild('admin_sistem', '/gii/*');
        $this->actionTambahItemChild('admin_sistem', '/gridview/*');
        $this->actionTambahItemChild('admin_sistem', '/user/*');
        $this->actionTambahItemChild('admin_sistem', '/assignment/*');
        $this->actionTambahItemChild('admin_sistem', '/role/*');
        $this->actionTambahItemChild('admin_sistem', '/permission/*');
        $this->actionTambahItemChild('admin_sistem', '/route/*');
        $this->actionTambahItemChild('admin_sistem', '/rule/*');
        $this->actionTambahItemChild('admin_sistem', '/menu/*');
    }

    public function actionUbahNamaDisposisi()
    {

        $model = TodoList::findAll(["disposisi" => ['Kabid Data Monitoring dan Evaluasi', 'Kabid Fisik dan Tata Ruang', 'Kabid Ekonomi', 'Kabid Sosial Budaya', 'Sekretaris']]);
        foreach ($model as $value) {
            if (str_contains($value->disposisi, 'Fisik')) {
                $value->disposisi_asli = 'Kabid Infrastruktur dan Kewilayahan';
            } elseif (str_contains($value->disposisi, 'Ekonomi')) {
                $value->disposisi_asli = 'Kabid Perekonomian dan Sumber Daya Alam';
            } elseif (str_contains($value->disposisi, 'Sosial')) {
                $value->disposisi_asli = 'Kabid Pemerintahan dan Pembangunan Manusia';
            } elseif (str_contains($value->disposisi, 'Data')) {
                $value->disposisi_asli = 'Kabid Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah';
            } elseif (str_contains($value->disposisi, 'Sekretaris')) {
                $value->disposisi_asli = 'Sekretaris';
            }
            $value->save();
        }
    }

    public function actionUbahNamaDisposisi2()
    {

        $model = TodoList::findAll(["disposisi2" => ['Kabid Data Monitoring dan Evaluasi', 'Kabid Fisik dan Tata Ruang', 'Kabid Ekonomi', 'Kabid Sosial Budaya', 'Sekretaris']]);
        foreach ($model as $value) {
            if (str_contains($value->disposisi2, 'Fisik')) {
                $value->disposisi2_asli = 'Kabid Infrastruktur dan Kewilayahan';
            } elseif (str_contains($value->disposisi2, 'Ekonomi')) {
                $value->disposisi2_asli = 'Kabid Perekonomian dan Sumber Daya Alam';
            } elseif (str_contains($value->disposisi2, 'Sosial')) {
                $value->disposisi2_asli = 'Kabid Pemerintahan dan Pembangunan Manusia';
            } elseif (str_contains($value->disposisi2, 'Data')) {
                $value->disposisi2_asli = 'Kabid Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah';
            } elseif (str_contains($value->disposisi2, 'Sekretaris')) {
                $value->disposisi2_asli = 'Sekretaris';
            }
            $value->save();
        }
    }
    public function actionUbahNamaDisposisi3()
    {

        $model = TodoList::findAll(["disposisi3" => ['Kabid Data Monitoring dan Evaluasi', 'Kabid Fisik dan Tata Ruang', 'Kabid Ekonomi', 'Kabid Sosial Budaya', 'Sekretaris']]);
        foreach ($model as $value) {
            if (str_contains($value->disposisi3, 'Fisik')) {
                $value->disposisi3_asli = 'Kabid Infrastruktur dan Kewilayahan';
            } elseif (str_contains($value->disposisi3, 'Ekonomi')) {
                $value->disposisi3_asli = 'Kabid Perekonomian dan Sumber Daya Alam';
            } elseif (str_contains($value->disposisi3, 'Sosial')) {
                $value->disposisi3_asli = 'Kabid Pemerintahan dan Pembangunan Manusia';
            } elseif (str_contains($value->disposisi3, 'Data')) {
                $value->disposisi3_asli = 'Kabid Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah';
            } elseif (str_contains($value->disposisi3, 'Sekretaris')) {
                $value->disposisi3_asli = 'Sekretaris';
            }
            $value->save();
        }
    }
    public function actionUbahNamaDisposisi4()
    {

        $model = TodoList::findAll(["disposisi4" => ['Kabid Data Monitoring dan Evaluasi', 'Kabid Fisik dan Tata Ruang', 'Kabid Ekonomi', 'Kabid Sosial Budaya', 'Sekretaris']]);
        foreach ($model as $value) {
            if (str_contains($value->disposisi4, 'Fisik')) {
                $value->disposisi4_asli = 'Kabid Infrastruktur dan Kewilayahan';
            } elseif (str_contains($value->disposisi4, 'Ekonomi')) {
                $value->disposisi4_asli = 'Kabid Perekonomian dan Sumber Daya Alam';
            } elseif (str_contains($value->disposisi4, 'Sosial')) {
                $value->disposisi4_asli = 'Kabid Pemerintahan dan Pembangunan Manusia';
            } elseif (str_contains($value->disposisi4, 'Data')) {
                $value->disposisi4_asli = 'Kabid Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah';
            } elseif (str_contains($value->disposisi4, 'Sekretaris')) {
                $value->disposisi4_asli = 'Sekretaris';
            }
            $value->save();
        }
    }
    public function actionUbahNamaDisposisi5()
    {

        $model = TodoList::findAll(["disposisi5" => ['Kabid Data Monitoring dan Evaluasi', 'Kabid Fisik dan Tata Ruang', 'Kabid Ekonomi', 'Kabid Sosial Budaya', 'Sekretaris']]);
        foreach ($model as $value) {
            if (str_contains($value->disposisi5, 'Fisik')) {
                $value->disposisi5_asli = 'Kabid Infrastruktur dan Kewilayahan';
            } elseif (str_contains($value->disposisi5, 'Ekonomi')) {
                $value->disposisi5_asli = 'Kabid Perekonomian dan Sumber Daya Alam';
            } elseif (str_contains($value->disposisi5, 'Sosial')) {
                $value->disposisi5_asli = 'Kabid Pemerintahan dan Pembangunan Manusia';
            } elseif (str_contains($value->disposisi5, 'Data')) {
                $value->disposisi5_asli = 'Kabid Perencanaan, Pengendalian, dan Evaluasi Pembangunan Daerah';
            } elseif (str_contains($value->disposisi5, 'Sekretaris')) {
                $value->disposisi5_asli = 'Sekretaris';
            }
            $value->save();
        }
    }
    public function actionUbahNamaDisposisiNull()
    {

        $model = TodoList::findAll(["disposisi" => NULL]);

        foreach ($model as $value) {
            $value->disposisi = '';
            $value->save();
        }

        $model2 = TodoList::findAll(["disposisi2" => NULL]);
        foreach ($model2 as $value) {
            $value->disposisi2 = '';
            $value->save();
        }

        $model3 = TodoList::findAll(["disposisi3" => NULL]);
        foreach ($model3 as $value) {
            $value->disposisi3 = '';
            $value->save();
        }

        $model4 = TodoList::findAll(["disposisi4" => NULL]);
        foreach ($model4 as $value) {
            $value->disposisi4 = '';
            $value->save();
        }

        $model5 = TodoList::findAll(["disposisi5" => NULL]);
        foreach ($model5 as $value) {
            $value->disposisi5 = '';
            $value->save();
        }
    }

    public function actionTambahDataBidang($file)
    {
        $json = file_get_contents(Yii::getAlias('@app/console/file/' . $file . '.json'));

        foreach (json_decode($json) as $index => $data) {
            $model = \app\models\PegawaiBidang::findOne(['nama_bidang' => $data->nama_bidang]);

            if (!$model) {
                $model = new \app\models\PegawaiBidang();
            }

            $model->nama_bidang = $data->nama_bidang;
            $model->created_at = time();
            $model->updated_at = time();

            if ($model->save()) {
                var_dump($model->nama_bidang . 'done');
            } else {
                var_dump($model->errors);
            }
        }
    }

    public function actionTambahDataJabatan($file)
    {
        $json = file_get_contents(Yii::getAlias('@app/console/file/' . $file . '.json'));

        foreach (json_decode($json) as $index => $data) {
            $model = \app\models\PegawaiJabatan::findOne(['nama_jabatan' => $data->nama_jabatan]);

            if (!$model) {
                $model = new \app\models\PegawaiJabatan();
            }

            $model->nama_jabatan = $data->nama_jabatan;
            $model->created_at = time();
            $model->updated_at = time();

            if ($model->save()) {
                var_dump($model->nama_jabatan . 'done');
            } else {
                var_dump($model->errors);
            }
        }
    }
}
