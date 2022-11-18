<?php

use yii\db\Migration;

/**
 * Class m221116_072638_update_tabel_user
 */
class m221116_072638_update_tabel_user extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('user', 'id_pegawai', 'integer');
        $this->addColumn('user', 'created_by', 'integer');
        $this->addColumn('user', 'updated_by', 'integer');
        $this->addForeignKey(
            'pegawai_user_ibfk_1',
            'user',
            'id_pegawai',
            'pegawai',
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
        echo "m221116_072638_update_tabel_user cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221116_072638_update_tabel_user cannot be reverted.\n";

        return false;
    }
    */
}
