<?php

use yii\db\Migration;

/**
 * Class m221115_083835_create_tabel_data_bidang
 */
class m221115_083835_create_tabel_data_bidang extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('pegawai_bidang', [
            'id' => $this->primaryKey(),
            'nama_bidang' => $this->string(220)->notNull(),
            'created_by' => $this->integer()->notNull(),
            'updated_by' => $this->integer()->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221115_083835_create_tabel_data_bidang cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_083835_create_tabel_data_bidang cannot be reverted.\n";

        return false;
    }
    */
}
