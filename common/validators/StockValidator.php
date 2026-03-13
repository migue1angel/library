<?php

namespace common\validators;

use common\models\Book;
use yii\validators\Validator;

class StockValidator extends Validator
{

    public function validateAttribute($model, $attribute)
    {
        $book = Book::findOne($model->book_id);
        if ($book === null ) {
            $model->addError($attribute, 'Book not found.');
        }
        if ($book->stock < $model->$attribute ) {
            $model->addError($attribute, "Only {$book->stock} units available for {$book->title}.");
        }
    }
}