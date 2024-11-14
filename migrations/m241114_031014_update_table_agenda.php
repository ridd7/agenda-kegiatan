<?php

use yii\db\Migration;

/**
 * Class m241114_031014_update_table_agenda
 */
class m241114_031014_update_table_agenda extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('agenda_kegiatan', 'id_jadwal', $this->integer());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m241114_031014_update_table_agenda cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m241114_031014_update_table_agenda cannot be reverted.\n";

        return false;
    }
    */
}
