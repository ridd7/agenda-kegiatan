<?php

use yii\db\Migration;

/**
 * Class m220417_154520_create_table_todo_list
 */
class m220417_154520_create_table_todo_list extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $tableOptions = null;
        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        $tableName = '{{%todo_list}}';
        if ($this->db->getTableSchema($tableName, true) === null)
        {
            $this->createTable(
                $tableName,
                [
                    'id' => $this->primaryKey(),
                    'todo' => $this->text()->notNull(),
                    'tgl_input' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP')->notNull(),
                    'tempat' => $this->string(255)->notNull(),
                    'tgl_deadline' => $this->timestamp(),
                    'jam' => $this->string(100)->notNull(),
                    'no_surat' => $this->text()->notNull(),
                    'asal_surat' => $this->text()->notNull(),
                    'no_surat_bappeda' => $this->text(),
                    'disposisi' => "ENUM('Kabid Data Monitoring dan Evaluasi','Kabid Ekonomi','Kabid Sosial Budaya','Kabid Fisik dan Tata Ruang','Sekretaris', '')",
                    'disposisi2' => "ENUM('Kabid Data Monitoring dan Evaluasi','Kabid Ekonomi','Kabid Sosial Budaya','Kabid Fisik dan Tata Ruang','Sekretaris', '')",
                    'disposisi3' => "ENUM('Kabid Data Monitoring dan Evaluasi','Kabid Ekonomi','Kabid Sosial Budaya','Kabid Fisik dan Tata Ruang','Sekretaris', '')",
                    'disposisi4' => "ENUM('Kabid Data Monitoring dan Evaluasi','Kabid Ekonomi','Kabid Sosial Budaya','Kabid Fisik dan Tata Ruang','Sekretaris', '')",
                    'disposisi5' => "ENUM('Kabid Data Monitoring dan Evaluasi','Kabid Ekonomi','Kabid Sosial Budaya','Kabid Fisik dan Tata Ruang','Sekretaris', '')",
                    'catatan' => $this->text()->notNull(),
                ],
                $tableOptions
            );
        }
        else
        {
            echo $tableName." sudah ada.\n";
            return true;
        }
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220417_154520_create_table_todo_list cannot be reverted.\n";

        return false;
    }
}
