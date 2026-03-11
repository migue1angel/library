<?php

namespace frontend\models;

use common\models\Book;
use Yii;

class Cart
{
    private const SESSION_KEY = 'cart.items';

    public function add(int $bookId, int $quantity = 1): void
    {
        $items = $this->getRawItems();
        $items[$bookId] = ($items[$bookId] ?? 0) + $quantity;
        $this->setRawItems($items);
    }

    public function update(int $bookId, int $quantity): void
    {
        $items = $this->getRawItems();
        if ($quantity <= 0) {
            unset($items[$bookId]);
        } else {
            $items[$bookId] = $quantity;
        }
        $this->setRawItems($items);
    }

    public function remove(int $bookId): void
    {
        $items = $this->getRawItems();
        unset($items[$bookId]);
        $this->setRawItems($items);
    }

    public function clear(): void
    {
        Yii::$app->session->remove(self::SESSION_KEY);
    }

    /**
     * @return CartItem[]
     */
    public function getItems(): array
    {
        $items = $this->getRawItems();
        if ($items === []) {
            return [];
        }

        $books = Book::find()->where(['id' => array_keys($items)])->indexBy('id')->all();
        $cartItems = [];
        foreach ($items as $bookId => $quantity) {
            if (!isset($books[$bookId])) {
                continue;
            }
            $cartItems[] = new CartItem($books[$bookId], (int) $quantity);
        }

        return $cartItems;
    }

    public function getTotal(): float
    {
        $total = 0.0;
        foreach ($this->getItems() as $item) {
            $total += $item->getLineTotal();
        }

        return $total;
    }

    public function getCount(): int
    {
        return array_sum($this->getRawItems());
    }

    private function getRawItems(): array
    {
        return Yii::$app->session->get(self::SESSION_KEY, []);
    }

    private function setRawItems(array $items): void
    {
        Yii::$app->session->set(self::SESSION_KEY, $items);
    }
}
