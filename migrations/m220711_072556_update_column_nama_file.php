<?php

use yii\db\Migration;

/**
 * Class m220711_072556_update_column_nama_file
 */
class m220711_072556_update_column_nama_file extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('todo_list', 'nama_file', 'text');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220711_072556_update_column_nama_file cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220711_072556_update_column_nama_file cannot be reverted.\n";

        return false;
    }
    */
}
