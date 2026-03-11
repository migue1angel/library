<?php

namespace frontend\controllers;

use common\models\Author;
use common\models\Book;
use common\models\Category;
use frontend\models\BookSearch;
use Yii;
use yii\filters\AccessControl;
use yii\filters\VerbFilter;
use yii\web\Controller;
use yii\web\NotFoundHttpException;

/**
 * Controlador CRUD generado a mano siguiendo el capítulo "Creating CRUD".
 * Cada acción coordina un paso del flujo MVC: instancia modelos, valida entrada y renderiza vistas.
 */
class BookController extends Controller
{
    /**
     * behaviors() replica la sección "Filtering Controllers" de la guía: encadenamos filtros declarativos
     * para no repetir chequeos en cada acción.
     */
    public function behaviors(): array
    {
        return [
            'access' => [
                'class' => AccessControl::class,
                'only' => ['create', 'update', 'delete'],
                'rules' => [
                    [
                        'allow' => true,
                        'roles' => ['@'], // Solo usuarios autenticados pueden mutar datos.
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::class,
                'actions' => [
                    'delete' => ['POST'], // Previene borrados vía GET/CSRF.
                ],
            ],
        ];
    }

    /**
     * Lista libros usando `ActiveDataProvider`, lo que habilita paginación y sorting automáticos.
     */
    public function actionIndex(): string
    {
        // SearchModel encapsula filtros provenientes de la query string.
        $searchModel = new BookSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Renderiza un registro puntual; se reutiliza para mostrar el resultado de create/update (post-redirect-get).
     */
    public function actionView(int $id): string
    {
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Crea un registro nuevo cargando datos del request POST. La guía recomienda este patrón:
     * `load()` + `save()` + redirección cuando la validación pasa.
     */
    public function actionCreate()
    {
        $model = new Book();

        $authors = Author::find()->select(['name', 'id'])->indexBy('id')->column();
        $categories = Category::find()->select(['name', 'id'])->indexBy('id')->column();

        if ($model->load(Yii::$app->request->post()) && $model->save()) {
            // Redirige al detalle para reforzar el flujo clásico del CRUD.
            return $this->redirect(['view', 'id' => $model->id]);
        }

        return $this->render('create', [
            'model' => $model,
            'authors' => $authors,
            'categories' => $categories,
        ]);
    }

    /**
     * Igual patrón que create pero cargando una instancia existente. Muestra cómo ActiveRecord diferencia
     * insert/update dependiendo de si `isNewRecord` es falso.
     */
    public function actionUpdate(int $id)
    {
        $model = $this->findModel($id);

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

    /**
     * Borra respetando VerbFilter (solo POST). Tras eliminar se redirige al listado, evitando reenvíos.
     */
    public function actionDelete(int $id)
    {
        $this->findModel($id)->delete();

        return $this->redirect(['index']);
    }

    /**
     * Helper compartido para encapsular `Book::findOne`. Mantiene la excepción en un solo lugar
     * y hace que el resto del controlador permanezca limpio.
     */
    private function findModel(int $id): Book
    {
        if (($model = Book::findOne($id)) !== null) {
            return $model;
        }

        // Todas las acciones que consultan el modelo comparten esta excepción.
        throw new NotFoundHttpException('The requested book does not exist.');
    }
}
