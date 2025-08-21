<?php

use yii\helpers\Html;
use yii\bootstrap5\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\Registrasi */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="registrasi-form">
    <div class="card">
        <div class="card-header">
            <h3 class="card-title"><?= Html::encode($this->title) ?></h3>
        </div>
        <div class="card-body">
            <?php $form = ActiveForm::begin(); ?>

            <?= $form->field($registrasi, 'no_registrasi')->textInput(['maxlength' => true]) ?>
            <?= $form->field($registrasi, 'no_rekam_medis')->textInput(['maxlength' => true]) ?>
            <?= $form->field($registrasi, 'nama_pasien')->textInput(['maxlength' => true]) ?>
            <?= $form->field($registrasi, 'tanggal_lahir')->textInput(['type' => 'date']) ?>
            <?= $form->field($registrasi, 'nik')->textInput(['maxlength' => true]) ?>

            <div class="form-group">
                <?= Html::submitButton('Simpan', ['class' => 'btn btn-success']) ?>
            </div>

            <?php ActiveForm::end(); ?>
        </div>
    </div>
</div>