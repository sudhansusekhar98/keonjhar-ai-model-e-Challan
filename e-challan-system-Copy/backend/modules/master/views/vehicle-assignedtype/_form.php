<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use backend\modules\master\models\VehicleType;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model app\modules\master\models\VehicleAssignedtype */
/* @var $form yii\widgets\ActiveForm */
?>
<style>
    .btn-text {
color: #fff;
    }
.dj-red{
color:red;
}
</style>
<div class="card items">
                
                                <div class="no-gutters row">
                                    <div class=" col-lg-12">
                                        <ul class="list-group list-group-flush">
                                            <li class="bg-transparent list-group-item">
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-outer">
                                                        <div class="widget-content-wrapper row">
                                                            <div class="col-lg-6">
                                                            <div><font size="5px">Vehicle Type</font></div>
                                                            </div>
                                                            <div class="col-lg-6 text-right" >
                                                                    <a href="<?=Url::base()?>/master/vehicle-assignedtype/index" class="btn btn-warning btn-rounded" style='color: white;'><i class="fa fa-chevron-circle-left"></i> Back
                                                                    </a>
                                                            </div>
                                                           
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                          
                                        </ul>
                                    </div> 
                                </div>
</div>
<div class="card item" >
                <div class="card-body">
<?php $form = ActiveForm::begin(['enableAjaxValidation' => false]);?>
                  <div class="form-row"> 
                   <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Vehicle No <span class="dj-red">*</span></label>
                           
                            <?= $form->field($model, 'vehicle_no')->textInput(['maxlength' => true,'class'=>"form-control ",'placeholder'=>'Enter Vehicle Number'])->label(false)?>
                          
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Vehicle Type<span class="dj-red">*</span> </label>
                            <?= $form->field($model, 'vehicle_type_id')->dropDownList(ArrayHelper::map(VehicleType::find()->all(),'id','vehicle_type'),['prompt'=>'Select Vehicle Type','class'=>'form-control'])->label(false)  ?>      
                    </div>
                  </div>
           
                  </div>
              <div class="form-group col-md-12">
                  <div class="form-group" style='float: right'>
                  <?php if ($status =='2') {?>
                        <?= Html::submitButton(' Update', ['class' => 'btn btn-warning btn-rounded update']) ?>
                    <?php } else { ?>
                        <?= Html::submitButton(' Submit', ['class' => 'btn btn-warning btn-rounded update']) ?>
                    <?php } ?>
                    
                
                    
                    <?php if ($status =='2') {?>
                        <a href="<?=Url::base()?>/master/vehicle-assignedtype/index" class="btn btn-denger btn-rounded" > Cancel</a>
                    <?php } else { ?>
                        <button type=reset class='btn btn-denger btn-rounded' > Cancel</button>
                    <?php } ?>                                
                </div>
                
                </div>
            </div>
            <?php ActiveForm::end(); ?>

