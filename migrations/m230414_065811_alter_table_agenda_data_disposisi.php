<?php

use yii\db\Migration;

/**
 * Class m230414_065811_alter_table_agenda_data_disposisi
 */
class m230414_065811_alter_table_agenda_data_disposisi extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey('fgr_disposisi_sub_unit', 'agenda_data_disposisi');
        $this->renameColumn('agenda_data_disposisi', 'id_pegawai', 'id_sub_unit');
        $this->addForeignKey('fgr_disposisi_sub_unit','agenda_data_disposisi','id_sub_unit','data_sub_unit','id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230414_065811_alter_table_agenda_data_disposisi cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230414_065811_alter_table_agenda_data_disposisi cannot be reverted.\n";

        return false;
    }
    */
}
