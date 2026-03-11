<?php

use yii\db\Migration;

/**
 * Stores individual items per order.
 */
class m260308_000006_create_order_items_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%order_items}}', [
            'id' => $this->primaryKey(),
            'order_id' => $this->integer()->notNull(),
            'book_id' => $this->integer()->notNull(),
            'quantity' => $this->integer()->notNull(),
            'unit_price' => $this->decimal(10, 2)->notNull()->defaultValue(0),
            'line_total' => $this->decimal(10, 2)->notNull()->defaultValue(0),
        ]);

        $this->createIndex('idx-order_items-order_id', '{{%order_items}}', 'order_id');
        $this->createIndex('idx-order_items-book_id', '{{%order_items}}', 'book_id');

        $this->addForeignKey(
            'fk-order_items-order_id',
            '{{%order_items}}',
            'order_id',
            '{{%orders}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
        $this->addForeignKey(
            'fk-order_items-book_id',
            '{{%order_items}}',
            'book_id',
            '{{%books}}',
            'id',
            'RESTRICT',
            'CASCADE'
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-order_items-book_id', '{{%order_items}}');
        $this->dropForeignKey('fk-order_items-order_id', '{{%order_items}}');
        $this->dropTable('{{%order_items}}');
    }
}
