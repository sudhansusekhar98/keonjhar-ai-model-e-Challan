

<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use mdm\admin\components\RouteRule;
use mdm\admin\AutocompleteAsset;
use yii\helpers\Json;
use mdm\admin\components\Configs;

/* @var $this yii\web\View */
/* @var $model backend\modules\master\models\UserDetails */
/* @var $form yii\widgets\ActiveForm */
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




    <?php $form = ActiveForm::begin(['enableAjaxValidation' => false]);?>
                            <div class="card items">
                                <div class="no-gutters row">
                                    <div class="col-md-12 col-lg-12">
                                        <ul class="list-group list-group-flush">
                                            <li class="bg-transparent list-group-item">
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-outer">
                                                        <div class="widget-content-wrapper row">
                                                            <div class="col-md-6">


                                                                <?php if ($update=='update') {?>

                                                                    <div><font size="5px">Update Role</font></div>
                                                                   
                                                                 <?php } else { ?>

                                                                    <div><font size="5px">Add Role</font></div>
                                                                 
                                                                 <?php } ?>  

                                                            </div>
                                                            <div class="col-md-6 text-right" >
                                                                <!-- <div> -->
                                                                    <a href="<?=Url::base()?>/admin/role/index" class="btn btn-warning btn-rounded" style='color: white;'><i class="fa fa-chevron-circle-left"></i> Back
                                                                    </a>           
                                                                <!-- </div> -->
                                                            </div>
                                                           
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                          
                                        </ul>
                                    </div> 
                                </div>
                            </div>
                        <!-- </div> -->


<div class="card items" >
                <div class="card-body">
                 

 <?php $form = ActiveForm::begin();?>

                  <div class="form-row"> 
               
                   <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Name <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'name')->textInput(['maxlength' => true,'class'=>"form-control ",'placeholder'=>"Enter Role Name"])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Description </label>
                            <?= $form->field($model, 'description')->textarea(['rows' =>6,'class'=>"form-control ",'placeholder'=>"Enter Description"])->label(false)?>
                        </div>
                  </div>
                  
              <div class="form-group col-md-12">
                  <div class="form-group" style='float: right'>
                    <?php if ($update=='update') {?>
                        <?= Html::submitButton(' Update', ['class' => 'btn btn-warning btn-rounded',]) ?>
                    <?php } else { ?>
                        <?= Html::submitButton(' Submit', ['class' => 'btn btn-warning btn-rounded',]) ?>
                    <?php } ?>
                    
                    <?php if ($update=='update') {?>
                        <a href="<?=Url::base()?>/admin/role/index" class="btn btn-denger btn-rounded" > Cancel</a>
                    <?php } else { ?>
                        <button type=reset class="btn btn-denger btn-rounded" >  Cancel</button>
                    <?php } ?>                                               
                   
                </div>
                
                </div>
            </div>
            <?php ActiveForm::end(); ?>
<?php ob_start();?>
<script type="text/javascript">
 $(function() {

})


</script>
<?php $this->registerJs(preg_replace('~^\s*<script.*>|</script>\s*$~ U', '', ob_get_clean()))?>            
