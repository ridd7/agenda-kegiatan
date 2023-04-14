<?php

use yii\db\Migration;

/**
 * Class m230414_040111_alter_table_pegawai
 */
class m230414_040111_alter_table_pegawai extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('pegawai','id_sub_unit',$this->integer()->after('id_golongan'));
        $this->addForeignKey('fgk_sub_unit_pegawai','pegawai','id_sub_unit','data_sub_unit','id');
    }
    

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230414_040111_alter_table_pegawai cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230414_040111_alter_table_pegawai cannot be reverted.\n";

        return false;
    }
    */
}
