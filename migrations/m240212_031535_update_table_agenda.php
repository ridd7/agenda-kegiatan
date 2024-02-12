<?php

use yii\db\Migration;

/**
 * Class m240212_031535_update_table_agenda
 */
class m240212_031535_update_table_agenda extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('agenda_kegiatan', 'no_surat', $this->text()->null());
        $this->alterColumn('agenda_kegiatan', 'asal_surat', $this->text()->null());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m240212_031535_update_table_agenda cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m240212_031535_update_table_agenda cannot be reverted.\n";

        return false;
    }
    */
}
