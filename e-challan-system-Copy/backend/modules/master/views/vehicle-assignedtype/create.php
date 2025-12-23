<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\master\models\VehicleAssignedtype */

$this->title = 'Create Vehicle Assignedtype';
$this->params['breadcrumbs'][] = ['label' => 'Vehicle Assignedtypes', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<div class="vehicle-assignedtype-create">


    <?= $this->render('_form', [
        'model' => $model,
        'status' => $status,
    ]) ?>

</div>
