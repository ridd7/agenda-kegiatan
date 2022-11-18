<?php

use yii\db\Migration;

/**
 * Class m221115_111538_drop_tabel_todo_list
 */
class m221115_111538_drop_tabel_todo_list extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropTable('todo_list');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221115_111538_drop_tabel_todo_list cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_111538_drop_tabel_todo_list cannot be reverted.\n";

        return false;
    }
    */
}
