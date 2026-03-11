<?php

namespace frontend\models;

use common\models\Book;

class CartItem
{
    public Book $book;
    public int $quantity;

    public function __construct(Book $book, int $quantity)
    {
        $this->book = $book;
        $this->quantity = $quantity;
    }

    public function getLineTotal(): float
    {
        return $this->book->price * $this->quantity;
    }
}
