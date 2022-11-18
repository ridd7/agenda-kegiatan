<?php

use yii\db\Migration;

/**
 * Class m221115_084050_create_tabel_agenda_file
 */
class m221115_084050_create_tabel_agenda_file extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('agenda_file', [
            'id' => $this->primaryKey(),
            'id_kegiatan' => $this->integer(),
            'nama_file' => $this->string(),
            'nama_file_asli' => $this->string(),
            'mime_type' => $this->string(20),
            'keterangan' => $this->string(20),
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
        echo "m221115_084050_create_tabel_agenda_file cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_084050_create_tabel_agenda_file cannot be reverted.\n";

        return false;
    }
    */
}
