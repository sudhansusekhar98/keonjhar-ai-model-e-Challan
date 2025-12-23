<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\bootstrap\Modal;
use yii\helpers\Url;
use yii\web\JsonParser;
use yii\widgets\ActiveForm;
use wbraganca\videojs\VideoJsWidget;
use backend\models\AuthAssignment;
use backend\models\AuthItemChild;
use backend\modules\master\models\ViolationType;
// use dosamigos\datepicker\DatePicker;


$id = Yii::$app->user->identity->id;
$assign = AuthAssignment::find()->where(['user_id'=>$id])->one();

/* @var $this yii\web\View */
/* @var $searchModel app\models\ChallanlistSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('app', 'Challanlists');
$this->params['breadcrumbs'][] = $this->title;
$count = 1;
?>
<style>
   .text-wrap{
white-space: -moz-pre-wrap !important;  /* Mozilla, since 1999 */
white-space: -pre-wrap;      /* Opera 4-6 */
white-space: -o-pre-wrap;    /* Opera 7 */
white-space: pre-wrap;       /* css-3 */
word-wrap: break-word;       /* Internet Explorer 5.5+ */
white-space: -webkit-pre-wrap; /* Newer versions of Chrome/Safari*/
word-break: break-all;
white-space: normal;
}
  .btn{
  border-radius: 0%;
  }

  .btn, .btn:hover {
    color: #141212;
}

