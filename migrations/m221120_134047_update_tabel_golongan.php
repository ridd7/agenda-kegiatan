<?php

use yii\db\Migration;

/**
 * Class m221120_134047_update_tabel_golongan
 */
class m221120_134047_update_tabel_golongan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('pegawai_golongan', 'nama_pangkat', $this->string(200)->after('nama_golongan'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221120_134047_update_tabel_golongan cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221120_134047_update_tabel_golongan cannot be reverted.\n";

        return false;
    }
    */
}
