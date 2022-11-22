<?php

use yii\db\Migration;

/**
 * Class m221115_102745_create_perjalanan_dinas
 */
class m221115_102745_create_perjalanan_dinas extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('perjalanan_dinas', [
            'id' => $this->primaryKey(),
            'no_sppd' => $this->text()->notNull(),
            'no_spt' => $this->integer()->notNull(),
            'tgl_spt' => $this->integer()->notNull(),
            'nama_acara' => $this->text(),
            'jlh_hari' => $this->integer()->notNull(),
            'tgl_berangkat' => $this->integer()->notNull(),
            'tgl_kembali' => $this->integer()->notNull(),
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
        echo "m221115_102745_create_perjalanan_dinas cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_102745_create_perjalanan_dinas cannot be reverted.\n";

        return false;
    }
    */
}
