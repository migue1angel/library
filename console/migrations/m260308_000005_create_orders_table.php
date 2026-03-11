<?php

use yii\db\Migration;

/**
 * Stores checkout orders.
 */
class m260308_000005_create_orders_table extends Migration
{
    public function safeUp(): void
    {
        $this->createTable('{{%orders}}', [
            'id' => $this->primaryKey(),
            'user_id' => $this->integer()->notNull(),
            'status' => $this->smallInteger()->notNull()->defaultValue(0),
            'total' => $this->decimal(10, 2)->notNull()->defaultValue(0),
            'shipping_name' => $this->string(255)->notNull(),
            'shipping_phone' => $this->string(50)->notNull(),
            'shipping_address1' => $this->string(255)->notNull(),
            'shipping_address2' => $this->string(255),
            'shipping_city' => $this->string(100)->notNull(),
            'shipping_state' => $this->string(100),
            'shipping_postal_code' => $this->string(30)->notNull(),
            'shipping_country' => $this->string(100)->notNull(),
            'payment_method' => $this->string(50)->notNull(),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        $this->createIndex('idx-orders-user_id', '{{%orders}}', 'user_id');
        $this->createIndex('idx-orders-status', '{{%orders}}', 'status');

        $this->addForeignKey(
            'fk-orders-user_id',
            '{{%orders}}',
            'user_id',
            '{{%user}}',
            'id',
            'CASCADE',
            'CASCADE'
        );
    }

    public function safeDown(): void
    {
        $this->dropForeignKey('fk-orders-user_id', '{{%orders}}');
        $this->dropTable('{{%orders}}');
    }
}
