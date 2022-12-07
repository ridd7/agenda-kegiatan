<?php

use yii\db\Migration;

/**
 * Class m221207_044930_update_tabel_makanan
 */
class m221207_044930_update_tabel_makanan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('jadwal_rapat_konsumsi', 'sumber_dana', $this->string(255)->after('harga_satuan'));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221207_044930_update_tabel_makanan cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221207_044930_update_tabel_makanan cannot be reverted.\n";

        return false;
    }
    */
}
