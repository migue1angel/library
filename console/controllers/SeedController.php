<?php

namespace console\controllers;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;

class SeedController extends Controller
{
    /**
     * Ejecuta `php yii seed/books` para popular la tabla según el dataset oficial.
     * Útil al seguir el capítulo "Working with Console Commands" y para alinear entornos rápidamente.
     */
    public function actionBooks(): int
    {
        $authorRows = require Yii::getAlias('@common/tests/_data/author.php');
        $categoryRows = require Yii::getAlias('@common/tests/_data/category.php');
        $bookRows = require Yii::getAlias('@common/tests/_data/book.php');

        $db = Yii::$app->db;
        $transaction = $db->beginTransaction(); // Igual que en el capítulo de migraciones: garantiza atomicidad.

        try {
            $db->createCommand()->truncateTable('{{%order_items}}')->execute();
            $db->createCommand()->delete('{{%orders}}')->execute();
            $db->createCommand()->truncateTable('{{%reviews}}')->execute();
            $db->createCommand()->delete('{{%books}}')->execute();
            $db->createCommand()->delete('{{%authors}}')->execute();
            $db->createCommand()->delete('{{%categories}}')->execute();

            foreach ($authorRows as $row) {
                $db->createCommand()->insert('{{%authors}}', $row)->execute();
            }

            foreach ($categoryRows as $row) {
                $db->createCommand()->insert('{{%categories}}', $row)->execute();
            }

            foreach ($bookRows as $row) {
                $db->createCommand()->insert('{{%books}}', $row)->execute();
            }

            $db->createCommand()->resetSequence('{{%authors}}')->execute();
            $db->createCommand()->resetSequence('{{%categories}}')->execute();
            $db->createCommand()->resetSequence('{{%books}}')->execute();

            $transaction->commit();
            $this->stdout(sprintf("Seeded %d authors, %d categories, %d books.\n", count($authorRows), count($categoryRows), count($bookRows)));
        } catch (\Throwable $e) {
            $transaction->rollBack();
            $this->stderr('Seeding failed: ' . $e->getMessage() . "\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }

        return ExitCode::OK;
    }

    /**
     * Ejecuta `php yii seed/rbac` para crear roles y permisos base.
     */
    public function actionRbac(): int
    {
        $auth = Yii::$app->authManager;
        $auth->removeAll();

        $manageCatalog = $auth->createPermission('manageCatalog');
        $manageCatalog->description = 'Manage books, authors, and categories.';
        $auth->add($manageCatalog);

        $manageOrders = $auth->createPermission('manageOrders');
        $manageOrders->description = 'Manage customer orders.';
        $auth->add($manageOrders);

        $manageUsers = $auth->createPermission('manageUsers');
        $manageUsers->description = 'Manage user roles.';
        $auth->add($manageUsers);

        $admin = $auth->createRole('admin');
        $seller = $auth->createRole('seller');
        $customer = $auth->createRole('customer');
        $auth->add($admin);
        $auth->add($seller);
        $auth->add($customer);

        $auth->addChild($admin, $manageCatalog);
        $auth->addChild($admin, $manageOrders);
        $auth->addChild($admin, $manageUsers);

        $auth->addChild($seller, $manageCatalog);
        $auth->addChild($seller, $manageOrders);

        $auth->assign($admin, 1);

        $this->stdout("RBAC roles and permissions created.\n");
        return ExitCode::OK;
    }
}
