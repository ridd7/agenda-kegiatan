<?php

use yii\db\Migration;

/**
 * Class m221205_142627_update_tabel_file
 */
class m221205_142627_update_tabel_file extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('agenda_file', 'keterangan');
        $this->dropColumn('jadwal_rapat_file', 'keterangan');
        $this->dropColumn('jadwal_rapat_konsumsi', 'jenis_makanan');

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221205_142627_update_tabel_file cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221205_142627_update_tabel_file cannot be reverted.\n";

        return false;
    }
    */
}
