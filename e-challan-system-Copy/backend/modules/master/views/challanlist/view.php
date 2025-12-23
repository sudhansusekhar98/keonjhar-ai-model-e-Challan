<?php

use yii\helpers\Html;
use yii\widgets\ActiveForm;
use yii\helpers\Url;
use backend\modules\master\models\ViolationType;

/* @var $this yii\web\View */
/* @var $model app\models\Challanlist */
/* @var $form yii\widgets\ActiveForm */
?>
<style>
 .wrapped{
    position: relative;
    width:750px;
    height:464px;
    overflow:hidden;
}
.absolute{position: absolute;}
.modal-zoom-large-photo-wrap{
    position: absolute;
    width: 100%;
    height: 100%;
    transform-origin: 0 0 0;
    transition: transform 0.3s;
    transition-timing-function: ease-in-out;
    transform: translate(0,0) scale(1);
}
.zoom-out-cursor{
    cursor:zoom-out;
}

.zoom-in-cursor{
    cursor:zoom-in;
}

.personal-info {
    list-style: none;
    margin-bottom: 0;
    padding-left: 0;
    padding-bottom: 20px;
}

.personal-info li {
    margin-bottom: 10px;
}
.personal-info li .title {
    width: 45%;
    font-size: 15px;
}
.rowview {
    display: -ms-flexbox;
    display: flex;
    -ms-flex-wrap: wrap;
    flex-wrap: wrap;
    font-size: 15px;
    margin-right: 15px;
    margin-left: 15px;
}

.offence-info {
    list-style: none;
    margin-bottom: 0;
    padding-left: 0;
    padding-bottom: 20px;
}

.offence-info li .text {
    color: #888da8;
    display: block;
    overflow: hidden;
    /* height: 20px; */
}

.offence-info li .title {
    width: 45%;
    font-size: 15px;
}


