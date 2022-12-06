<?php

use yii\db\Migration;

/**
 * Class m221205_143052_update_tabel_konsumsi
 */
class m221205_143052_update_tabel_konsumsi extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('jadwal_rapat_konsumsi', 'satuan');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221205_143052_update_tabel_konsumsi cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221205_143052_update_tabel_konsumsi cannot be reverted.\n";

        return false;
    }
    */
}
