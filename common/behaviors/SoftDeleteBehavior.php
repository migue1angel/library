<?php

namespace common\behaviors;

use yii\base\Behavior;
use yii\db\ActiveRecord;

class SoftDeleteBehavior extends Behavior
{
    /** @var ActiveRecord */
    public $owner;
    public string $attribute = 'deleted_at';

    public function events(): array
    {
        return [
            ActiveRecord::EVENT_BEFORE_DELETE => 'handleDelete',
        ];
    }

    public function handleDelete($event): void
    {
        $event->isValid = false;
        $this->owner->{$this->attribute} = time();
        $this->owner->save(false);
    }
}