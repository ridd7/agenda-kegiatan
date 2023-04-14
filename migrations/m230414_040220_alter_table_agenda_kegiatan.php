<?php

use yii\db\Migration;

/**
 * Class m230414_040220_alter_table_agenda_kegiatan
 */
class m230414_040220_alter_table_agenda_kegiatan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('agenda_kegiatan', 'id_pegawai', $this->integer()->after('catatan'));
        $this->addForeignKey('fgk_agenda_sub_unit', 'agenda_kegiatan','id_pegawai','pegawai','id');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230414_040220_alter_table_agenda_kegiatan cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230414_040220_alter_table_agenda_kegiatan cannot be reverted.\n";

        return false;
    }
    */
}
