<?php

use yii\db\Migration;

/**
 * Class m221115_102756_create_perjalanan_dinas_data_pengeluaran
 */
class m221115_102756_create_perjalanan_dinas_data_pengeluaran extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('perjalanan_dinas_data_pengeluaran', [
            'id' => $this->primaryKey(),
            'nama_pengeluaran' => $this->text()->notNull(),
            'biaya' => $this->integer()->notNull(),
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
        echo "m221115_102756_create_perjalanan_dinas_data_pengeluaran cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_102756_create_perjalanan_dinas_data_pengeluaran cannot be reverted.\n";

        return false;
    }
    */
}
