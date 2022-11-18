<?php

use yii\db\Migration;

/**
 * Class m221115_083853_create_tabel_data_jabatan
 */
class m221115_083853_create_tabel_data_jabatan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('pegawai_jabatan', [
            'id' => $this->primaryKey(),
            'nama_jabatan' => $this->string(220)->notNull(),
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
        echo "m221115_083853_create_tabel_data_jabatan cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_083853_create_tabel_data_jabatan cannot be reverted.\n";

        return false;
    }
    */
}
