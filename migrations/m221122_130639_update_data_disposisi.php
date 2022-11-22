<?php

use yii\db\Migration;

/**
 * Class m221122_130639_update_data_disposisi
 */
class m221122_130639_update_data_disposisi extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('agenda_data_disposisi', 'nama_disposisi', $this->string(200));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221122_130639_update_data_disposisi cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221122_130639_update_data_disposisi cannot be reverted.\n";

        return false;
    }
    */
}
