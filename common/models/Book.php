<?php

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;

/**
 * Book ActiveRecord.
 *
 * @property int $id
 * @property string $title
 * @property string $author
 * @property string|null $published_at
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 */
class Book extends ActiveRecord
{
    // Explicit states to avoid magic numbers inside forms and grids.
    public const STATUS_INACTIVE = 0;
    public const STATUS_ACTIVE = 1;

    /**
     * Yii2 invoca este método estático antes de instanciar el modelo para saber qué tabla consultar.
     * Mantenerlo como método (y no propiedad) permite que Gii, QueryBuilder y AR respeten
     * prefijos dinámicos (`{{%}}`) descritos en la guía avanzada.
     */
    public static function tableName(): string
    {
        // Table alias notation keeps compatibility if a prefix is configured.
        return '{{%books}}';
    }

    /**
     * Adjunta comportamientos declarativos. TimestampBehavior replica el ejemplo del manual:
     * se engancha a los eventos `beforeInsert`/`beforeUpdate` y rellena `created_at`/`updated_at`
     * sin escribir lógica repetida en cada acción del controlador.
     */
    public function behaviors(): array
    {
        // Auto-fill created_at / updated_at on every save.
        return [
            TimestampBehavior::class,
        ];
    }

    /**
     * Reglas de validación usadas tanto por formularios (`ActiveForm`) como por inserts directos desde consola.
     * Siguen la sección “Validating Input” de la guía: requerimos título/autor, restringimos formatos de fecha
     * y usamos listas blancas para estados, lo que también protege los seeds y pruebas.
     */
    public function rules(): array
    {
        return [
            [['title', 'author'], 'required'], // Core metadata must be supplied.
            [['published_at'], 'date', 'format' => 'php:Y-m-d'],
            [['published_at'], 'default', 'value' => null],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
            [['status'], 'in', 'range' => array_keys(self::statusList())],
            [['title', 'author'], 'string', 'max' => 255],
        ];
    }

    /**
     * Etiquetas utilizadas por GridView, DetailView y generadores de formularios. Cambiarlas aquí mantiene
     * coherencia en toda la interfaz, como sugiere la sección “Working with Forms”.
     */
    public function attributeLabels(): array
    {
        return [
            'id' => 'ID',
            'title' => 'Title',
            'author' => 'Author',
            'published_at' => 'Published At',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }

    /**
     * Fuente única de verdad para los dropdowns de estado; reutilizada en `_form.php`, `GridView` y `DetailView`.
     * Siguiendo la guía de “Enumerations”, centralizamos texto para facilitar traducción futura.
     */
    public static function statusList(): array
    {
        return [
            self::STATUS_INACTIVE => 'Inactive',
            self::STATUS_ACTIVE => 'Active',
        ];
    }

    public function getStatusLabel(): string
    {
        // Helper for GridView/DetailView so templates stay clean.
        return self::statusList()[$this->status] ?? 'Unknown';
    }
}
