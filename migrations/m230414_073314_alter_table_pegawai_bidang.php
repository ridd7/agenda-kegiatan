<?php

use yii\db\Migration;

/**
 * Class m230414_073314_alter_table_pegawai_bidang
 */
class m230414_073314_alter_table_pegawai_bidang extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('pegawai_bidang','id_sub_unit',$this->integer()->after('nama_bidang'));
        $this->addForeignKey('fgk_sub_unit_bidang','pegawai_bidang','id_sub_unit','data_sub_unit','id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230414_073314_alter_table_pegawai_bidang cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230414_073314_alter_table_pegawai_bidang cannot be reverted.\n";

        return false;
    }
    */
}