.offence-info li .title {
    color: #515365;
    float: left;
    font-weight: bold;
    margin-right: 30px;
    /*width: 30%;*/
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
                                                                    <div><font size="5px">View Details</font></div>
                                                            </div>
                                                            <div class="col-lg-6 text-right" >

                                                                 <?php if ($model->status == '2') { ?>
                                                                    <a href="<?= Url::base() ?>/master/challanlist/index?rejected=true" class="btn btn-warning btn-rounded" style='color: white;'><i class="fa fa-chevron-circle-left"></i> Back
                                                                    </a>

                                                                <?php  } else { ?>

                                                                    <a href="<?= Url::base() ?>/master/challanlist/index?created=true" class="btn btn-warning btn-rounded" style='color: white;'><i class="fa fa-chevron-circle-left"></i> Back
                                                                    </a>

                                                                <?php } ?>


                                                                  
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
<div class="rowview ">
                      <div class="col-md-12">
                         <div class="card-box">
                       
                        
                         <div class="rowview">
                        <div class="col-md-6" style="margin-top: 20px;">
                        <h4 class="card-title">Vehicle Details</h4>
                                             <ul class="personal-info">
                                                 <li>
                                                    <span class="title">Vehicle Category:</span>
                                                    <span class="text"><?=$vehctg?> </span>
                                                </li>
                                                <li>
                                                    <span class="title">Vehicle Number:</span>
                                                    <span class="text"><?=$model->vehicle_no?></span>
                                                </li>
                                                <li>
                                                    <span class="title">Vehicle Maker:</span>
                                                    <span class="text"><?=$maker?></span>
                                                </li>
                                                <li>
                                                    <span class="title">Vehicle Color:</span>
                                                    <span class="text"><?= $color ?></span>
                                                </li>
                                                 <li>
                                                    <span class="title">Vehicle Model:</span>
                                                    <span class="text"><?= $model_no ?></span>
                                                </li>
                                                </ul> 
                                                </div>

                                                <div class="col-md-6" style="margin-top: 20px;">
                                                <h4 class="card-title" style="visibility: hidden;">Basic Details</h4>
                                 
                                            <ul class="personal-info">    
                                                
                                                <li>
                                                    <span class="title">Date:</span>
                                                    <span class="text"><?= $model->date ?></span>
                                                </li>
                                                <li>
                                                    <span class="title">Location:</span>
                                                    <span class="text"><?= $model->location ?></span>
                                                </li>
                                                

                                                 <li>
                                                    <span class="title">Reason Of Rejection:</span>
                                                    <span class="text"><?=$model->reason?></span>
                                                </li>                                                   
												<!-- <li>
                                                    <span class="title">Transaction No:</span>
                                                    <span class="text"><?= $model->transaction_no ?></span>
                                                </li> -->
                                               
                                            </ul>
                                            </div>
                                        </div>
</div>
</div>
</div>
</div> 

<div class="card item" >
<div class="rowview ">
                      <div class="col-md-12">
                         <div class="card-box">
                       
                        
                         <div class="rowview">
                        <div class="col-md-6" style="margin-top: 20px;">
                        <h4 class="card-title">Offences Details</h4>
                                             <ul class="offence-info">
                                                 <li>
                                                    <span class="title">Offences Violated:</span>
                                                    <span class="text"> 

                                                        <?php
                                                    $violation = explode(',',$model->violation_type);
                                                    $v_array = array();
                                                    if($violation!=''){ 
                                                    foreach($violation as $v)
                                                    {?>
                                                           <?php $v_name = ViolationType::find()->where(['offence_id'=>$v])->one(); 
                                                           $v_array[] = $v_name->offence ?> 
                                                    <?php }}?>
                                                    
                                                    <?php $v_list = implode(',', $v_array); ?>
                                                     <?= $v_list; ?>
                                                  
                                                    </span>
                                                </li>
                                                <li>
                                                    <span class="title">Transaction Number:</span>
                                                    <span class="text"><?=$model->transaction_no?></span>
                                                </li>

                                                

                                               <br>
                                                </ul> 
                                                </div>

                                               
                                                
                                 
                                            
                                            </div>
                                        </div>
</div>
</div>
</div>                                 

                        
                       
<div class="card item">
    <div class="rowview ">
        <div class="col-md-12">
            <div class="card-box">
                <div class="rowview">
                    <div class="col-md-12" style="margin-top: 20px; padding-bottom:20px;">
                        <h4 class="card-title"></h4>

                        <table>
                            <thead>
                                <tr>
                                    <th style="padding: 10px;">Vehicle No Image</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>
                                        <?php
                                        $images = explode(',', $model->image_capture);
                                        $ct = 1;
                                        if ($images != '') {
                                            foreach ($images as $image) { ?>
                                                <a href="#" class="pop" style="padding-right: 10px; padding-bottom:10px; text-decoration: none;">
                                                    <img id="<?= $model->vehicle_no . '-' . $ct ?>" class="captured-image" src="<?= Url::base() . '/offence-images/' . $image . "" ?>" alt="Img" style="width:250px;max-width:250px; padding-bottom: 10px;"> </a>
                                        <?php $ct++;
                                            }
                                            // echo $form->field($model, 'is_contextimage_checked')->checkBox(array('size' => 1, 'maxlength' => 1, 'value' => '1', 'uncheckValue' => '0', 'label' => ''));
                                        } ?>
                                    </td>
                                    <?php if (isset($model->snapshot1)) { ?>
                                        <td>
                                            <?php
                                            $images = explode(',', $model->snapshot1);
                                            $ct = 1;
                                            if ($images != '') {
                                                foreach ($images as $image) { ?>
                                                    <a href="#" class="pop" style="padding-right: 10px; padding-bottom:10px; text-decoration: none;">
                                                        <img id="<?= $model->vehicle_no . '-' . $ct ?>" class="captured-image" src="<?= Url::base() . '/offence-images/' . $image . "" ?>" alt="Img" style="width:250px;max-width:250px; padding-bottom: 10px;"> </a>
                                            <?php $ct++;
                                                }
                                                // echo $form->field($model, 'is_snapshot1_checked')->checkBox(array('size' => 1, 'maxlength' => 1, 'value' => '1', 'uncheckValue' => '0', 'label' => ''));
                                            } ?>
                                        </td>
                                    <?php } ?>
                                    <?php if (isset($model->snapshot2)) { ?>
                                        <td>
                                            <?php
                                            $images = explode(',', $model->snapshot2);
                                            $ct = 1;
                                            if ($images != '') {
                                                foreach ($images as $image) { ?>
                                                    <a href="#" class="pop" style="padding-right: 10px; padding-bottom:10px; text-decoration: none;">
                                                        <img id="<?= $model->vehicle_no . '-' . $ct ?>" class="captured-image" src="<?= Url::base() . '/offence-images/' . $image . "" ?>" alt="Img" style="width:250px;max-width:250px; padding-bottom: 10px;"> </a>
                                            <?php $ct++;
                                                }
                                                // echo $form->field($model, 'is_snapshot2_checked')->checkBox(array('size' => 1, 'maxlength' => 1, 'value' => '1', 'uncheckValue' => '0', 'label' => ''));
                                            } ?>
                                        </td>
                                    <?php } ?>
                                </tr>
                                <tr>
                                    <?php if (isset($model->snapshot3)) { ?>
                                        <td>
                                            <?php
                                            $images = explode(',', $model->snapshot3);
                                            $ct = 1;
                                            if ($images != '') {
                                                foreach ($images as $image) { ?>
                                                    <a href="#" class="pop" style="padding-right: 10px; padding-bottom:10px; text-decoration: none;">
                                                        <img id="<?= $model->vehicle_no . '-' . $ct ?>" class="captured-image" src="<?= Url::base() . '/offence-images/' . $image . "" ?>" alt="Img" style="width:250px;max-width:250px; padding-bottom: 10px;"> </a>
                                            <?php $ct++;
                                                }
                                                // echo $form->field($model, 'is_snapshot3_checked')->checkBox(array('size' => 1, 'maxlength' => 1, 'value' => '1', 'uncheckValue' => '0', 'label' => ''));
                                            } ?>
                                        </td>
                                    <?php } ?>
                                    <?php if (isset($model->snapshot4)) { ?>
                                        <td>
                                            <?php
                                            $images = explode(',', $model->snapshot4);
                                            $ct = 1;
                                            if ($images != '') {
                                                foreach ($images as $image) { ?>
                                                    <a href="#" class="pop" style="padding-right: 10px; padding-bottom:10px; text-decoration: none;">
                                                        <img id="<?= $model->vehicle_no . '-' . $ct ?>" class="captured-image" src="<?= Url::base() . '/offence-images/' . $image . "" ?>" alt="Img" style="width:250px;max-width:250px; padding-bottom: 10px;"> </a>
                                            <?php $ct++;
                                                }
                                                // echo $form->field($model, 'is_snapshot4_checked')->checkBox(array('size' => 1, 'maxlength' => 1, 'value' => '1', 'uncheckValue' => '0', 'label' => ''));
                                            } ?>
                                        </td>
                                    <?php } ?>
                                    <?php if (isset($model->snapshot5)) { ?>
                                        <td>
                                            <?php
                                            $images = explode(',', $model->snapshot5);
                                            $ct = 1;
                                            if ($images != '') {
                                                foreach ($images as $image) { ?>
                                                    <a href="#" class="pop" style="padding-right: 10px; padding-bottom:10px; text-decoration: none;">
                                                        <img id="<?= $model->vehicle_no . '-' . $ct ?>" class="captured-image" src="<?= Url::base() . '/offence-images/' . $image . "" ?>" alt="Img" style="width:250px;max-width:250px; padding-bottom: 10px;"> </a>
                                            <?php $ct++;
                                                }
                                                // echo $form->field($model, 'is_snapshot5_checked')->checkBox(array('size' => 1, 'maxlength' => 1, 'value' => '1', 'uncheckValue' => '0', 'label' => ''));
                                            } ?>
                                        </td>
                                    <?php } ?>
                                </tr>
                                <tr>
                                    <?php if (isset($model->snapshot6)) { ?>
                                        <td>
                                            <?php
                                            $images = explode(',', $model->snapshot3);
                                            $ct = 1;
                                            if ($images != '') {
                                                foreach ($images as $image) { ?>
                                                    <a href="#" class="pop" style="padding-right: 10px; padding-bottom:10px; text-decoration: none;">
                                                        <img id="<?= $model->vehicle_no . '-' . $ct ?>" class="captured-image" src="<?= Url::base() . '/offence-images/' . $image . "" ?>" alt="Img" style="width:250px;max-width:250px; padding-bottom: 10px;"> </a>
                                            <?php $ct++;
                                                }
                                                // echo $form->field($model, 'is_snapshot6_checked')->checkBox(array('size' => 1, 'maxlength' => 1, 'value' => '1', 'uncheckValue' => '0', 'label' => ''));
                                            } ?>
                                        </td>
                                    <?php } ?>
                                    <?php if (isset($model->snapshot7)) { ?>
                                        <td>
                                            <?php
                                            $images = explode(',', $model->snapshot4);
                                            $ct = 1;
                                            if ($images != '') {
                                                foreach ($images as $image) { ?>
                                                    <a href="#" class="pop" style="padding-right: 10px; padding-bottom:10px; text-decoration: none;">
                                                        <img id="<?= $model->vehicle_no . '-' . $ct ?>" class="captured-image" src="<?= Url::base() . '/offence-images/' . $image . "" ?>" alt="Img" style="width:250px;max-width:250px; padding-bottom: 10px;"> </a>
                                            <?php $ct++;
                                                }
                                                // echo $form->field($model, 'is_snapshot7_checked')->checkBox(array('size' => 1, 'maxlength' => 1, 'value' => '1', 'uncheckValue' => '0', 'label' => ''));
                                            } ?>
                                        </td>
                                    <?php } ?>
                                    <?php if (isset($model->snapshot8)) { ?>
                                        <td>
                                            <?php
                                            $images = explode(',', $model->snapshot5);
                                            $ct = 1;
                                            if ($images != '') {
                                                foreach ($images as $image) { ?>
                                                    <a href="#" class="pop" style="padding-right: 10px; padding-bottom:10px; text-decoration: none;">
                                                        <img id="<?= $model->vehicle_no . '-' . $ct ?>" class="captured-image" src="<?= Url::base() . '/offence-images/' . $image . "" ?>" alt="Img" style="width:250px;max-width:250px; padding-bottom: 10px;"> </a>
                                            <?php $ct++;
                                                }
                                                // echo $form->field($model, 'is_snapshot8_checked')->checkBox(array('size' => 1, 'maxlength' => 1, 'value' => '1', 'uncheckValue' => '0', 'label' => ''));
                                            } ?>
                                        </td>
                                    <?php } ?>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

            <?php $form = ActiveForm::begin(['enableAjaxValidation' => false]);?>                            
                    <div class="form-group col-md-12">
                  <div class="form-group" style='float: right'>
                 <?php if($model->status =='0')
                  {?>
                  <button type="submit" class="btn btn-warning btn-rounded" value="1" name="create"><i class="fa fa-check" aria-hidden="true"></i>Create Challan</button>
                  <button type="submit" class="btn btn-denger btn-rounded" value="2" name="reject"><i class="fa fa-times" aria-hidden="true"></i>Reject Challan</button>
                  <?php
                }else{

                }?>
                    
                </div>
                
                </div>
            <?php ActiveForm::end(); ?>
            </div>

<div class="modal fade" id="imagemodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg"  >
    <div class="modal-content" style="border-radius:10px" >
      <div class="modal-header">
        <h4 class="modal-title" id="myModalLabel">Image Preview</h4>
        <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button> 
      </div>
      <div class="modal-body">
        <div class="wrapped">
            <div class="modal-zoom-large-photo-wrap">
                <div class="absolute">
                   <a id="modal-zoom-photo" class="zoom-in-cursor" href="#"><img src="" id="imagepreview" style="width: 750px; height: 464px;" ></a>
             </div>
           </div>
        </div>   
      </div>
      
    </div>
  </div>
</div>

<!-- Modal For Vedio -->
<div id="clicked-vedio" class="modal fade">
    <div class="modal-dialog modal-lg">
        <div class="modal-content" style="border-radius:10px">
            <div class="modal-header">
                 <h4 class="modal-title">Video Preview</h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            </div>
            <div class="modal-body">
                <iframe id="vedio" width="750" height="464" src="" frameborder="0" allowfullscreen >
                </iframe>
            </div>
        </div>
    </div>
</div>            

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


$(".pop").on("click", function() {
    var spific_img = $(this).children('.captured-image').attr('src');
   $('#imagepreview').attr('src', spific_img);
   $('#imagemodal').modal('show');
})

var current = {x: 0, y: 0, zoom: 1};
$(document).on("click","#modal-zoom-photo",function(e){
    
    if(current.zoom > 1){
        current = {x: 0, y: 0, zoom: 1};
        $(this).removeClass().addClass("zoom-in-cursor");
    }
    else{
        $(this).removeClass().addClass("zoom-out-cursor");
        var offset = $(".modal-zoom-large-photo-wrap").offset();
         var coef = e.shiftKey || e.ctrlKey ? 0.5 : 2,
            delm = document.documentElement,
            oz = current.zoom,
            nz = current.zoom * coef,
            sx = delm.scrollLeft,
            sy = delm.scrollTop,
            ox = offset.left,
            oy = offset.top,
            mx = e.clientX - ox + sx,
            my = e.clientY - oy + sy,
            ix = (mx - current.x) / oz,
            iy = (my - current.y) / oz,
            nx = ix * nz,
            ny = iy * nz,
            cx = (ix + (mx - ix) - nx),
            cy = (iy + (my - iy) - ny)
        ;
          current.zoom = nz;
          current.x = cx;
          current.y = cy;
    }
        
    $(".modal-zoom-large-photo-wrap").css({
      '-webkit-transform' : 'translate('+current.x+'px, '+current.y+'px) scale(' + current.zoom + ')',
      '-moz-transform'    : 'translate('+current.x+'px, '+current.y+'px) scale(' + current.zoom + ')',
      '-ms-transform'     : 'translate('+current.x+'px, '+current.y+'px) scale(' + current.zoom + ')',
      '-o-transform'      : 'translate('+current.x+'px, '+current.y+'px) scale(' + current.zoom + ')',
      'transform'         : 'translate('+current.x+'px, '+current.y+'px) scale(' + current.zoom + ')'
    });
    return false;
});

$(".popvedio").on("click", function() {
    var spific_vedio = $(this).children().children('.captured-vedio').attr('src');
   $('#vedio').attr('src', spific_vedio);
   $('#clicked-vedio').modal('show');
});

})


</script>
<?php $this->registerJs(preg_replace('~^\s*<script.*>|</script>\s*$~ U', '', ob_get_clean()))?>            









