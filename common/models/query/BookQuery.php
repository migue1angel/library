<?php

namespace common\models\query;

use common\models\Book;
use \yii\db\ActiveQuery;

class BookQuery extends ActiveQuery
{

    public function active(): static
    {
        return $this->andWhere(['status' => Book::STATUS_ACTIVE]);
    }

    public function notDeleted(): static
    {
        return $this->andWhere(['deleted_at' => null]);
    }

    public function inStock(): static
    {
        return $this->andWhere(['>', 'stock', 0]);
    }

    public function lowStock(int $threshold): static
    {
        return $this->andWhere(['<', 'stock', $threshold]);
    }

    public function byCategory(int $categoryId): static
    {
        return $this->andWhere(['category_id' => $categoryId]);
    }
}