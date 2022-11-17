<?php

use yii\db\Migration;

/**
 * Class m221117_101724_update_todo_list
 */
class m221117_101724_update_todo_list extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('todo_list', 'disposisi_asli', $this->string(200));
        $this->addColumn('todo_list', 'disposisi2_asli', $this->string(200));
        $this->addColumn('todo_list', 'disposisi3_asli', $this->string(200));
        $this->addColumn('todo_list', 'disposisi4_asli', $this->string(200));
        $this->addColumn('todo_list', 'disposisi5_asli', $this->string(200));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221117_101724_update_todo_list cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221117_101724_update_todo_list cannot be reverted.\n";

        return false;
    }
    */
}
