<?php

use yii\db\Migration;

/**
 * Genera la tabla `books` mencionada en los ejemplos de la guía (capítulos de Active Record + CRUD).
 * Toda modificación de esquema debe pasar por migraciones para que el historial pueda reproducirse
 * en cualquier entorno (`yii migrate` reejecuta SafeUp/SafeDown en el orden cronológico del nombre).
 */
class m260226_000001_create_books_table extends Migration
{
    public function safeUp(): void
    {
        // Define the schema used by the CRUD so the ActiveRecord knows what columns exist.
        $this->createTable('{{%books}}', [
            'id' => $this->primaryKey(),
            'title' => $this->string()->notNull(),
            'author' => $this->string()->notNull(),
            'published_at' => $this->date(),
            'status' => $this->smallInteger()->notNull()->defaultValue(1),
            'created_at' => $this->integer()->notNull(),
            'updated_at' => $this->integer()->notNull(),
        ]);

        // Indices keep filters in the grid fast (status dropdown + publication date).
        $this->createIndex('idx-books-status', '{{%books}}', 'status');
        $this->createIndex('idx-books-published_at', '{{%books}}', 'published_at');
    }

    public function safeDown(): void
    {
        // Dropping the table reverses the schema change when rolling back.
        // SafeDown permite `yii migrate/down` durante pruebas o integraciones continuas.
        $this->dropTable('{{%books}}');
    }
}
