<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\models\Challanlist */

$this->title = Yii::t('app', 'Update Challanlist: {name}', [
    'name' => $model->slno,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('app', 'Challanlists'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->slno, 'url' => ['view', 'slno' => $model->slno]];
$this->params['breadcrumbs'][] = Yii::t('app', 'Update');
?>
<div class="challanlist-update">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        
    ]) ?>

</div>
