<?php

namespace frontend\controllers;

use common\models\Author;
use common\models\Book;
use common\models\Category;
use common\models\Review;
use frontend\models\BookSearch;
use frontend\models\ReviewForm;
use Yii;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

class CatalogController extends Controller
{
    public function behaviors(): array
    {
        return [
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'view' => ['GET', 'POST'],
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
            'authors' => Author::find()->orderBy(['name' => SORT_ASC])->all(),
            'categories' => Category::find()->orderBy(['name' => SORT_ASC])->all(),
        ]);
    }

    public function actionView(int $id)
    {
        $book = $this->findModel($id);
        $reviewForm = new ReviewForm();

        if (Yii::$app->request->isPost && !Yii::$app->user->isGuest) {
            if ($reviewForm->load(Yii::$app->request->post()) && $reviewForm->validate()) {
                $review = new Review();
                $review->book_id = $book->id;
                $review->user_id = Yii::$app->user->id;
                $review->rating = $reviewForm->rating;
                $review->comment = $reviewForm->comment;
                if ($review->save()) {
                    Yii::$app->session->setFlash('success', 'Review submitted.');
                    return $this->redirect(['view', 'id' => $book->id]);
                }
                Yii::$app->session->setFlash('error', 'Unable to save your review.');
            }
        }

        return $this->render('view', [
            'model' => $book,
            'reviewForm' => $reviewForm,
        ]);
    }

    private function findModel(int $id): Book
    {
        $model = Book::find()->where(['id' => $id])->active()->one();
        if ($model !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested book does not exist.');
    }
}
