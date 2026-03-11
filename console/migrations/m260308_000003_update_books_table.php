<?php

use yii\db\Migration;

/**
 * Adds catalog and commerce fields to books.
 */
class m260308_000003_update_books_table extends Migration
{
    public function safeUp(): void
    {
        $this->addColumn('{{%books}}', 'isbn', $this->string(32));
        $this->addColumn('{{%books}}', 'price', $this->decimal(10, 2)->notNull()->defaultValue(0));
        $this->addColumn('{{%books}}', 'stock', $this->integer()->notNull()->defaultValue(0));
        $this->addColumn('{{%books}}', 'cover_image', $this->string(255));
        $this->addColumn('{{%books}}', 'description', $this->text());
        $this->addColumn('{{%books}}', 'author_id', $this->integer());
        $this->addColumn('{{%books}}', 'category_id', $this->integer());

        $this->createIndex('ux-books-isbn', '{{%books}}', 'isbn', true);
        $this->createIndex('idx-books-author_id', '{{%books}}', 'author_id');
        $this->createIndex('idx-books-category_id', '{{%books}}', 'category_id');

        // Ensure existing rows have valid foreign keys and ISBN values.
        $this->insert('{{%authors}}', [
            'name' => 'Unknown Author',
            'bio' => null,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        $authorId = $this->db->getLastInsertID();

        $this->insert('{{%categories}}', [
            'name' => 'General',
            'slug' => 'general',
            'description' => null,
            'created_at' => time(),
            'updated_at' => time(),
        ]);
        $categoryId = $this->db->getLastInsertID();

        $this->update('{{%books}}', [
            'author_id' => $authorId,
            'category_id' => $categoryId,
        ]);

        $this->execute("UPDATE {{%books}} SET isbn = CONCAT('ISBN-', id) WHERE isbn IS NULL");

        $this->alterColumn('{{%books}}', 'isbn', $this->string(32)->notNull());
        $this->alterColumn('{{%books}}', 'author_id', $this->integer()->notNull());
        $this->alterColumn('{{%books}}', 'category_id', $this->integer()->notNull());

        $this->addForeignKey(
            'fk-books-author_id',
            '{{%books}}',
            'author_id',
            '{{%authors}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-books-category_id',
            '{{%books}}',
            'category_id',
            '{{%categories}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-books-author_id', '{{%books}}');
        $this->dropForeignKey('fk-books-category_id', '{{%books}}');

        $this->dropIndex('idx-books-category_id', '{{%books}}');
        $this->dropIndex('idx-books-author_id', '{{%books}}');
        $this->dropIndex('ux-books-isbn', '{{%books}}');

        $this->dropColumn('{{%books}}', 'category_id');
        $this->dropColumn('{{%books}}', 'author_id');
        $this->dropColumn('{{%books}}', 'description');
        $this->dropColumn('{{%books}}', 'cover_image');
        $this->dropColumn('{{%books}}', 'stock');
        $this->dropColumn('{{%books}}', 'price');
        $this->dropColumn('{{%books}}', 'isbn');
    }
}
