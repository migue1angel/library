<?php

namespace common\fixtures;

use common\models\Author;
use yii\test\ActiveFixture;

class AuthorFixture extends ActiveFixture
{
    public $modelClass = Author::class;
    public $dataFile = '@common/tests/_data/author.php';
}
