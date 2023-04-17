<?php

use yii\db\Migration;

/**
 * Class m230416_101537_update_table_pegawai
 */
class m230416_101537_update_table_pegawai extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('pegawai', 'nip', $this->string(50));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230416_101537_update_table_pegawai cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230416_101537_update_table_pegawai cannot be reverted.\n";

        return false;
    }
    */
}
