<?php

namespace frontend\tests\functional;

use common\fixtures\BookFixture;
use common\fixtures\UserFixture;
use frontend\tests\FunctionalTester;

/**
 * Cest (Codeception test) que cubre el módulo Books de extremo a extremo, como recomienda el capítulo
 * "Testing". Usa el módulo Yii2 para interactuar con la app real.
 */
class BookCest
{
    public function _fixtures(): array
    {
        // Fixtures mantienen la BD en un estado conocido antes de cada prueba.
        return [
            'books' => BookFixture::class,
            'user' => [
                'class' => UserFixture::class,
                'dataFile' => codecept_data_dir() . 'login_data.php',
            ],
        ];
    }

    public function ensureIndexListsBooks(FunctionalTester $I): void
    {
        // Verifica que la tabla cargue registros provenientes de los seeds.
        $I->amOnRoute('book/index');
        $I->see('Clean Code');
        $I->see('Eric Evans');
    }

    public function ensureCreateFlowWorks(FunctionalTester $I): void
    {
        $this->login($I);

        $I->amOnRoute('book/create');
        $I->submitForm('#book-form', [
            'Book[title]' => 'Working Effectively with Legacy Code',
            'Book[author]' => 'Michael Feathers',
            'Book[published_at]' => '2004-09-22',
            'Book[status]' => 1,
        ]);

        $I->see('Working Effectively with Legacy Code'); // Renderizado en la vista resultante.
        $I->see('Michael Feathers');
    }

    private function login(FunctionalTester $I): void
    {
        // Reutiliza el usuario fixture para cubrir todo el flujo autenticado.
        $I->amOnRoute('site/login');
        $I->submitForm('#login-form', [
            'LoginForm[username]' => 'erau',
            'LoginForm[password]' => 'password_0',
        ]);
    }
}
