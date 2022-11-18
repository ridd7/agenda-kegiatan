<?php

use yii\db\Migration;

/**
 * Class m221115_084106_create_tabel_agenda_jadwal_rapat
 */
class m221115_084106_create_tabel_agenda_jadwal_rapat extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('jadwal_rapat', [
            'id' => $this->primaryKey(),
            'id_kegiatan' => $this->integer(),
            'waktu_mulai' => $this->integer()->notNull(),
            'waktu_selesai' => $this->integer()->notNull(),
            'id_tempat' => $this->integer()->notNull(),
            'jumlah_peserta' => $this->integer()->notNull(),
            'catatan' => $this->text(),
            'status' => $this->integer(),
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
        echo "m221115_084106_create_tabel_agenda_jadwal_rapat cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_084106_create_tabel_agenda_jadwal_rapat cannot be reverted.\n";

        return false;
    }
    */
}
