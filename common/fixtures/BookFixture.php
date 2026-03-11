<?php

namespace common\fixtures;

use common\models\Book;
use yii\test\ActiveFixture;

class BookFixture extends ActiveFixture
{
    // Enlaza ActiveRecord y dataset para pruebas/seeders.
    public $modelClass = Book::class;
    public $dataFile = '@common/tests/_data/book.php';
    public $depends = [
        AuthorFixture::class,
        CategoryFixture::class,
    ];
}
