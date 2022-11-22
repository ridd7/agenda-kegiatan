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
            'created_by' => $this->integer(),
            'updated_by' => $this->integer(),
            'created_at' => $this->integer(),
            'updated_at' => $this->integer(),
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
