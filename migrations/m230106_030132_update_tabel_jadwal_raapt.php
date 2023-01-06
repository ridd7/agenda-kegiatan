<?php

use yii\db\Migration;

/**
 * Class m230106_030132_update_tabel_jadwal_raapt
 */
class m230106_030132_update_tabel_jadwal_raapt extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('jadwal_rapat', 'catatan');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230106_030132_update_tabel_jadwal_raapt cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230106_030132_update_tabel_jadwal_raapt cannot be reverted.\n";

        return false;
    }
    */
}
