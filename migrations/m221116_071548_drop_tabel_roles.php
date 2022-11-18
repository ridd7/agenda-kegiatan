<?php

use yii\db\Migration;

/**
 * Class m221116_071548_drop_tabel_roles
 */
class m221116_071548_drop_tabel_roles extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->dropTable('roles');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221116_071548_drop_tabel_roles cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221116_071548_drop_tabel_roles cannot be reverted.\n";

        return false;
    }
    */
}
