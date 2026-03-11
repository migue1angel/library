<?php

namespace frontend\controllers;

use common\models\Book;
use common\models\Order;
use common\models\OrderItem;
use frontend\models\Cart;
use frontend\models\CheckoutForm;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\ServerErrorHttpException;

class CheckoutController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex()
    {
        $cart = new Cart();
        if ($cart->getCount() === 0) {
            Yii::$app->session->setFlash('warning', 'Your cart is empty.');
            return $this->redirect(['catalog/index']);
        }

        $form = new CheckoutForm();
        if ($form->load(Yii::$app->request->post()) && $form->validate()) {
            $transaction = Yii::$app->db->beginTransaction();
            try {
                $order = new Order();
                $order->user_id = Yii::$app->user->id;
                $order->status = Order::STATUS_PENDING;
                $order->total = $cart->getTotal();
                $order->shipping_name = $form->shipping_name;
                $order->shipping_phone = $form->shipping_phone;
                $order->shipping_address1 = $form->shipping_address1;
                $order->shipping_address2 = $form->shipping_address2;
                $order->shipping_city = $form->shipping_city;
                $order->shipping_state = $form->shipping_state;
                $order->shipping_postal_code = $form->shipping_postal_code;
                $order->shipping_country = $form->shipping_country;
                $order->payment_method = $form->payment_method;

                if (!$order->save()) {
                    throw new ServerErrorHttpException('Unable to create order.');
                }

                foreach ($cart->getItems() as $item) {
                    $book = Book::findOne($item->book->id);
                    if ($book === null || $book->stock < $item->quantity) {
                        throw new ServerErrorHttpException('Stock not available for all items.');
                    }

                    $orderItem = new OrderItem();
                    $orderItem->order_id = $order->id;
                    $orderItem->book_id = $book->id;
                    $orderItem->quantity = $item->quantity;
                    $orderItem->unit_price = $book->price;
                    $orderItem->line_total = $item->getLineTotal();
                    if (!$orderItem->save()) {
                        throw new ServerErrorHttpException('Unable to save order items.');
                    }

                    $book->stock -= $item->quantity;
                    if (!$book->save(false)) {
                        throw new ServerErrorHttpException('Unable to update stock.');
                    }
                }

                $transaction->commit();
                $cart->clear();
                Yii::$app->session->setFlash('success', 'Order placed successfully.');
                return $this->redirect(['profile/order', 'id' => $order->id]);
            } catch (\Throwable $e) {
                $transaction->rollBack();
                Yii::$app->session->setFlash('error', $e->getMessage());
            }
        }

        return $this->render('index', [
            'model' => $form,
            'cart' => $cart,
            'items' => $cart->getItems(),
            'total' => $cart->getTotal(),
        ]);
    }
}
