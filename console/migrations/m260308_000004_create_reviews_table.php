<?php

use yii\db\Migration;

/**
 * Stores book reviews and ratings.
 */
class m260308_000004_create_reviews_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%reviews}}', [
            'id' => $this->primaryKey(),
            'book_id' => $this->integer()->notNull(),
            'user_id' => $this->integer()->notNull(),
            'rating' => $this->smallInteger()->notNull(),
            'comment' => $this->text(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-reviews-book_id', '{{%reviews}}', 'book_id');
        $this->createIndex('idx-reviews-user_id', '{{%reviews}}', 'user_id');
        $this->createIndex('ux-reviews-book-user', '{{%reviews}}', ['book_id', 'user_id'], true);

        $this->addForeignKey(
            'fk-reviews-book_id',
            '{{%reviews}}',
            'book_id',
            '{{%books}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-reviews-user_id',
            '{{%reviews}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-reviews-user_id', '{{%reviews}}');
        $this->dropForeignKey('fk-reviews-book_id', '{{%reviews}}');
        $this->dropTable('{{%reviews}}');
    }
}
