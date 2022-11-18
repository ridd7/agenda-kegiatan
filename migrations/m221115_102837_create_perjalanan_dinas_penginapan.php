<?php

use yii\db\Migration;

/**
 * Class m221115_102837_create_perjalanan_dinas_penginapan
 */
class m221115_102837_create_perjalanan_dinas_penginapan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('perjalanan_dinas_penginapan', [
            'id' => $this->primaryKey(),
            'nama_penginapan' => $this->string(),
            'jenis_penginapan' => $this->text(),
            'harga_satuan' => $this->integer(),
            'kode_booking' => $this->string(),
            'tgl_checkin' => $this->integer(),
            'tgl_checkout' => $this->integer(),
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
        echo "m221115_102837_create_perjalanan_dinas_penginapan cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_102837_create_perjalanan_dinas_penginapan cannot be reverted.\n";

        return false;
    }
    */
}
