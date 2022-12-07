<?php

use yii\db\Migration;

/**
 * Class m221207_033113_update_tabel_jadwal_file
 */
class m221207_033113_update_tabel_jadwal_file extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('jadwal_rapat_file', 'keterangan', $this->string(255)->after('nama_file_asli'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221207_033113_update_tabel_jadwal_file cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221207_033113_update_tabel_jadwal_file cannot be reverted.\n";

        return false;
    }
    */
}
