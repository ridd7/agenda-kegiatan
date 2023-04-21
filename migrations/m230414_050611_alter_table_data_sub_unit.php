<?php

use yii\db\Migration;

/**
 * Class m230414_050611_alter_table_data_sub_unit
 */
class m230414_050611_alter_table_data_sub_unit extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('data_sub_unit','kd_sub_unit',$this->string(10));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230414_050611_alter_table_data_sub_unit cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230414_050611_alter_table_data_sub_unit cannot be reverted.\n";

        return false;
    }
    */
}
