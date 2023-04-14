<?php

use yii\db\Migration;

/**
 * Class m230414_040229_alter_table_jadwal_rapat
 */
class m230414_040229_alter_table_jadwal_rapat extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('jadwal_rapat', 'id_pegawai', $this->integer()->after('status'));
        $this->addForeignKey('fgr_jadwal_sub_unit', 'jadwal_rapat', 'id_pegawai', 'pegawai', 'id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230414_040229_alter_table_jadwal_rapat cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230414_040229_alter_table_jadwal_rapat cannot be reverted.\n";

        return false;
    }
    */
}
