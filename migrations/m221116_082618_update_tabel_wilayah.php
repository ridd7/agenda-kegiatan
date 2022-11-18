<?php

use yii\db\Migration;

/**
 * Class m221116_082618_update_tabel_wilayah
 */
class m221116_082618_update_tabel_wilayah extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addForeignKey(
            'wilayah_ibfk_1',
            'wilayah_kabupaten_kota',
            'provinsi_id',
            'wilayah_propinsi',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221116_082618_update_tabel_wilayah cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221116_082618_update_tabel_wilayah cannot be reverted.\n";

        return false;
    }
    */
}
