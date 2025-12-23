<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model backend\modules\master\models\HeadOfficesSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="head-offices-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'id') ?>

    <?= $form->field($model, 'office_name') ?>

    <?= $form->field($model, 'contact_no') ?>

    <?= $form->field($model, 'office_email') ?>

    <?= $form->field($model, 'office_fax') ?>

    <?php // echo $form->field($model, 'office_city') ?>

    <?php // echo $form->field($model, 'office_state') ?>

    <?php // echo $form->field($model, 'office_logo') ?>

    <?php // echo $form->field($model, 'office_address') ?>

    <?php // echo $form->field($model, 'due_days') ?>

    <?php // echo $form->field($model, 'office_abbreviation') ?>

    <?php // echo $form->field($model, 'created_at') ?>

    <?php // echo $form->field($model, 'updated_at') ?>

    <div class="form-group">
        <?= Html::submitButton('Search', ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton('Reset', ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
