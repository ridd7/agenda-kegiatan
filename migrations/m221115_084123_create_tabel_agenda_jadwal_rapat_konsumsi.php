<?php

use yii\db\Migration;

/**
 * Class m221115_084123_create_tabel_agenda_jadwal_rapat_konsumsi
 */
class m221115_084123_create_tabel_agenda_jadwal_rapat_konsumsi extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('jadwal_rapat_konsumsi', [
            'id' => $this->primaryKey(),
            'id_rapat' => $this->integer(),
            'nama_makanan' => $this->string(100)->notNull(),
            'jenis_makanan' => $this->string(100)->notNull(),
            'satuan' => $this->text()->notNull(),
            'harga_satuan' => $this->integer()->notNull(),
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
        echo "m221115_084123_create_tabel_agenda_jadwal_rapat_konsumsi cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_084123_create_tabel_agenda_jadwal_rapat_konsumsi cannot be reverted.\n";

        return false;
    }
    */
}
