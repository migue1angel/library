<?php

namespace backend\controllers;

use backend\models\OrderSearch;
use common\models\Order;
use common\models\OrderItem;
use Yii;
use yii\db\Exception;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class OrderController extends Controller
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
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'],
                ],
            ],
        ];
    }

    public function actionIndex(): string
    {
        $searchModel = new OrderSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView(int $id): string
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    public function actionCreate()
    {
        $order = new Order();
        $items = [new OrderItem()];

        if (Yii::$app->request->isPost) {
            $order->load(Yii::$app->request->post());
            $items = [];
            $postOrderItems = Yii::$app->request->post('OrderItem');
            foreach ($postOrderItems as $i => $data) {
                $items[$i] = new OrderItem();
            }
            OrderItem::loadMultiple($items, Yii::$app->request->post());
            $orderValid = $order->validate();
            $itemsValid = OrderItem::validateMultiple($items);

            if ($orderValid && $itemsValid) {
                $transaction = Yii::$app->db->beginTransaction();
                try {
                    if (!$order->save()) {
                        throw  new \RuntimeException(('Failed to save order'));
                    }
                    foreach ($items as $item) {
                        $item->order_id = $order->id;
                        if (!$item->save()) {
                            throw  new \RuntimeException(('Failed to save order item'));
                        }
                    }
                    $transaction->commit();
                    return $this->redirect(['view', 'id' => $order->id]);
                } catch (\Throwable $e) {
                    $transaction->rollBack();
                    throw $e;
                }
            }
        }
        return $this->render('create', [
            'order' => $order,
            'items' => $items
        ]);
    }

    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    private function findModel(int $id): Order
    {
        if (($model = Order::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested order does not exist.');
    }
}
