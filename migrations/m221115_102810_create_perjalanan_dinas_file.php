<?php

use yii\db\Migration;

/**
 * Class m221115_102810_create_perjalanan_dinas_file
 */
class m221115_102810_create_perjalanan_dinas_file extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('perjalanan_dinas_file', [
            'id' => $this->primaryKey(),
            'nama_file' => $this->string(220),
            'nama_file_asli' => $this->string(),
            'mime_type' => $this->string(200),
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
        echo "m221115_102810_create_perjalanan_dinas_file cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_102810_create_perjalanan_dinas_file cannot be reverted.\n";

        return false;
    }
    */
}
