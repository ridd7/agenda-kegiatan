<?php

use yii\db\Migration;

/**
 * Class m221115_084201_create_tabel_wilayah_propinsi
 */
class m221115_084201_create_tabel_wilayah_propinsi extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('wilayah_propinsi', [
            'id' => $this->primaryKey()->notNull(),
            'kd_provinsi' => $this->tinyInteger()->notNull(),
            'provinsi' => $this->string(200)->notNull(),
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
        echo "m221115_084201_create_tabel_wilayah_propinsi cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_084201_create_tabel_wilayah_propinsi cannot be reverted.\n";

        return false;
    }
    */
}
