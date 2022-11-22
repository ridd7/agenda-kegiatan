<?php

use yii\db\Migration;

/**
 * Class m221122_043716_update_tabel_pegawai
 */
class m221122_043716_update_tabel_pegawai extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('pegawai', 'nip', $this->integer(20));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221122_043716_update_tabel_pegawai cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221122_043716_update_tabel_pegawai cannot be reverted.\n";

        return false;
    }
    */
}
