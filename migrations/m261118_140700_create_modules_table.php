<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%modules}}`.
 */
class m261118_140700_create_modules_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%modules}}', [
            'id' => $this->primaryKey(),
            'category_id' => $this->integer()->notNull(),
            'title' => $this->string()->notNull(),
            'description' => $this->string()->notNull(),
            'created_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
            'updated_at' => $this->dateTime()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);

        $this->addForeignKey(
            'fk_category_id',
            '{{%modules}}',
            'category_id',
            '{{%categories}}',
            'id',
            'CASCADE'
        );

        $this->insert('{{%modules}}', [
            'category_id' => 1,
            'title' => 'Тестовый модуль',
            'description' => 'Тестовое описание тестового модуля',
        ]);

        $this->insert('{{%modules}}', [
            'category_id' => 3,
            'title' => 'Тестовый модуль 2',
            'description' => 'Тестовое описание тестового модуля',
        ]);

        $this->insert('{{%modules}}', [
            'category_id' => 2,
            'title' => 'Тестовый модуль 3',
            'description' => 'Тестовое описание тестового модуля',
        ]);

        $this->insert('{{%modules}}', [
            'category_id' => 1,
            'title' => 'Тестовый модуль 4',
            'description' => 'Тестовое описание тестового модуля',
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%modules}}');
    }
}
