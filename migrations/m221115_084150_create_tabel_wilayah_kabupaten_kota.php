<?php

use yii\db\Migration;

/**
 * Class m221115_084150_create_tabel_wilayah_kabupaten_kota
 */
class m221115_084150_create_tabel_wilayah_kabupaten_kota extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('wilayah_kabupaten_kota', [
            'id' => $this->primaryKey(),
            'provinsi_id' => $this->integer()->notNull(),
            'kd_kabupaten_kota' => $this->tinyInteger()->notNull(),
            'kabupaten_kota' => $this->string()->notNull(),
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
        echo "m221115_084150_create_tabel_wilayah_kabupaten_kota cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_084150_create_tabel_wilayah_kabupaten_kota cannot be reverted.\n";

        return false;
    }
    */
}
