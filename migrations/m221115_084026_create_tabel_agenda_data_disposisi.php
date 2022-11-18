<?php

use yii\db\Migration;

/**
 * Class m221115_084026_create_tabel_agenda_data_disposisi
 */
class m221115_084026_create_tabel_agenda_data_disposisi extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('agenda_data_disposisi', [
            'id' => $this->primaryKey(),
            'nama_disposisi' => $this->text()->notNull(),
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
        echo "m221115_084026_create_tabel_agenda_data_disposisi cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_084026_create_tabel_agenda_data_disposisi cannot be reverted.\n";

        return false;
    }
    */
}
