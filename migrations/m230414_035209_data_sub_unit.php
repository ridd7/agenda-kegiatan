<?php

use yii\db\Migration;

/**
 * Class m230414_035209_data_sub_unit
 */
class m230414_035209_data_sub_unit extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('data_sub_unit', [
            'id' => $this->primaryKey(),
            'kd_sub_unit' => $this->integer(),
            'sub_unit' => $this->text(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230414_035209_data_sub_unit cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230414_035209_data_sub_unit cannot be reverted.\n";

        return false;
    }
    */
}
