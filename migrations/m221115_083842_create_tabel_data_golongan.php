<?php

use yii\db\Migration;

/**
 * Class m221115_083842_create_tabel_data_golongan
 */
class m221115_083842_create_tabel_data_golongan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('pegawai_golongan', [
            'id' => $this->primaryKey(),
            'nama_golongan' => $this->string(220)->notNull(),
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
        echo "m221115_083842_create_tabel_data_golongan cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_083842_create_tabel_data_golongan cannot be reverted.\n";

        return false;
    }
    */
}