.grid-view a {
    color: #141212;
    text-decoration: none !important;
}
.btn-dang {
    background: #fff;
    border: 1px solid #fff;
    box-shadow: -2px 4px 4px 0px rgb(49 47 47 / 56%);
    border-radius: 5px;
}
  .wrapped{
    position: relative;
    width:750px;
    height:464px;
    overflow:hidden;
}
/*.card-body {
    min-height: 1px;
    padding: 1.25rem;
    font-size: 14px;
}*/
/*.grid-view a
{
    color: white;
    text-decoration: none !important;
}*/
.grid-view th a
{
    color: #6c746e !important;
    text-decoration: none !important;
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

.tab-active{
    background-image: linear-gradient(to right, #47aa1d 0%, #85CE36 50%,#47aa1d 100%);
    border-radius: 5px;
    color: #fff !important;
    transition: all .2s ease-in-out;
    background-size: 200% 100%;
    margin: 10px 10px;
    /* text-transform: uppercase; */
    box-shadow: 0px 4px 12px 0px rgb(133 206 54);
    letter-spacing: 0.5px;
    border: unset;
    font-size: bold;
}
.inactive {
    background-image: linear-gradient(to right, #d6e6d0 0%, #d6e6d0 50%,#d6e6d0 100%);
    border-radius: 5px;
    color: #908484 !important;
    transition: all .2s ease-in-out;
    background-size: 200% 100%;
    margin: 10px 10px;
    /* text-transform: uppercase; */
    /*box-shadow: 0px 4px 12px 0px rgb(116 122 109);*/
    letter-spacing: 0.5px;
    border: unset;
}
button.btn.btn-info.btn-rounded.dj-search.delete {
        margin-top: 25px;
        border-radius: 5px;
    }

</style>
<?php if (Yii::$app->session->hasFlash('success')): ?>
<div class="alert alert-success alert-dismissable" style="text-align: center;">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
     <?= Yii::$app->session->getFlash('success') ?>
</div>
<?php endif; ?>
<?php if (Yii::$app->session->hasFlash('error')): ?>
<div class="alert alert-danger alert-dismissable" style="text-align: center;">
     <button aria-hidden="true" data-dismiss="alert" class="close" type="button"></button>
     <?= Yii::$app->session->getFlash('error') ?>
</div>

<?php endif; ?>

<div class="main-card mb-3 card">

    <div class="card-body">
         <label for="notes" style="font-size: 20px">Delete Offence</label>
        <!-- <form class="dj-sale-form collapse" id="search-look"> -->
        <?php $form = ActiveForm::begin(['method' => 'post', 'options' => ['class' => "dj-sale-form"]]); ?>

        <div class="form-row">

            <div class="col-md-3">
                <div class="position-relative form-group">
                    <label for="notes">From</label>
                    <?= $form->field($model, 'from_date')->textInput(['type' => 'date', 'maxlength' => true, 'class' => "form-control"])->label(false) ?>
                    <!-- <input name="amount" id="amount" type="date" class="form-control"> -->
                </div>
            </div>
            <div class="col-md-3">
                <div class="position-relative form-group">
                    <label for="notes">To</label>
                    <?= $form->field($model, 'to_date')->textInput(['type' => 'date', 'maxlength' => true, 'class' => "form-control"])->label(false) ?>
                    <!-- <input name="amount" id="amount" type="date" class="form-control"> -->
                </div>
            </div>
            <div class="col-md-3 dj-btn-align" style="padding-top: 5px">
                <!-- <a href="#" class="btn btn-primary btn-rounded dj-search"><i class="fa fa-search"></i> -->
                <button class="btn btn-info btn-rounded dj-search delete" style="padding: 9px 21px"><i class="fa fa-trash"></i> Delete</button>
            </div>
        </div>
        <?php ActiveForm::end(); ?>

    </div>
</div>


<div class="main-card mb-3 card">

    <div class="card-body">
         <label for="notes" style="font-size: 20px">Find Vehicle No</label>
        <!-- <form class="dj-sale-form collapse" id="search-look"> -->
        <?php $form = ActiveForm::begin(['method' => 'post', 'options' => ['class' => "dj-sale-form"]]); ?>

        <div class="form-row">

            <div class="col-md-6">
                <div class="position-relative form-group">
                    <label for="notes">Vehicle No</label>
                    <?= $form->field($model, 'offence_vehicle_no')->textInput(['type' => 'text', 'maxlength' => true, 'class' => "form-control"])->label(false) ?>
                    <!-- <input name="amount" id="amount" type="date" class="form-control"> -->
                </div>
            </div>
        
            <div class="col-md-3 dj-btn-align" style="padding-top: 5px">
                <!-- <a href="#" class="btn btn-primary btn-rounded dj-search"><i class="fa fa-search"></i> -->
                <button class="btn btn-info btn-rounded dj-search delete" style="padding: 9px 21px"><i class="fa fa-search"></i> Search</button>
            </div>



            <a  class="btn btn-info btn-rounded dj-search delete"  style="border-radius: 5px; margin-bottom: 20px; margin-top: 37px;"  href="<?=Url::base().'/master/challanlist/demo'?>" role="button" aria-expanded="false" aria-controls="search-look" type="button" title='Refresh Page'><i class="fa fa-refresh" aria-hidden="true"></i></a>
        </div>
        <?php ActiveForm::end(); ?>

    </div>
</div>






 <!-- <div class="container-fluid"> -->
          <!-- ============================================================== -->
          <!-- Start Page Content -->
          <!-- ============================================================== -->
          <div class="row">
            <div class="card">
                <div class="card items">
                                <div class="no-gutters row">
                                    <div class="col-md-12">
                                        <ul class="list-group list-group-flush">
                                            <li class="bg-transparent list-group-item">
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-outer">
                                                        <div class="widget-content-wrapper row">
                                                            <div class="col-md-6">
                                                                <div><font size="5px" style="margin-left: -1px;"><strong>Offence  Check Verification</strong></font></div>
                                                            </div>
                                                            <div class="col-md-6 text-right" >



                                                                                                                      
                                                            </div>
                                                           
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                          
                                        </ul>
                                    </div> 
                                </div>
            </div>

        <div class="card items">

                <div class="card-body">

                

                     <?=GridView::widget([
    'dataProvider' => $dataProvider,
    'columns' => [
        ['class' => 'yii\grid\SerialColumn'],
        // [
        //     'label' => 'Client Name',
        //     'attribute' => 'username',
        //     'value' => function ($data) {
        //         return $data->username;
        //     },
        // ],
      
        [
            'label' => 'Vehicle No',
            'headerOptions' => ['style' => 'color:#6c746e'],
            'attribute' => 'vehicle_no',
            'value' => function ($data) {
                return $data->vehicle_no;
            },
        ],
        [
            'label' => 'Violation Type',
            'headerOptions' => ['style' => 'color:#6c746e'],
            // 'attribute' => 'vehicle_no',
            'value' => function ($data) {
                $v = $data->violation_type;
                $connection = Yii::$app->getDb();
                $command = $connection->createCommand("
                    SELECT offence
                    FROM violation_type
                    WHERE offence_id =$v"); 
                    $result = $command->queryAll();
                    return $result[0]['offence'];
            },
        ],
        [
            'label' => 'Date',
            'attribute' => 'date',
            'value' => function ($data) {
                return $data->date;
            },
        ],
        
        // 'email:email',
        [
            'label' => 'Location',
            'headerOptions' => ['style' => 'color:#6c746e'],
            'attribute' => 'location',
            'value' => function ($data) {
                return $data->location;
            },
        ],
        
       
        [
            'label' => 'Image',
            'headerOptions' => ['style' => 'color:#6c746e'],
            'format'=>'raw',
            'value' => function ($data) {
               $images = $data->image_capture;
               return "<a href='#' class='pop'>

                                ".Html::img(Yii::$app->request->BaseUrl.'/offence-images/'.$images,['width' => '70px','class'=>'captured-image'])."    
                               </a>";
            },
        ],
        [
            'label' => 'Vehicle No. Image',
            'headerOptions' => ['style' => 'color:#6c746e'],
            'format'=>'raw',
            'value' => function ($data) {
               $images = $data->vehicle_no_image;
               return "<a href='#' class='pop'>

                                ".Html::img(Yii::$app->request->BaseUrl.'/offence-images/'.$images,['width' => '70px','class'=>'captured-image'])."    
                               </a>";
            },
        ],
        // [
        //     'label' => 'Price',
        //     'headerOptions' => ['style' => 'color:#6c746e'],
        //     'attribute' => 'price',
        //     'value' => function ($data) {
        //         return $data->price;
        //     },
        // ],
        [
             'label' => 'Action',
             // 'attribute' => 'username',
                'headerOptions' => ['style' => 'color:#6c746e'],
                'format'=>'raw',
                'contentOptions'=>[ 'style'=>'width: 35px'],
                'value' => function ($data) use ($assign) {

                    $offences = ViolationType::find()->all();

                 $start ='<div class="d-inline-block dropdown">
                            <button type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false" class="btn-shadow dropdown-toggle btn btn-info dj-action-btn" style="border-radius: 5px; ">Add</button>
                            <div tabindex="-1" role="menu" aria-hidden="true" class="dropdown-menu dropdown-menu-right dj-action-drop" style="transform: translate3d(-330px, -186px, 0px) !important; border-radius:5px;">
                                <ul class="nav flex-column">';
                 $offence_list = '';                

                          foreach ($offences as $key => $value) 
                          {
                            if($value->offence_id=='6448' || $value->offence_id=='6447' || $value->offence_id=='6443')
                                $offence_list = $offence_list.''. '<li class="nav-item">
                                                '.Html::a($value->offence,['addoriginal','v_no' =>$data->slno,'offence_id'=>$value->offence_id],['class' => 'btn btn-dang text-wrap']).'
                                            </li>';                    
                          }                         
                             
                    $update_list = '<li class="nav-item">
                                                '.Html::a('Update VehicleNo',['demo-edit','v_no' =>$data->slno],['class' => 'btn btn-dang text-wrap']).'</li>';                 
                                   
                    $end = '</ul> </div> </div>';
                    $b = Html::a('Remove',['deleteoffence','v_no' =>$data->slno],['class' => 'btn btn-danger','style'=>'border-radius:5px!important;'])    ;


                    return $start .''. $offence_list .''.$update_list.''. $end.'    '.$b;
				          	// $a = Html::a('Add',['addoriginal','v_no' =>$data->slno],['class' => 'btn btn-info','style'=>'border-redius:10px'])    ;
               //      $b = Html::a('Remove',['deleteoffence','v_no' =>$data->slno],['class' => 'btn btn-danger','style'=>'border-redius:10px'])    ;

               //      return $a . '       ' .$b;
                },
            
            ],
    ],
]);?>
                  
                  </div>
                </div>
              </div>

<!-- Modal For Image -->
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
                <iframe id="vedio" width="750" height="464" src="" frameborder="0" allowfullscreen>
                </iframe>
            </div>
        </div>
    </div>
</div>

<?php ob_start();?>
<script type="text/javascript">
$(function() {


     setTimeout(function() {
    $(".alert").animate({opacity: 1.0}, 3000).slideUp().fadeOut("slow");
}, 2000);

$("#zero_config").DataTable({
  "scrollX":true
});
});

$(".pop").on("click", function() {
    var spific_img = $(this).children('.captured-image').attr('src');
   $('#imagepreview').attr('src', spific_img);
   $('#imagemodal').modal('show');
})

$(".popvedio").on("click", function() {
    var spific_vedio = $(this).children().children('.captured-vedio').attr('src');
     $('#vedio').attr('src', spific_vedio);
     $('#clicked-vedio').modal('show');
});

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



</script>
<?php $this->registerJs(preg_replace('~^\s*<script.*>|</script>\s*$~ U', '', ob_get_clean()))?>