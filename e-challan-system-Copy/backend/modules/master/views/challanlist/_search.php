<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;

/* @var $this yii\web\View */
/* @var $model app\models\ChallanlistSearch */
/* @var $form yii\widgets\ActiveForm */
?>

<div class="challanlist-search">

    <?php $form = ActiveForm::begin([
        'action' => ['index'],
        'method' => 'get',
    ]); ?>

    <?= $form->field($model, 'slno') ?>

    <?= $form->field($model, 'vehicle_no') ?>

    <?= $form->field($model, 'violation_type') ?>

    <?= $form->field($model, 'date') ?>

    <?= $form->field($model, 'location') ?>

    <?php // echo $form->field($model, 'image_capture') ?>

    <?php // echo $form->field($model, 'video') ?>

    <?php // echo $form->field($model, 'price') ?>

    <div class="form-group">
        <?= Html::submitButton(Yii::t('app', 'Search'), ['class' => 'btn btn-primary']) ?>
        <?= Html::resetButton(Yii::t('app', 'Reset'), ['class' => 'btn btn-outline-secondary']) ?>
    </div>

    <?php ActiveForm::end(); ?>

</div>
