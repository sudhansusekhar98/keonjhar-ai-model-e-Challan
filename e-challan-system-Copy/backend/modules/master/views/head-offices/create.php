<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\modules\master\models\HeadOffices */

$this->title = 'Create Head Offices';
$this->params['breadcrumbs'][] = ['label' => 'Head Offices', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="head-offices-create">

    <?= $this->render('_form', [
        'model' => $model,
        'up'=>$up
    ]) ?>

</div>
