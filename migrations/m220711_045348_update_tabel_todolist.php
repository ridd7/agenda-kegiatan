<?php

use yii\db\Migration;

/**
 * Class m220711_045348_update_tabel_todolist
 */
class m220711_045348_update_tabel_todolist extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('todo_list', 'nama_file', $this->string(50));
        $this->addColumn('todo_list', 'mime_type', $this->string(20));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220711_045348_update_tabel_todolist cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220711_045348_update_tabel_todolist cannot be reverted.\n";

        return false;
    }
    */
}
