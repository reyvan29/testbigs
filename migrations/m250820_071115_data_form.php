<?php

use yii\db\Migration;

class m250820_071115_data_form extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
          $this->createTable('{{%data_form}}', [
            'id_form_data' => $this->primaryKey()->unsigned()->comment('Primary Key'),
            'id_form' => $this->bigInteger(),
            'id_registrasi' => $this->bigInteger(),
            'data' => 'JSON',
            'is_delete' => $this->boolean()->defaultValue(false),
            'create_by' => $this->bigInteger(),
            'update_by' => $this->bigInteger(),
            'create_time_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'update_time_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%data_form}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250820_071115_data_form cannot be reverted.\n";

        return false;
    }
    */
}
