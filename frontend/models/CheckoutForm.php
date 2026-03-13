<?php

namespace frontend\models;

use yii\base\Model;

class CheckoutForm extends Model
{
    public string $shipping_name = '';
    public string $shipping_phone = '';
    public string $shipping_address1 = '';
    public ?string $shipping_address2 = null;
    public string $shipping_city = '';
    public ?string $shipping_state = null;
    public string $shipping_postal_code = '';
    public string $shipping_country = '';
    public string $payment_method = '';
    public string $card_number = '';

    public function rules(): array
    {
        return [
            [
                [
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
            ['card_number', 'required',
                'when' => function ($model) {
                    return $model->payment_method == 'card';
                },
                'whenClient' => "function (attribute, value){
                return $('#checkoutform-payment_method').val() === 'card'}"
            ],
            [['shipping_address2', 'shipping_state'], 'safe'],
            [['shipping_name', 'shipping_address1', 'shipping_address2'], 'string', 'max' => 255],
            [['shipping_phone'], 'string', 'max' => 50],
            [['shipping_city', 'shipping_state', 'shipping_country'], 'string', 'max' => 100],
            [['shipping_postal_code'], 'string', 'max' => 30],
            [['payment_method'], 'string', 'max' => 50],
            [['payment_method'], 'in', 'range' => ['card', 'cod']],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'shipping_name' => 'Full Name',
            'shipping_phone' => 'Phone',
            'shipping_address1' => 'Address Line 1',
            'shipping_address2' => 'Address Line 2',
            'shipping_city' => 'City',
            'shipping_state' => 'State',
            'shipping_postal_code' => 'Postal Code',
            'shipping_country' => 'Country',
            'payment_method' => 'Payment Method',
        ];
    }
}
