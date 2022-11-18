<?php

use yii\db\Migration;

/**
 * Class m221115_084114_create_tabel_agenda_jadwal_rapat_file
 */
class m221115_084114_create_tabel_agenda_jadwal_rapat_file extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('jadwal_rapat_file', [
            'id' => $this->primaryKey(),
            'jadwal_rapat_id' => $this->integer()->notNull(),
            'mime_type' => $this->string(200),
            'nama_file' => $this->string(),
            'nama_file_asli' => $this->string(),
            'keterangan' => $this->text(),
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
        echo "m221115_084114_create_tabel_agenda_jadwal_rapat_file cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_084114_create_tabel_agenda_jadwal_rapat_file cannot be reverted.\n";

        return false;
    }
    */
}
