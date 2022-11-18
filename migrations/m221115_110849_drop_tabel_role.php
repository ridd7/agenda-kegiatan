<?php

use yii\db\Migration;

/**
 * Class m221115_110849_drop_tabel_role
 */
class m221115_110849_drop_tabel_role extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropTable('role');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221115_110849_drop_tabel_role cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_110849_drop_tabel_role cannot be reverted.\n";

        return false;
    }
    */
}
