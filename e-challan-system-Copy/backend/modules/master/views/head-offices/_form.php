<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\ArrayHelper;
use yii\helpers\Url;
use backend\modules\master\models\TblStates;
use backend\modules\master\models\TblCities;
use backend\modules\master\models\HeadOffices;



/* @var $this yii\web\View */
/* @var $model backend\modules\masters\models\HeadOffices */
/* @var $form yii\widgets\ActiveForm */
?>
<style>
    .dj-red{
        color:red;
    
    }
    .profile-img-wrap {
height: 120px;
/*position: absolute;*/
float: left;
width: 120px;
background: #fff;
overflow: hidden;
}
.profile-basic {
margin-left: 140px;
}
.profile-img-wrap img {
width: 120px;
height: 120px;
}
.profile-view .profile-img-wrap {
height: 150px;
width: 150px;
}
.profile-view .profile-img {
width: 150px;
height: 150px;
}
.profile-view .profile-img .avatar {
font-size: 24px;
height: 150px;
line-height: 150px;
margin: 0;
width: 150px;
}
.profile-view .profile-basic {
margin-left: 170px;
}
.profile-view .profile-basic {
margin-left: 0;
}
.profile-img-wrap {
position: relative;
margin: 0 auto;
}
.profile-view .profile-img-wrap {
margin: 0 auto 10px;
height: 100px;
width: 100px;
}
.profile-view .profile-img {
height: 100px;
width: 100px;
}
.profile-view .profile-img .avatar {
font-size: 24px;
height: 100px;
line-height: 100px;
margin: 0;
width: 100px;
}
.profile-info-left {
text-align: center;
}
.profile-basic {
margin-left: 0;
margin-top: 15px;
}

.btn-text {
color: #fff;
}

