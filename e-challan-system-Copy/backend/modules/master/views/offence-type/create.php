<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model backend\modules\masters\models\OffenceType */

//$this->title = 'Create Offence Type';
$this->params['breadcrumbs'][] = ['label' => 'Offence Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="offence-type-create">

    <h1><?= Html::encode($this->title) ?></h1>

    <?= $this->render('_form', [
        'model' => $model,
        'up'=>$up,
    ]) ?>

</div>
