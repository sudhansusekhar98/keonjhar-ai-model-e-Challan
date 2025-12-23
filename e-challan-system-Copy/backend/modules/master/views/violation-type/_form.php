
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

<div class="card items">
                
                                <div class="no-gutters row">
                                    <div class=" col-lg-12">
                                        <ul class="list-group list-group-flush">
                                            <li class="bg-transparent list-group-item">
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-outer">
                                                        <div class="widget-content-wrapper row">
                                                            <div class="col-lg-6">
                                                            <?php if ($up =='2') {?>
                                                                    <div><font size="5px">Violation Type</font></div>
                                                                 <?php } else { ?>
                                                                    <div><font size="5px">Add Violation Type</font></div>
                                                                 <?php } ?>
                                                            </div>
                                                            <div class="col-lg-6 text-right" >
                                                                    <a href="<?=Url::base()?>/master/violation-type/index" class="btn btn-warning btn-rounded" style='color: white;'><i class="fa fa-chevron-circle-left"></i> Back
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
                            <label for="notes" class="">Offence  <span class="dj-red">*</span></label>
                           <?php if($up ==2) { ?>
                            <?= $form->field($model, 'offence')->textInput(['maxlength' => true,'class'=>"form-control ",'placeholder'=>'Enter Offence Name','disabled' => 'disabled'])->label(false)?>
                          <?php  }else {?>
                                <?= $form->field($model, 'offence')->textInput(['maxlength' => true,'class'=>"form-control ",'placeholder'=>'Enter Offence Name'])->label(false)?>
                           <?php }?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Offence Id<span class="dj-red">*</span> </label>
                            <?php if($up ==2) { ?>
                            <?= $form->field($model, 'offence_id')->textInput(['maxlength' => true,'class'=>"form-control",'placeholder'=>'Enter Offence Id','disabled' => 'disabled'])->label(false)?>
                            <?php  }else {?>
                                <?= $form->field($model, 'offence_id')->textInput(['maxlength' => true,'class'=>"form-control",'placeholder'=>'Enter Offence Id'])->label(false)?>   
                                <?php }?> 

                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Offence Price <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'offence_price')->textInput(['maxlength' => true,'class'=>"form-control",'placeholder'=>'Enter Offence Price'])->label(false)?>
                        </div>
                  </div>

                  </div>
                  </div>
              <div class="form-group col-md-12">
                  <div class="form-group" style='float: right'>
                  <?php if ($up =='2') {?>
                        <?= Html::submitButton(' Update', ['class' => 'btn btn-warning btn-rounded update']) ?>
                    <?php } else { ?>
                        <?= Html::submitButton(' Submit', ['class' => 'btn btn-warning btn-rounded update']) ?>
                    <?php } ?>
                    
                
                    
                    <?php if ($up =='2') {?>
                        <a href="<?=Url::base()?>/master/offence-violation/index" class="btn btn-denger btn-rounded" > Cancel</a>
                    <?php } else { ?>
                        <button type=reset class='btn btn-denger btn-rounded' > Cancel</button>
                    <?php } ?>                                
                </div>
                
                </div>
            </div>
            <?php ActiveForm::end(); ?>
</script>