<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Challanlist */

$this->title = Yii::t('app', 'Create Challanlist');
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Challanlists'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="challanlist-create">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>
