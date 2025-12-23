
<?php
use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
/* @var $this yii\web\View */
/* @var $model backend\modules\masters\models\OffenceType */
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
<!-- <div class="row"> -->
<div class="card items">
                <!-- <div class="card items"> -->
<!-- <div class="card no-shadow bg-transparent no-border rm-borders mb-3"> -->
                            <!-- <div class="card"> -->
                                <div class="no-gutters row">
                                    <div class=" col-lg-12">
                                        <ul class="list-group list-group-flush">
                                            <li class="bg-transparent list-group-item">
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-outer">
                                                        <div class="widget-content-wrapper row">
                                                            <div class="col-lg-6">
                                                            <?php if ($up =='2') {?>
                                                                    <div><font size="5px">Update Offence Type</font></div>
                                                                 <?php } else { ?>
                                                                    <div><font size="5px">Add Offence Type</font></div>
                                                                 <?php } ?>
                                                            </div>
                                                            <div class="col-lg-6 text-right" >
                                                                    <a href="<?=Url::base()?>/master/offence-type/index" class="btn btn-warning btn-rounded" style='color: white;'><i class="fa fa-chevron-circle-left"></i> Back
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
                            <label for="notes" class="">Offence Name <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'name')->textInput(['maxlength' => true,'class'=>"form-control ",'placeholder'=>'Enter Offence Name'])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Application Section<span class="dj-red">*</span> </label>
                            <?= $form->field($model, 'application_section')->textInput(['maxlength' => true,'class'=>"form-control",'placeholder'=>'Enter Application Section' ])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Offence Type <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'offence_type')->textInput(['maxlength' => true,'class'=>"form-control",'placeholder'=>'Enter Offence Type'])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                     <div class="position-relative form-group">
                            <label for="notes" class="">First Offence Fine <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'offence_price')->textInput(['maxlength' => true,'class'=>"form-control email",'placeholder'=>'Enter First Offence Fine'])->label(false)?>
                        </div>
                  </div>                           
                        </div>
                  </div>
              <div class="form-group col-md-12">
                  <div class="form-group" style='float: right'>
                  <?php if ($up =='2') {?>
                        <?= Html::submitButton(' Update', ['class' => 'btn btn-warning btn-rounded']) ?>
                    <?php } else { ?>
                        <?= Html::submitButton(' Submit', ['class' => 'btn btn-warning btn-rounded']) ?>
                    <?php } ?>
                    
                
                    
                    <?php if ($up =='2') {?>
                        <a href="<?=Url::base()?>/master/offence-type/index" class="btn btn-denger btn-rounded" > Cancel</a>
                    <?php } else { ?>
                        <button type=reset class='btn btn-denger btn-rounded' > Cancel</button>
                    <?php } ?>                                
                </div>
                
                </div>
            </div>
            <?php ActiveForm::end(); ?>