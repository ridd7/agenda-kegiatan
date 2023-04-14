<?php

use yii\db\Migration;

/**
 * Class m230414_073258_alter_table_jadwal_rapat
 */
class m230414_073258_alter_table_jadwal_rapat extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropForeignKey('fgr_jadwal_sub_unit', 'jadwal_rapat');
        $this->renameColumn('jadwal_rapat', 'id_pegawai', 'id_sub_unit');
        $this->addForeignKey('fgr_jadwal_sub_unit','jadwal_rapat','id_sub_unit','data_sub_unit','id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230414_073258_alter_table_jadwal_rapat cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230414_073258_alter_table_jadwal_rapat cannot be reverted.\n";

        return false;
    }
    */
}
