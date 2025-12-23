<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\modules\master\models\HeadOffices */

//$this->title = 'Update Head Offices: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Head Offices', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="head-offices-update">

    <?= $this->render('_form', [
        'model' => $model,
        'up'=>$up
    ]) ?>

</div>
