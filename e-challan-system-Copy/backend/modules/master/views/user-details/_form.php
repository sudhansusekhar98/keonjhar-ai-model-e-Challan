<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use backend\modules\master\models\HeadOffices;
use backend\models\AuthItem;

/* @var $this yii\web\View */
/* @var $model backend\modules\master\models\UserDetails */
/* @var $form yii\widgets\ActiveForm */
$items = HeadOffices::find()->all();
$roles=AuthItem::find()->where(['type'=>1])->all();
$roles_items=ArrayHelper::map ( $roles , 'name' , 'name' );
?>

<!-- <div class="user-details-form"> -->
<style type="text/css">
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
                                                                <?php if ($update=='update') {?>
                                                                    <div><font size="5px">Update User</font></div>
                                                                 <?php } else { ?>
                                                                    <div><font size="5px">Add User</font></div>
                                                                 <?php } ?>  
                                                            </div>
                                                            <div class="col-lg-6 text-right" >
                                                                    <a href="<?=Url::base()?>/master/user-details/index" class="btn btn-warning btn-rounded" style='color: white;'><i class="fa fa-chevron-circle-left"></i> Back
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
                  <h4 class="card-title">Upload Profile Photo</h4>

<?php $form = ActiveForm::begin(['enableAjaxValidation' => false]);?>
                  <div class="form-row"> 
                  <?php if ($update=='update') {?>

                     <?php if ($model->photo=='') {?>

                        <div class="form-group col-md-6">
                        <div class="profile-img-wrap" style="height: 120px;">
                                <img  class="inline-block img" src="<?= Url::base().'/user-uploads/face.jpg'?>" alt="user" >
                                    <div class="fileupload btn">
                                        <span class="btn-text">Add</span>
                                        <?= $form->field($model, 'photo')->fileInput(['class'=>"upload"])->label(false) ?>
                                    </div>
                                </div>

                    </div>

                     <?php } else { ?>

                        <div class="form-group col-md-6">
                        <div class="profile-img-wrap" style="height: 120px;">
                                <img  class="inline-block img" src="<?= Url::base().'/user-uploads/'.$model->photo?>" alt="user" >
                                    <div class="fileupload btn">
                                        <span class="btn-text">Edit</span>
                                        <?= $form->field($model, 'photo')->fileInput(['class'=>"upload"])->label(false) ?>
                                    </div>
                                </div>
                            </div>


                     <?php } ?>   

                 <?php } else { ?>

                    <div class="form-group col-md-6">
                        <div class="profile-img-wrap" style="height: 120px;">
                                <img  class="inline-block img" src="<?= Url::base().'/user-uploads/face.jpg'?>" alt="user" >
                                    <div class="fileupload btn">
                                        <span class="btn-text">Add</span>
                                        <?= $form->field($model, 'photo')->fileInput(['class'=>"upload"])->label(false) ?>
                                    </div>
                                </div>

                    </div>
                   
                 <?php } ?>                
                   <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">First Name <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'first_name')->textInput(['maxlength' => true,'class'=>"form-control "])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Middle Name </label>
                            <?= $form->field($model, 'middle_name')->textInput(['maxlength' => true,'class'=>"form-control "])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Last Name <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'last_name')->textInput(['maxlength' => true,'class'=>"form-control "])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                     <div class="position-relative form-group">
                            <label for="notes" class="">Email <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'email')->textInput(['maxlength' => true,'class'=>"form-control email"])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Contact No <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'contact_no')->textInput(['maxlength' => true,'class'=>"form-control "])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Designation <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'designation')->textInput(['maxlength' => true,'class'=>"form-control"])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">DOB <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'dob')->textInput(['type'=>'date','maxlength' => true,'class'=>"form-control "])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Head Office Name <span class="dj-red">*</span></label>
                            
                            <?php if ($model->head_office!='') {?>
                                <?= $form->field($model, 'head_office')->dropDownList(ArrayHelper::map(HeadOffices::find()->asArray()->all(), 'office_name', 'office_name'),['maxlength' => true,'class'=>"form-control select"])->label(false) ?>
                            <?php } else { ?>
                                <?= $form->field($model, 'head_office')->dropDownList(ArrayHelper::map(HeadOffices::find()->asArray()->all(), 'office_name', 'office_name'),['prompt'=>'--Select--'],['maxlength' => true,'class'=>"form-control select"])->label(false) ?>
                            <?php } ?>    

                          
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Assign Role <span class="dj-red">*</span></label>
                            
                            <?php if ($model->assigned_role!='') {?>
                                <?= $form->field($model, 'assigned_role')->dropDownList($roles_items,['maxlength' => true,'class'=>"form-control select"])->label(false) ?>

                            <?php } else { ?>
                                <?= $form->field($model, 'assigned_role')->dropDownList($roles_items,['prompt'=>'--Select--'],['maxlength' => true,'class'=>"form-control select"])->label(false) ?>
                            <?php } ?>    

                          
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Unique Id <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'unique_id')->textInput(['maxlength' => true,'class'=>"form-control "])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Status <span class="dj-red">*</span></label>  
                            <?php if ($model->status!='') {?>
                                <?= $form->field($model, 'status')->dropDownList(['1' => 'Active', '2' => 'Inactive'],['maxlength' => true,'class'=>"form-control select"])->label(false) ?>
                            <?php } else { ?>
                                <?= $form->field($model, 'status')->dropDownList(['1' => 'Active', '2' => 'Inactive'],['prompt'=>'--Select--'],['maxlength' => true,'class'=>"form-control select"])->label(false) ?>
                            <?php } ?>
                            
                           
                        </div>
                  </div>

                  <?php if ($update=='update') {?>

                    

                 <?php } else { ?>

                   <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Password <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'password')->passwordInput(['maxlength' => true,'class'=>"form-control "])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Confirm password <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'confirm_password')->passwordInput(['maxlength' => true,'class'=>"form-control "])->label(false)?>
                        </div>
                  </div>
                 
                 <?php } ?>
              <div class="form-group col-md-12">
                  <div class="form-group" style='float: right'>
                    <?php if ($update=='update') {?>
                        <?= Html::submitButton(' Update', ['class' => 'btn btn-warning btn-rounded']) ?>
                    <?php } else { ?>
                        <?= Html::submitButton(' Submit', ['class' => 'btn btn-warning btn-rounded']) ?>
                    <?php } ?>
                    
                
                    
                    <?php if ($update=='update') {?>
                        <a href="<?=Url::base()?>/master/user-details/index" class="btn btn-denger btn-rounded" > Cancel</a>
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