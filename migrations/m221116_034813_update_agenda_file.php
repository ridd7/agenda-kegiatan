<?php

use yii\db\Migration;

/**
 * Class m221116_034813_update_agenda_file
 */
class m221116_034813_update_agenda_file extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addForeignKey(
            'agenda_file_ibfk_1',
            'agenda_file',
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
        echo "m221116_034813_update_agenda_file cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221116_034813_update_agenda_file cannot be reverted.\n";

        return false;
    }
    */
}
