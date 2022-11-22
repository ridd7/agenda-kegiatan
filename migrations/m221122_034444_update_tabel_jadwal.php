<?php

use yii\db\Migration;

/**
 * Class m221122_034444_update_tabel_jadwal
 */
class m221122_034444_update_tabel_jadwal extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('jadwal_rapat', 'nama_rapat', $this->string(220));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221122_034444_update_tabel_jadwal cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221122_034444_update_tabel_jadwal cannot be reverted.\n";

        return false;
    }
    */
}