.fileupload.btn {
position: absolute;
right: 0;
bottom: 0;
background: rgba(33, 33, 33, 0.5);
border-radius: 0;
padding: 3px 10px;
border: none;
}
.fileupload input.upload {
cursor: pointer;
filter: alpha(opacity=0);
font-size: 20px;
margin: 0;
opacity: 0;
padding: 0;
position: absolute;
right: -3px;
top: -3px;
padding: 5px;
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
                                                            <?php if ($up =='1') {?>
                                                                    <div><font size="5px">Update Head Offices</font></div>
                                                                 <?php } else { ?>
                                                                    <div><font size="5px">Add Head Offices</font></div>
                                                                 <?php } ?>
                                                            </div>
                                                            <div class="col-lg-6 text-right" >
                                                                    <a href="<?=Url::base()?>/master/head-offices/index" class="btn btn-warning btn-rounded" style='color: white;'><i class="fa fa-chevron-circle-left"></i> Back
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
                  <h4 class="card-title">Upload Office Logo</h4>

<?php $form = ActiveForm::begin(['enableAjaxValidation' => false]);?>
                  <div class="form-row"> 
                  <?php if ($up == 1) {?>

                     <?php if ($model->office_logo=='') {?>

                        <div class="form-group col-md-6">
                        <div class="profile-img-wrap" style="height: 120px;">
                                <img  class="inline-block img" src="<?= Url::base().'/uploads/avtar.png'?>" alt="user" >
                                    <div class="fileupload btn">
                                        <span class="btn-text">Add</span>
                                        <?= $form->field($model, 'office_logo')->fileInput(['class'=>"upload"])->label(false) ?>
                                    </div>
                                </div>

                    </div>

                     <?php } else { ?>

                        <div class="form-group col-md-6">
                        <div class="profile-img-wrap" style="height: 120px;">
                                <img  class="inline-block img" src="<?= Url::base().'/uploads/'.$model->office_logo?>" alt="user" >
                                    <div class="fileupload btn">
                                        <span class="btn-text">Edit</span>
                                        <?= $form->field($model, 'office_logo')->fileInput(['class'=>"upload"])->label(false) ?>
                                    </div>
                                </div>
                            </div>


                     <?php } ?>   

                 <?php } else { ?>

                    <div class="form-group col-md-6">
                        <div class="profile-img-wrap" style="height: 120px;">
                                <img  class="inline-block img" src="<?= Url::base().'/theme/images/officelogo.png'?>" alt="user" >
                                    <div class="fileupload btn">
                                        <span class="btn-text">Add</span>
                                        <?= $form->field($model, 'office_logo')->fileInput(['class'=>"upload"])->label(false) ?>
                                    </div>
                                </div>

                    </div>
                   
                 <?php } ?>                
                   <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Office Name <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'office_name')->textInput(['maxlength' => true,'class'=>"form-control",'placeholder'=>'Enter First Office Name'])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Contact No <span class="dj-red">*</span> </label>
                            <?= $form->field($model, 'contact_no')->textInput(['maxlength' => true,'class'=>"form-control",'placeholder'=>'Enter Contact No'])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Office Email <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'office_email')->textInput(['maxlength' => true,'class'=>"form-control email ",'placeholder'=>'Enter Office Email Id'])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                     <div class="position-relative form-group">
                            <label for="notes" class="">Office Fax <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'office_fax')->textInput(['maxlength' => true,'class'=>"form-control",'placeholder'=>'Enter Office Fax'])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Office State <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'office_state')->dropDownList(
                                ArrayHelper::map(TblStates::find()->asArray()->all(),'id','name'),
                                ['prompt'=>'Select State','class'=>'form-control select'])->label(false);?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Office City <span class="dj-red">*</span></label>
                            <?php if($model->office_state == '29'){ ?>
                            <?= $form->field($model, 'office_city')->dropDownList(
                            ArrayHelper::map(TblCities::find()->where(['state_id'=>$model->office_state])->all(),'name','name'),
                            ['prompt'=>' Select City','class'=>'form-control select'],['option'=>[$model->office_city =>['Selected' => 'selected']]]
                            )->label(false) ?>
                            <?php } else { ?>      
                            <?= $form->field($model, 'office_city')->textInput(['option'=>$model->office_city,'placeholder'=>'Enter Office City','class'=>'form-control'])
                            ->label(false) ?>
                            <?php } ?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Challan Due Days <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'due_days')->textInput(['maxlength' => true,'class'=>"form-control",'placeholder'=>'Enter Due Days '])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Challan Abbreviation <span class="dj-red">*</span></label>
                                <?= $form->field($model, 'office_abbreviation')->textInput(['maxlength' => true,'class'=>"form-control",'placeholder'=>'Enter Office Abbreviation '])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Office Address <span class="dj-red">*</span></label>
                                <?= $form->field($model, 'office_address')->textArea(['rows'=>4,'placeholder'=>'Enter Office Address'])->label(false) ?>
                        </div>
    
              <div class="form-group col-md-12">
                  <div class="form-group" style='float: right'>

                  <?php if ($up =='1') {?>
                        <?= Html::submitButton(' Update', ['class' => 'btn btn-warning btn-rounded']) ?>
                    <?php } else { ?>
                        <?= Html::submitButton(' Submit', ['class' => 'btn btn-warning btn-rounded']) ?>
                    <?php } ?>
                    
                
                    
                    <?php if ($up =='1') {?>
                        <a href="<?=Url::base()?>/master/head-offices/index" class="btn btn-denger btn-rounded" > Cancel</a>
                    <?php } else { ?>
                        <button type=reset class='btn btn-denger btn-rounded' > Cancel</button>
                    <?php } ?>               
                </div>
                
                </div>
            </div>
            <?php ActiveForm::end(); ?>

<?php ob_start();?>
<script type="text/javascript">
$(function() {

    $('.select').select2();

    $('#headoffices-office_state').change(function(){
            // alert(); 
            var id = $(this).val(); 
  
            $.post("lists?id="+id,function( data ) {
            if(id =='29')
            {
                $("#headoffices-office_city").replaceWith( '<select id="headoffices-office_city" class="form-control select" name="HeadOffices[office_city]" aria-required="true" aria-invalid="true"></select>');
                $('.select').select2();
                $("#headoffices-office_city").html(data);
            }
            else
            {
                $("#headoffices-office_city").replaceWith( '<input type="text" id="headoffices-office_city" class="form-control" name="HeadOffices[office_city]" aria-required="true" aria-invalid="true">');
            }   
        });
        });

function imagePreview(fileInput) {
    if (fileInput.files && fileInput.files[0]) {
        var fileReader = new FileReader();
        fileReader.onload = function (event) {
           
            $('.img').replaceWith('<img class="img" src="'+event.target.result+'" width="100px" height="100px"/>');
        };
        fileReader.readAsDataURL(fileInput.files[0]);
    }
}
$(".upload").change(function () {
    imagePreview(this);

});

})


</script>
<?php $this->registerJs(preg_replace('~^\s*<script.*>|</script>\s*$~ U', '', ob_get_clean()))?>            
