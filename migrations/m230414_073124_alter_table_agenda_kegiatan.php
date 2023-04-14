<?php

use yii\db\Migration;

/**
 * Class m230414_073124_alter_table_agenda_kegiatan
 */
class m230414_073124_alter_table_agenda_kegiatan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey('fgk_agenda_sub_unit', 'agenda_kegiatan');
        $this->renameColumn('agenda_kegiatan', 'id_pegawai', 'id_sub_unit');
        $this->addForeignKey('fgk_agenda_sub_unit','agenda_kegiatan','id_sub_unit','data_sub_unit','id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230414_073124_alter_table_agenda_kegiatan cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230414_073124_alter_table_agenda_kegiatan cannot be reverted.\n";

        return false;
    }
    */
}
