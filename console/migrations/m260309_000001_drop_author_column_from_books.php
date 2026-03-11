<?php

use yii\db\Migration;

/**
 * Drops legacy author column from books (replaced by author_id).
 */
class m260309_000001_drop_author_column_from_books extends Migration
{
    public function safeUp(): void
    {
        $this->dropColumn('{{%books}}', 'author');
    }

    public function safeDown(): void
    {
        $this->addColumn('{{%books}}', 'author', $this->string(255)->notNull()->defaultValue('Unknown'));
    }
}
