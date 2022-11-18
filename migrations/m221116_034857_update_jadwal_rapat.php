<?php

use yii\db\Migration;

/**
 * Class m221116_034857_update_jadwal_rapat
 */
class m221116_034857_update_jadwal_rapat extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addForeignKey(
            'tempat_ibfk_1',
            'jadwal_rapat',
            'id_tempat',
            'jadwal_rapat_tempat',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'konsumsi_ibfk_1',
            'jadwal_rapat_konsumsi',
            'id_rapat',
            'jadwal_rapat',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'kegiatan_ibfk_1',
            'jadwal_rapat',
            'id_kegiatan',
            'agenda_kegiatan',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221116_034857_update_jadwal_rapat cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221116_034857_update_jadwal_rapat cannot be reverted.\n";

        return false;
    }
    */
}
