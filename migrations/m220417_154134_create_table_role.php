<?php

use yii\db\Migration;

/**
 * Class m220417_154134_create_table_role
 */
class m220417_154134_create_table_role extends Migration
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

        $tableName = '{{%role}}';
        if ($this->db->getTableSchema($tableName, true) === null)
        {
            $this->createTable(
                $tableName,
                [
                    'role_id' => $this->primaryKey(),
                    'role_name' => $this->string(150)->notNull(),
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
        echo "m220417_154134_create_table_role cannot be reverted.\n";

        return false;
    }
}
