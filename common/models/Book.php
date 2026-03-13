<?php

namespace common\models;

use yii\behaviors\TimestampBehavior;
use yii\db\ActiveRecord;
use Yii;
use common\models\query\BookQuery;
use common\models\OrderItem;

/**
 * Book ActiveRecord.
 *
 * @property int $id
 * @property string $title
 * @property string $isbn
 * @property float $price
 * @property int $stock
 * @property int $author_id
 * @property int $category_id
 * @property string|null $cover_image
 * @property string|null $description
 * @property string|null $published_at
 * @property int $status
 * @property int $created_at
 * @property int $updated_at
 *
 * @property Author $author
 * @property Category $category
 * @property Review[] $reviews
 */
class Book extends ActiveRecord
{
    public const SCENARIO_CREATE = 'create';
    public const SCENARIO_UPDATE = 'update';
    public const SCENARIO_ADMIN = 'admin';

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

    public function scenarios(): array
    {
        return [
            self::SCENARIO_CREATE => ['title', 'isbn', 'price', 'stock', 'author_id', 'category_id', 'cover_image', 'description', 'published_at'],
            self::SCENARIO_UPDATE => ['title', 'price', 'stock', 'cover_image', 'description', 'published_at'],
            self::SCENARIO_ADMIN => ['title', 'isbn', 'price', 'stock', 'author_id', 'category_id', 'cover_image', 'description', 'published_at', 'status'],
        ];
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
            \common\behaviors\SoftDeleteBehavior::class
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
            [['title', 'price', 'stock', 'author_id', 'category_id'], 'required'],
            [['published_at'], 'date', 'format' => 'php:Y-m-d'],
            [['published_at'], 'default', 'value' => null],
            [['description'], 'string'],
            [['price'], 'number', 'min' => 0],
            [['stock', 'author_id', 'category_id', 'status'], 'integer', 'min' => 0],
            [['status'], 'default', 'value' => self::STATUS_ACTIVE],
            [['status'], 'in', 'range' => array_keys(self::statusList())],
            [['title'], 'string', 'max' => 255],
            [['isbn'], 'required', 'on' => self::SCENARIO_CREATE],
            [['isbn'], 'string', 'max' => 32],
            [['isbn'], 'unique'],
            [['cover_image'], 'string', 'max' => 255],
            [['author_id'], 'exist', 'skipOnError' => true, 'targetClass' => Author::class, 'targetAttribute' => ['author_id' => 'id']],
            [['category_id'], 'exist', 'skipOnError' => true, 'targetClass' => Category::class, 'targetAttribute' => ['category_id' => 'id']],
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
            'isbn' => 'ISBN',
            'price' => 'Price',
            'stock' => 'Stock',
            'author_id' => 'Author',
            'category_id' => 'Category',
            'cover_image' => 'Cover Image',
            'description' => 'Description',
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

    public function getAuthor()
    {
        return $this->hasOne(Author::class, ['id' => 'author_id']);
    }

    public function getCategory()
    {
        return $this->hasOne(Category::class, ['id' => 'category_id']);
    }

    public function getReviews()
    {
        return $this->hasMany(Review::class, ['book_id' => 'id'])->orderBy(['created_at' => SORT_DESC]);
    }

    public function getAverageRating(): float
    {
        $average = $this->getReviews()->average('rating');
        return $average === null ? 0.0 : (float)$average;
    }

    public static function find(): BookQuery
    {
        return new BookQuery(static::class);
    }

    public function beforeDelete(): bool
    {
        if (!parent::beforeDelete()) {
            return false;
        }

        $hasOrders = OrderItem::find()
            ->where(['book_id' => $this->id])
            ->exists();
        if ($hasOrders) {
            $this->addError('id', 'Cannot delete book with existing orders');
            return false;
        }

        return true;
    }

    public function afterDelete(): void
    {
        parent::afterDelete(); //llama al after delete de la clase padre Active record y dispara el evento para que los handlers o behaviors lo puedan detectar
        Yii::warning("Book {$this->title} with id {$this->id } has been deleted", 'Book');
    }

    public function beforeSave($insert): bool
    {
        if (!parent::beforeSave($insert)) {
            return false;
        }

        $this->isbn = preg_replace('/[\s\-]/', '', $this->isbn);
        return true;
    }
}
