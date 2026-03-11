<?php

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Order ActiveRecord.
 *
 * @property int $id
 * @property int $user_id
 * @property int $status
 * @property float $total
 * @property string $shipping_name
 * @property string $shipping_phone
 * @property string $shipping_address1
 * @property string|null $shipping_address2
 * @property string $shipping_city
 * @property string|null $shipping_state
 * @property string $shipping_postal_code
 * @property string $shipping_country
 * @property string $payment_method
 * @property int $created_at
 * @property int $updated_at
 *
 * @property OrderItem[] $items
 * @property User $user
 */
class Order extends ActiveRecord
{
    public const STATUS_PENDING = 0;
    public const STATUS_SHIPPED = 1;
    public const STATUS_DELIVERED = 2;

    public static function tableName(): string
    {
        return '{{%orders}}';
    }

    public function behaviors(): array
    {
        return [
            TimestampBehavior::class,
        ];
    }

    public function rules(): array
    {
        return [
            [
                [
                    'user_id',
                    'shipping_name',
                    'shipping_phone',
                    'shipping_address1',
                    'shipping_city',
                    'shipping_postal_code',
                    'shipping_country',
                    'payment_method',
                ],
                'required',
            ],
            [['user_id', 'status'], 'integer'],
            [['total'], 'number', 'min' => 0],
            [['shipping_name', 'shipping_address1', 'shipping_address2'], 'string', 'max' => 255],
            [['shipping_phone'], 'string', 'max' => 50],
            [['shipping_city', 'shipping_state', 'shipping_country'], 'string', 'max' => 100],
            [['shipping_postal_code'], 'string', 'max' => 30],
            [['payment_method'], 'string', 'max' => 50],
            [['payment_method'], 'in', 'range' => ['card', 'cod']],
            [['status'], 'in', 'range' => array_keys(self::statusList())],
            [['status'], 'default', 'value' => self::STATUS_PENDING],
            [['user_id'], 'exist', 'skipOnError' => true, 'targetClass' => User::class, 'targetAttribute' => ['user_id' => 'id']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'user_id' => 'Customer',
            'status' => 'Status',
            'total' => 'Total',
            'shipping_name' => 'Shipping Name',
            'shipping_phone' => 'Shipping Phone',
            'shipping_address1' => 'Address Line 1',
            'shipping_address2' => 'Address Line 2',
            'shipping_city' => 'City',
            'shipping_state' => 'State',
            'shipping_postal_code' => 'Postal Code',
            'shipping_country' => 'Country',
            'payment_method' => 'Payment Method',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    public static function statusList(): array
    {
        return [
            self::STATUS_PENDING => 'Pending',
            self::STATUS_SHIPPED => 'Shipped',
            self::STATUS_DELIVERED => 'Delivered',
        ];
    }

    public function getStatusLabel(): string
    {
        return self::statusList()[$this->status] ?? 'Unknown';
    }

    public function getItems()
    {
        return $this->hasMany(OrderItem::class, ['order_id' => 'id']);
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id' => 'user_id']);
    }
}
