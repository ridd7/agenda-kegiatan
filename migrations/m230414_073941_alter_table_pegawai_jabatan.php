<?php

use yii\db\Migration;

/**
 * Class m230414_073941_alter_table_pegawai_jabatan
 */
class m230414_073941_alter_table_pegawai_jabatan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('pegawai_jabatan','id_sub_unit',$this->integer()->after('nama_jabatan'));
        $this->addForeignKey('fgk_sub_unit_jabatan','pegawai_jabatan','id_sub_unit','data_sub_unit','id');
    }
    

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230414_073941_alter_table_pegawai_jabatan cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230414_073941_alter_table_pegawai_jabatan cannot be reverted.\n";

        return false;
    }
    */
}
