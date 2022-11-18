<?php

use yii\db\Migration;

/**
 * Class m221115_102831_create_perjalanan_dinas_penghubung
 */
class m221115_102831_create_perjalanan_dinas_penghubung extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('perjalanan_dinas_penghubung', [
            'id' => $this->primaryKey(),
            'id_perjalanan_dinas' => $this->integer()->notNull(),
            'id_penginapan' => $this->integer()->notNull(),
            'id_transportasi' => $this->integer()->notNull(),
            'id_pengeluaran' => $this->integer()->notNull(),
            'id_file' => $this->integer(),
            'id_wilayah' => $this->integer(),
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
        echo "m221115_102831_create_perjalanan_dinas_penghubung cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_102831_create_perjalanan_dinas_penghubung cannot be reverted.\n";

        return false;
    }
    */
}
