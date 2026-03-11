<?php

namespace backend\controllers;

use common\models\Book;
use common\models\Order;
use common\models\OrderItem;
use yii\filters\AccessControl;
use yii\web\Controller;

class ReportController extends Controller
{
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['admin', 'seller'],
                    ],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $totalSales = Order::find()->sum('total') ?? 0;
        $ordersByStatus = [
            'pending' => Order::find()->where(['status' => Order::STATUS_PENDING])->count(),
            'shipped' => Order::find()->where(['status' => Order::STATUS_SHIPPED])->count(),
            'delivered' => Order::find()->where(['status' => Order::STATUS_DELIVERED])->count(),
        ];

        $lowStockBooks = Book::find()->where(['<', 'stock', 5])->orderBy(['stock' => SORT_ASC])->limit(10)->all();

        $topSelling = OrderItem::find()
            ->select(['book_id', 'SUM(quantity) AS qty'])
            ->with('book')
            ->groupBy('book_id')
            ->orderBy(['qty' => SORT_DESC])
            ->limit(10)
            ->all();

        return $this->render('index', [
            'totalSales' => (float) $totalSales,
            'ordersByStatus' => $ordersByStatus,
            'lowStockBooks' => $lowStockBooks,
            'topSelling' => $topSelling,
        ]);
    }
}
