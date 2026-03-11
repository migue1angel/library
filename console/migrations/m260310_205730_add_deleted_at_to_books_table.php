<?php

use yii\db\Migration;

class m260310_205730_add_deleted_at_to_books_table extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function up()
    {
        $this->addColumn('{{%books}}', 'deleted_at', $this->integer()->null()->defaultValue(null));
    }

    /**
     * {@inheritdoc}
     */
    public function down()
    {
        $this->dropColumn('{{%books}}', 'deleted_at');
    }


}
