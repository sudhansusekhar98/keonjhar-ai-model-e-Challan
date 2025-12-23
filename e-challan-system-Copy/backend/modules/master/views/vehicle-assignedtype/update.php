<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\master\models\VehicleAssignedtype */

$this->title = 'Update Vehicle Assignedtype: ' . $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Vehicle Assignedtypes', 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->id, 'url' => ['view', 'id' => $model->id]];
$this->params['breadcrumbs'][] = 'Update';
?>
<div class="vehicle-assignedtype-update">

   

    <?= $this->render('_form', [
        'model' => $model,
        'status' => $status,
    ]) ?>

</div>
