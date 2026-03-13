<?php

namespace backend\controllers;

use backend\models\BookSearch;
use common\models\Author;
use common\models\Book;
use common\models\Category;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class BookController extends Controller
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
        $searchModel = new BookSearch();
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
        $model = new Book(['scenario' => Book::SCENARIO_CREATE]);
        $authors = Author::find()->select(['name', 'id'])->indexBy('id')->column();
        $categories = Category::find()->select(['name', 'id'])->indexBy('id')->column();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'authors' => $authors,
            'categories' => $categories,
        ]);
    }

    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);
        if (Yii::$app->user->can('admin')) {
            $model->scenario = Book::SCENARIO_ADMIN;
        } else {
            $model->scenario = Book::SCENARIO_UPDATE;
        }

        $authors = Author::find()->select(['name', 'id'])->indexBy('id')->column();
        $categories = Category::find()->select(['name', 'id'])->indexBy('id')->column();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('update', [
            'model' => $model,
            'authors' => $authors,
            'categories' => $categories,
        ]);
    }

    public function actionDelete(int $id)
    {
        $model = $this->findModel($id);
        $model->delete();

        $errors = $model->getFirstErrors();
        if ($errors) {
            // error real — ej: tiene órdenes activas
            Yii::$app->session->setFlash('error', implode(' ', $errors));
        } else {
            // éxito — ya sea delete real o soft delete
            Yii::$app->session->setFlash('success', 'Book deleted successfully.');
        }

        return $this->redirect(['index']);
    }

    private function findModel(int $id): Book
    {
        if (($model = Book::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested book does not exist.');
    }
}
