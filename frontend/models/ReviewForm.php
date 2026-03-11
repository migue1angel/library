<?php

namespace frontend\models;

use yii\base\Model;

class ReviewForm extends Model
{
    public int $rating = 5;
    public ?string $comment = null;

    public function rules(): array
    {
        return [
            [['rating'], 'required'],
            [['rating'], 'integer', 'min' => 1, 'max' => 5],
            [['comment'], 'string'],
        ];
    }

    public function attributeLabels(): array
    {
        return [
            'rating' => 'Rating',
            'comment' => 'Comment',
        ];
    }
}
