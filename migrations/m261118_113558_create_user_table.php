<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%user}}`.
 */
class m261118_113558_create_user_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%user}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(60)->notNull(),
            'email' => $this->string(50)->notNull()->unique(),
            'password' => $this->string()->notNull(),
            'role' => $this->string(5)->notNull()->defaultValue('user'),
        ]);

        $this->insert('{{%user}}', [
            'name' => 'Админ',
            'email' => 'admin@admin.com',
            'password' => Yii::$app->getSecurity()->generatePasswordHash('admin'),
            'role' => 'admin',
        ]);

        $this->insert('{{%user}}', [
            'name' => 'Пользователь',
            'email' => 'user@admin.com',
            'password' => Yii::$app->getSecurity()->generatePasswordHash('user'),
            'role' => 'user',
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%user}}');
    }
}
