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
        // Reutilizamos el mismo dataset que las pruebas para mantener coherencia.
        $dataFile = Yii::getAlias('@common/tests/_data/book.php');
        $rows = require $dataFile;

        $db = Yii::$app->db;
        $transaction = $db->beginTransaction(); // Igual que en el capítulo de migraciones: garantiza atomicidad.

        try {
            // Limpiamos la tabla para empezar de cero en cada corrida.
            $db->createCommand()->truncateTable('{{%books}}')->execute();

            foreach ($rows as $row) {
                $db->createCommand()->insert('{{%books}}', $row)->execute();
            }

            // Reseteamos el autoincrement para que los IDs futuros no choquen con los seeds.
            $db->createCommand()->resetSequence('{{%books}}')->execute();

            $transaction->commit();
            $this->stdout(sprintf("Seeded %d books.\n", count($rows)));
        } catch (\Throwable $e) {
            $transaction->rollBack();
            $this->stderr('Seeding failed: ' . $e->getMessage() . "\n");
            return ExitCode::UNSPECIFIED_ERROR;
        }

        return ExitCode::OK;
    }
}
