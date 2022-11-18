<?php

use yii\db\Migration;

/**
 * Class m221116_034907_update_jadwal_rapat_file
 */
class m221116_034907_update_jadwal_rapat_file extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addForeignKey(
            'jadwal_rapat_file_ibfk_1',
            'jadwal_rapat_file',
            'jadwal_rapat_id',
            'jadwal_rapat',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221116_034907_update_jadwal_rapat_file cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221116_034907_update_jadwal_rapat_file cannot be reverted.\n";

        return false;
    }
    */
}
