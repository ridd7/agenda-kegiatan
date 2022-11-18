<?php

use yii\db\Migration;

/**
 * Class m221115_084132_create_tabel_agenda_jadwal_rapat_tempat
 */
class m221115_084132_create_tabel_agenda_jadwal_rapat_tempat extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('jadwal_rapat_tempat', [
            'id' => $this->primaryKey(),
            'nama_tempat' => $this->string()->notNull(),
            'maks_peserta' => $this->integer()->notNull(),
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
        echo "m221115_084132_create_tabel_agenda_jadwal_rapat_tempat cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_084132_create_tabel_agenda_jadwal_rapat_tempat cannot be reverted.\n";

        return false;
    }
    */
}
