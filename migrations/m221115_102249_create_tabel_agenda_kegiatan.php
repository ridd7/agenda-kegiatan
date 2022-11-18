<?php

use yii\db\Migration;

/**
 * Class m221115_102249_create_tabel_agenda_kegiatan
 */
class m221115_102249_create_tabel_agenda_kegiatan extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('agenda_kegiatan', [
            'id' => $this->primaryKey(),
            'nama_rapat' => $this->text()->notNull(),
            'tgl_kegiatan' => $this->integer()->notNull(),
            'tempat' => $this->string(200)->notNull(),
            'no_surat' => $this->text()->notNull(),
            'asal_surat' => $this->text()->notNull(),
            'no_surat_bappeda' => $this->text()->notNull(),
            'catatan' => $this->text(),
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
        echo "m221115_102249_create_tabel_agenda_kegiatan cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221115_102249_create_tabel_agenda_kegiatan cannot be reverted.\n";

        return false;
    }
    */
}
