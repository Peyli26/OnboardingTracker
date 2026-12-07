<?php

use yii\db\Migration;

/**
 * Handles the creation of table `{{%progress}}`.
 */
class m261118_140708_create_progress_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%progress}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'module_id' => $this->integer()->notNull(),
            'completed' => $this->boolean()->notNull()->defaultValue(0),
        ]);

        $this->addForeignKey(
            'fk-progress-user_id',
            '{{%progress}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE'
        );

        $this->addForeignKey(
            'fk-progress-category_id',
            '{{%progress}}',
            'module_id',
            '{{%modules}}',
            'id',
            'CASCADE'
        );

    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%progress}}');
    }
}
