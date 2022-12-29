<?php

use yii\db\Migration;

/**
 * Class m221229_154234_update_pegawai
 */
class m221229_154234_update_pegawai extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('pegawai', 'nip', $this->integer(32));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221229_154234_update_pegawai cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221229_154234_update_pegawai cannot be reverted.\n";

        return false;
    }
    */
}
