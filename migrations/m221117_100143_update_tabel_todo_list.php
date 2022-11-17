<?php

use yii\db\Migration;

/**
 * Class m221117_100143_update_tabel_todo_list
 */
class m221117_100143_update_tabel_todo_list extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropColumn('todo_list', 'disposisi');
        $this->dropColumn('todo_list', 'disposisi2');
        $this->dropColumn('todo_list', 'disposisi3');
        $this->dropColumn('todo_list', 'disposisi4');
        $this->dropColumn('todo_list', 'disposisi5');
        $this->renameColumn('todo_list', 'disposisi_asli', 'disposisi');
        $this->renameColumn('todo_list', 'disposisi2_asli', 'disposisi2');
        $this->renameColumn('todo_list', 'disposisi3_asli', 'disposisi3');
        $this->renameColumn('todo_list', 'disposisi4_asli', 'disposisi4');
        $this->renameColumn('todo_list', 'disposisi5_asli', 'disposisi5');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221117_100143_update_tabel_todo_list cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221117_100143_update_tabel_todo_list cannot be reverted.\n";

        return false;
    }
    */
}
