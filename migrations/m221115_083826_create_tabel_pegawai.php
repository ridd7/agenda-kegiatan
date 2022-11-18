<?php

use yii\db\Migration;

/**
 * Class m221115_083826_create_tabel_pegawai
 */
class m221115_083826_create_tabel_pegawai extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('pegawai', [
            'id' => $this->primaryKey(),
            'nip' => $this->string(100)->notNull(),
            'nama_pegawai' => $this->string(150)->notNull(),
            'id_bidang' => $this->integer()->notNull(),
            'id_jabatan' => $this->integer()->notNull(),
            'id_golongan' => $this->integer()->notNull(),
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
        echo "m221115_083826_create_tabel_pegawai cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_083826_create_tabel_pegawai cannot be reverted.\n";

        return false;
    }
    */
}
