<?php

namespace backend\models;

use common\models\Book;
use yii\base\Model;
use yii\data\ActiveDataProvider;

class BookSearch extends Book
{
    public ?string $author_name = null;
    public ?string $category_name = null;

    public function rules(): array
    {
        return [
            [['id', 'status', 'author_id', 'category_id'], 'integer'],
            [['title', 'isbn', 'author_name', 'category_name'], 'safe'],
        ];
    }

    public function scenarios(): array
    {
        return Model::scenarios();
    }

    public function search(array $params): ActiveDataProvider
    {
        $query = Book::find()->notDeleted()->joinWith(['author', 'category']);

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => ['defaultOrder' => ['created_at' => SORT_DESC]],
            'pagination' => ['pageSize' => 20],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            $query->where('0=1');
            return $dataProvider;
        }

        $query->andFilterWhere([
            'id' => $this->id,
            'status' => $this->status,
            'author_id' => $this->author_id,
            'category_id' => $this->category_id,
        ]);

        $query->andFilterWhere(['like', 'title', $this->title])
            ->andFilterWhere(['like', 'isbn', $this->isbn])
            ->andFilterWhere(['like', '{{%authors}}.name', $this->author_name])
            ->andFilterWhere(['like', '{{%categories}}.name', $this->category_name]);

        return $dataProvider;
    }
}
