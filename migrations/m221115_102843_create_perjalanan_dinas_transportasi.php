<?php

use yii\db\Migration;

/**
 * Class m221115_102843_create_perjalanan_dinas_transportasi
 */
class m221115_102843_create_perjalanan_dinas_transportasi extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('perjalanan_dinas_transportasi', [
            'id' => $this->primaryKey(),
            'nama_transportasi' => $this->string()->notNull(),
            'jenis_transportasi' => $this->string(150)->notNull(),
            'harga_satuan' => $this->integer(),
            'pajak' => $this->integer(),
            'kode_booking' => $this->string(),
            'kode_perjalanan' => $this->string(),
            'no_tiket' => $this->string(),
            'keberangkatan' => $this->text(),
            'kedatangan' => $this->text(),
            'tgl_berangkat' => $this->integer(),
            'tgl_tiba' => $this->integer(),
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
        echo "m221115_102843_create_perjalanan_dinas_transportasi cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_102843_create_perjalanan_dinas_transportasi cannot be reverted.\n";

        return false;
    }
    */
}
