<?php

use yii\db\Migration;

/**
 * Class m230103_100044_update_tabel_agenda
 */
class m230103_100044_update_tabel_agenda extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('agenda_kegiatan','no_surat_bappeda',$this->text());
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m230103_100044_update_tabel_agenda cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m230103_100044_update_tabel_agenda cannot be reverted.\n";

        return false;
    }
    */
}
