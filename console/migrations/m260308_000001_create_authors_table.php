<?php

use yii\db\Migration;

/**
 * Creates authors table for catalog metadata.
 */
class m260308_000001_create_authors_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%authors}}', [
            'id' => $this->primaryKey(),
            'name' => $this->string(255)->notNull(),
            'bio' => $this->text(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-authors-name', '{{%authors}}', 'name');
    }

    public function safeDown(): void
    {
        $this->dropTable('{{%authors}}');
    }
}
