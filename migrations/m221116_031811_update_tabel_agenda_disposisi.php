<?php

use yii\db\Migration;

/**
 * Class m221116_031811_update_tabel_agenda_disposisi
 */
class m221116_031811_update_tabel_agenda_disposisi extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addForeignKey(
            'agenda_disposisi_ibfk_1',
            'agenda_disposisi',
            'id_disposisi',
            'agenda_data_disposisi',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'agenda_kegiatan_ibfk_1',
            'agenda_disposisi',
            'id_agenda',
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
        echo "m221116_031811_update_tabel_agenda_disposisi cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221116_031811_update_tabel_agenda_disposisi cannot be reverted.\n";

        return false;
    }
    */
}
