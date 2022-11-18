<?php

use yii\db\Migration;

/**
 * Class m221116_025814_drop_tabel_users
 */
class m221116_025814_drop_tabel_users extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropTable('users');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221116_025814_drop_tabel_users cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221116_025814_drop_tabel_users cannot be reverted.\n";

        return false;
    }
    */
}
