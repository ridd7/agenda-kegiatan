<?php

use yii\db\Migration;

/**
 * Class m221116_035232_update_perjalanan_dinas_penghubung
 */
class m221116_035232_update_perjalanan_dinas_penghubung extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addForeignKey(
            'penghubung_perjadin_ibfk_1',
            'perjalanan_dinas_penghubung',
            'id_perjalanan_dinas',
            'perjalanan_dinas',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'penghubung_penginapan_ibfk_1',
            'perjalanan_dinas_penghubung',
            'id_penginapan',
            'perjalanan_dinas_penginapan',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'penghubung_transportasi_ibfk_1',
            'perjalanan_dinas_penghubung',
            'id_transportasi',
            'perjalanan_dinas_transportasi',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'penghubung_pengeluaran_ibfk_1',
            'perjalanan_dinas_penghubung',
            'id_pengeluaran',
            'perjalanan_dinas_data_pengeluaran',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'penghubung_file_ibfk_1',
            'perjalanan_dinas_penghubung',
            'id_file',
            'perjalanan_dinas_file',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'penghubung_wilayah_ibfk_1',
            'perjalanan_dinas_penghubung',
            'id_wilayah',
            'wilayah_kabupaten_kota',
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
        echo "m221116_035232_update_perjalanan_dinas_penghubung cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221116_035232_update_perjalanan_dinas_penghubung cannot be reverted.\n";

        return false;
    }
    */
}
