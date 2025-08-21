<?php

use yii\db\Migration;

class m250820_070509_registrasi extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->createTable('{{%registrasi}}', [
            'id_registrasi' => $this->primaryKey()->unsigned()->comment('Primary Key'),
            'no_registrasi' => $this->bigInteger(),
            'no_rekam_medis' => $this->bigInteger(),
            'nama_pasien' => $this->string(255),
            'tanggal_lahir' => $this->date(),
            'nik' => $this->bigInteger(),
            'create_by' => $this->bigInteger(),
            'create_time_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
            'update_by' => $this->bigInteger(),
            'update_time_at' => $this->timestamp()->defaultExpression('CURRENT_TIMESTAMP'),
        ]);
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        $this->dropTable('{{%registrasi}}');
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m250820_070509_registrasi cannot be reverted.\n";

        return false;
    }
    */
}
