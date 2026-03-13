<?php

namespace common\models;

use common\validators\StockValidator;
use yii\db\ActiveRecord;

/**
 * OrderItem ActiveRecord.
 *
 * @property int $id
 * @property int $order_id
 * @property int $book_id
 * @property int $quantity
 * @property float $unit_price
 * @property float $line_total
 *
 * @property Book $book
 * @property Order $order
 */
class OrderItem extends ActiveRecord
{
    public static function tableName(): string
    {
        return '{{%order_items}}';
    }

    public function rules(): array
    {
        return [
            [['order_id', 'book_id', 'quantity'], 'required'],
            [['order_id', 'book_id', 'quantity'], 'integer'],
            [['unit_price', 'line_total'], 'number', 'min' => 0],
            [['quantity'], 'integer', 'min' => 1],
            [['quantity'], StockValidator::class],
            [['order_id'], 'exist', 'skipOnError' => true, 'targetClass' => Order::class, 'targetAttribute' => ['order_id' => 'id']],
            [['book_id'], 'exist', 'skipOnError' => true, 'targetClass' => Book::class, 'targetAttribute' => ['book_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'order_id' => 'Order',
            'book_id' => 'Book',
            'quantity' => 'Quantity',
            'unit_price' => 'Unit Price',
            'line_total' => 'Line Total',
        ];
    }

    public function getBook()
    {
        return $this->hasOne(Book::class, ['id' => 'book_id']);
    }

    public function getOrder()
    {
        return $this->hasOne(Order::class, ['id' => 'order_id']);
    }
}
