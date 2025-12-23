<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use yii\jui\DatePicker;

/* @var $this yii\web\View */
/* @var $model app\models\Challanlist */
/* @var $form yii\widgets\ActiveForm */
?>

<style>
    .dj-red{
        color:red;
    
    }
.error-help{
    color:red;
    margin-top: -5px;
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
                                                                    <div><font size="5px">Add Offence</font></div>
                                                            </div>
                                                            <div class="col-lg-6 text-right" >
                                                                    <a href="<?=Url::base()?>/master/challanlist/index" class="btn btn-warning btn-rounded" style='color: white;'><i class="fa fa-chevron-circle-left"></i> Back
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
                            <?= $form->field($model, 'vehicle_no')->textInput(['maxlength' => true,'class'=>"form-control",'placeholder'=>'Enter Vehicle No For eg:OR-00-BR-0000'])->label(false)?>
                        </div>
                    </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Violation Type<span class="dj-red">*</span> </label>
                            <?= $form->field($model, 'violation_type')->textInput(['maxlength' => true,'class'=>"form-control",'placeholder'=>'Enter Violation Type'])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Date <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'date')->textInput(['type' => 'date','maxlength' => true,'class'=>"form-control ",'placeholder'=>'Enter Date'])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                     <div class="position-relative form-group">
                            <label for="notes" class="">Location <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'location')->textInput(['maxlength' => true,'class'=>"form-control",'placeholder'=>'Enter Location'])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Price <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'price')->textInput(['maxlength' => true,'class'=>"form-control",'placeholder'=>'Enter price'])->label(false)?>
                                
                        </div>
                        </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Image Capture <span class="dj-red">*</span></label>
                            <?= $form->field($model, 'image_capture[]')->fileInput(['multiple' => true,'accept' => 'image/*'])->label(false)?>
                        </div>
                  </div>
                  <div class="form-group col-md-6">
                    <div class="position-relative form-group">
                            <label for="notes" class="">Video <span class="dj-red">*</span></label>
                                <?= $form->field($model, 'video[]')->fileInput(['multiple' => true,'accept' => 'video/*,.mkv,.mp4,.3gp,.flv,.mov,.wmv,.avi'])->label(false)?>
                        </div>
                  </div>

              <div class="form-group col-md-12">
                  <div class="form-group" style='float: right'> 
                        <?= Html::submitButton('<i class="fa fa-check" aria-hidden="true"></i> Create', ['class' => 'btn btn-warning btn-rounded','id'=>'create']) ?>
                        <a href="<?=Url::base()?>/master/challanlist/index" class="btn btn-denger btn-rounded",id="reject"><i class="fa fa-times" aria-hidden="true"></i> Cancel</a>                  
                </div>
                
                </div>
            </div>
            <?php ActiveForm::end(); ?>

<?php ob_start();?>
<script type="text/javascript">
$(function() {
function imagePreview(fileInput) {
    if (fileInput.files && fileInput.files[0]) {
        var fileReader = new FileReader();
        fileReader.onload = function (event) {
            $('.img').replaceWith('<img src="'+event.target.result+'" width="100px" height="100px"/>');
        };
        fileReader.readAsDataURL(fileInput.files[0]);
    }
}
$(".upload").change(function () {
    imagePreview(this);
});


$( "#create" ).click(function(e) {
    e.preventDefault();
   $(this).attr('disabled','disabled');
   setTimeout(function(){
    $('#create').removeAttr('disabled');  
   },5000);
   $(this).submit();
});

})


</script>
<?php $this->registerJs(preg_replace('~^\s*<script.*>|</script>\s*$~ U', '', ob_get_clean()))?>            








