<?php

use yii\db\Migration;

/**
 * Class m221116_034939_update_pegawai
 */
class m221116_034939_update_pegawai extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addForeignKey(
            'bidang_ibfk_1',
            'pegawai',
            'id_bidang',
            'pegawai_bidang',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'jabatan_ibfk_1',
            'pegawai',
            'id_jabatan',
            'pegawai_jabatan',
            'id',
            'CASCADE',
            'CASCADE'
        );

        $this->addForeignKey(
            'golongan_ibfk_1',
            'pegawai',
            'id_golongan',
            'pegawai_golongan',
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
        echo "m221116_034939_update_pegawai cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221116_034939_update_pegawai cannot be reverted.\n";

        return false;
    }
    */
}
