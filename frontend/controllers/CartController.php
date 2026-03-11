<?php

namespace frontend\controllers;

use common\models\Book;
use frontend\models\Cart;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class CartController extends Controller
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'add' => ['POST'],
                    'update' => ['POST'],
                    'remove' => ['POST'],
                    'clear' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $cart = new Cart();

        return $this->render('index', [
            'cart' => $cart,
            'items' => $cart->getItems(),
            'total' => $cart->getTotal(),
        ]);
    }

    public function actionAdd(int $id)
    {
        if (Book::find()->where(['id' => $id, 'status' => Book::STATUS_ACTIVE])->exists() === false) {
            throw new NotFoundHttpException('Book not found.');
        }

        $quantity = (int) Yii::$app->request->post('quantity', 1);
        if ($quantity < 1) {
            $quantity = 1;
        }

        $cart = new Cart();
        $cart->add($id, $quantity);
        Yii::$app->session->setFlash('success', 'Book added to cart.');

        return $this->redirect(['index']);
    }

    public function actionUpdate()
    {
        $cart = new Cart();
        $quantities = (array) Yii::$app->request->post('quantities', []);
        foreach ($quantities as $bookId => $quantity) {
            $cart->update((int) $bookId, (int) $quantity);
        }

        Yii::$app->session->setFlash('success', 'Cart updated.');
        return $this->redirect(['index']);
    }

    public function actionRemove(int $id)
    {
        $cart = new Cart();
        $cart->remove($id);

        return $this->redirect(['index']);
    }

    public function actionClear()
    {
        $cart = new Cart();
        $cart->clear();

        return $this->redirect(['index']);
    }
}
