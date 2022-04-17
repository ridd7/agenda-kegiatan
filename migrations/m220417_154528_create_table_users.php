<?php

use yii\db\Migration;

/**
 * Class m220417_154528_create_table_users
 */
class m220417_154528_create_table_users extends Migration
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

        $tableName = '{{%users}}';
        if ($this->db->getTableSchema($tableName, true) === null)
        {
            $this->createTable(
                $tableName,
                [
                    'id' => $this->primaryKey(),
                    'role_id' => $this->integer()->notNull(),
                    'first_name' => $this->string(255)->notNull(),
                    'last_name' => $this->string(255)->notNull(),
                    'username' => $this->string(255)->notNull(),
                    'email' => $this->string(255)->notNull(),
                    'password' => $this->string(255)->notNull(),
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
        echo "m220417_154528_create_table_users cannot be reverted.\n";

        return false;
    }
}
