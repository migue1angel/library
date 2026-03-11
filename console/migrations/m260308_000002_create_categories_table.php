<?php

use yii\db\Migration;

/**
 * Creates categories table for book grouping.
 */
class m260308_000002_create_categories_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%categories}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'slug' => $this->string(255)->notNull(),
            'description' => $this->text(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('ux-categories-slug', '{{%categories}}', 'slug', true);
        $this->createIndex('idx-categories-name', '{{%categories}}', 'name');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%categories}}');
    }
}
