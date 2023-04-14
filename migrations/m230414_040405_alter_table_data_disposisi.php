<?php

use yii\db\Migration;

/**
 * Class m230414_040405_alter_table_data_disposisi
 */
class m230414_040405_alter_table_data_disposisi extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('agenda_data_disposisi','id_pegawai',$this->integer()->after('nama_disposisi'));
        $this->addForeignKey('fgr_disposisi_sub_unit','agenda_data_disposisi','id_pegawai','pegawai','id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230414_040405_alter_table_data_disposisi cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230414_040405_alter_table_data_disposisi cannot be reverted.\n";

        return false;
    }
    */
}
