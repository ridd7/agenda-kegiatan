<?php

use yii\db\Migration;

/**
 * Class m230414_075650_alter_table_jadwal_rapat_tempat
 */
class m230414_075650_alter_table_jadwal_rapat_tempat extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('jadwal_rapat_tempat','id_sub_unit',$this->integer()->after('maks_peserta'));
        $this->addForeignKey('fgk_sub_unit_tempat','jadwal_rapat_tempat','id_sub_unit','data_sub_unit','id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230414_075650_alter_table_jadwal_rapat_tempat cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230414_075650_alter_table_jadwal_rapat_tempat cannot be reverted.\n";

        return false;
    }
    */
}
