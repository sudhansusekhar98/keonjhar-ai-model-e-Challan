<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\modules\master\models\ViolationType */


$this->params['breadcrumbs'][] = ['label' => 'Violation Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->vid, 'url' => ['view', 'id' => $model->vid]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="violation-type-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'up'=>$up,
    ]) ?>

</div>

