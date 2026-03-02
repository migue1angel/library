<?php

namespace frontend\models;

use common\models\Book;
use yii\base\Model;
use yii\data\ActiveDataProvider;

/**
 * Clase generada siguiendo el capítulo “Search Models”. Extiende al AR para añadir filtros dinámicos
 * que se alimentan desde `GridView`.
 */
class BookSearch extends Book
{
    public function rules(): array
    {
        return [
            [['id', 'status'], 'integer'],
            [['title', 'author', 'published_at'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        // Reusamos los escenarios del modelo padre; no necesitamos variaciones aquí.
        return Model::scenarios();
    }

    /**
     * Recibe los parámetros de consulta (`$_GET`) y devuelve un ActiveDataProvider listo para GridView.
     * Aquí se aplican los filtros descritos en la guía (andFilterWhere para búsquedas opcionales).
     */
    public function search(array $params): ActiveDataProvider
    {
        // Query base; se enriquecerá con filtros más abajo.
        $query = Book::find();

        // ActiveDataProvider implementa el patrón descrito en "Data Providers": lista modelos + paginación.
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['created_at' => SORT_DESC]],
            'pagination' => ['pageSize' => 20],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            $query->where('0=1'); // Evita mostrar resultados cuando el filtro es inválido.
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'status' => $this->status,
            'published_at' => $this->published_at,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'author', $this->author]); // Filtros parciales para búsquedas rápidas.

        return $dataProvider;
    }
}
