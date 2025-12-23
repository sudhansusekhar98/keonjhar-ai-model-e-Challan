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
use yii\helpers\ArrayHelper;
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
  .btn{
  border-radius: 10%;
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
.grid-view a
{
    color: white;
    text-decoration: none !important;
}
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
                                                            <div class="col-md-10">
                                                                <div><font size="5px" style="margin-left: -1px;"><strong>Offence Verification</strong></font></div>
                                                            </div>
<div class="col-md-2 excel">
                                                            <?php if(Yii::$app->request->getQueryParams()){?>
                                                                                                                                  <a href="<?=Url::current()?>&excel=true" data-method="post">  <button class="mb-2 mr-2 btn-icon btn  btn-info"><i class="fa fa-file-excel-o" aria-hidden="true"></i>  Excel</button></a>
                                                                                                                              <?php } else{ ?>
                                                                                                                                  <a href="<?=Url::current()?>?excel=true" data-method="post">  <button class="mb-2 mr-2 btn-icon btn  btn-info"><i class="fa fa-file-excel-o" aria-hidden="true"></i>  Excel</button></a>
                                                                                                                              <?php } ?>



                                                                                                                    <?php if(Yii::$app->request->getQueryParams()){?>
                                                                                                                  <a href="<?=Url::current()?>&print=true" data-method="post">  <button class="mb-2 mr-2 btn-icon btn  btn-info"><i class="fa fa-file-excel-o" aria-hidden="true"></i>  Pdf</button></a>
                                                                                                              <?php } else{ ?>
                                                                                                                <a href="<?=Url::current()?>?print=true" data-method="post">  <button class="mb-2 mr-2 btn-icon btn  btn-info"><i class="fa fa-file-excel-o" aria-hidden="true"></i>  Pdf</button></a>
                                                                                                          
                                                                                                              <?php } ?>
                                                                                                            </div>
                                                            <div class="col-md-6 text-right" >



                                                                <?php if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/create'])->one()!='')
                                                                { ?>
                                                                      <a href="<?=Url::base()?>/master/challanlist/create" class="btn btn-warning btn-rounded"> <i class="fa fa-plus-circle" ></i> Create</a>                                   
                                                                <?php } else { ?>
                                                                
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
            <div class="search">
  <?php $form = ActiveForm::begin(['method' => 'get']); ?>
                                    <form>
                                    
                                        <div class="form-row">

                                           <div class="col-md-3 pl-3">
                                                <div class="position-relative form-group">
                                                    <label for="notes">From Date</label>
                                                    <?= $form->field($model, 'date')->textInput(['type'=>'date','class'=>"form-control from_date_val"])->label(false) ?>
                                                </div>
                                            </div>
                                              <div class="col-md-3">
                                                <div class="position-relative form-group">
                                                    <label for="notes">To Date</label>
                                                    <?= $form->field($model, 'to_date')->textInput(['type'=>'date','class'=>"form-control from_date_val"])->label(false) ?>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                              <div class="position-relative form-group">
                                                    <label for="notes">Violation Type</label>
                                                  
                                                     <?= $form->field($model, 'violation_type')->dropDownList(
                                                ArrayHelper::map(ViolationType::find()->all(),'offence_id','offence'),['prompt'=>'Select Violation type']
                                                 )->label(false) ?>
                                                </div>

                                            </div>
                                            <div class="col-md-11 dj-btn-align" style="padding-top: 5px;padding-left: 14px;">
                                            <?= Html::submitButton('<span class="fa fa-search"></span> Search', ['class' => 'btn btn-info btn-rounded dj-search','style'=>"padding: 9px 21px"]) ?>
                                            </div>
                                              <div class="col-md-1">
                                             <a  class="search_field_buttons btn btn-info"  href="<?=Url::base().'/master/challanlist/index'?>" role="button" aria-expanded="false" aria-controls="search-look" type="button" title='Refresh Page'><i class="fa fa-refresh" aria-hidden="true"></i></a>
                                           </div>
                                                                                   </div>
                                      </form>
                                      <?php ActiveForm::end(); ?>
                                      </div>  
        <div class="card items">

                <div class="card-body">

                    <ul class="nav nav-tabs nav-tabs-bottom nav-justified">
                    <?php if ($helmet_violation==true) {?>
                         <li class="nav-item ss"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index" style='text-decoration: none;'> All</a></li>
                         <li class="nav-item "><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?redlight_violation=true" style='text-decoration: none;'> Red Light </a></li>
                         <li class="nav-item ss "><a class="nav-link active tab-active" href="<?=Url::base();?>/master/challanlist/index?helmet=true"  style='text-decoration: none;'><strong>No Helmet</strong></a></li>
                         <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?triple=true"  style='text-decoration: none;'><strong>Triple </strong></a></li>
                         <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?wrongway=true" style='text-decoration: none;'>Wrong Way</a></li>
                         <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?created=true" style='text-decoration: none;'>Challan Verified</a></li>
                         <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?rejected=true" style='text-decoration: none;'>Rejected</a></li>

                         <br><br><br><br>


                          <?=GridView::widget([
                                  'dataProvider' => $dataProvider,
                                  'filterModel' => $searchModel,
                              'columns' => [
                                  ['class' => 'yii\grid\SerialColumn'],
                                  // [
                                  //     'label' => 'Client Name',
                                  //     'attribute' => 'username',
                                  //     'value' => function ($data) {
                                  //         return $data->username;f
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


                                          $violation = explode(',',$data->violation_type);
                                          $v_array = array();
                                          if($violation!=''){ 
                                          foreach($violation as $v)
                                          {
                                              $v_name = ViolationType::find()->where(['offence_id'=>$v])->one(); 
                                              $v_array[] = $v_name->offence;
                                          }
                                          $v_list = implode(',', $v_array);
                                      }
                                          return $v_list;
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
                                  [
                                      'label' => 'Price',
                                      'headerOptions' => ['style' => 'color:#6c746e'],
                                      'attribute' => 'price',
                                      'value' => function ($data) {
                                          return $data->price;
                                      },
                                  ],
                                  [
                                       'label' => 'Action',
                                       // 'attribute' => 'username',
                                          'headerOptions' => ['style' => 'color:#6c746e'],
                                          'format'=>'raw',
                                          'contentOptions'=>[ 'style'=>'width: 35px'],
                                          'value' => function ($data) use ($assign) {
                                               if($data->status==1)
                                               {
                                                  if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/view'])->one()!='')
                                                  {
                                                      return Html::a('Verified',['view', 'v_no' =>$data->slno],['class' => 'btn btn-success']);
                                                  }
                                                  else
                                                  {

                                                  }

                                               }
                                               else if($data->status==2)
                                               {
                                                  if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/view'])->one()!='')
                                                  {
                                                      return Html::a('Rejected',['view', 'v_no' =>$data->slno],['class' => 'btn btn-danger']);
                                                  }
                                                  else
                                                  {

                                                  }
                                               }
                                               else
                                               {
                                                  if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/verify'])->one()!='')
                                                  {
                                                      return Html::a('Verify',['verify','v_no' =>$data->slno],['class' => 'btn btn-info','style'=>'border-redius:10px']);
                                                  }
                                                  else
                                                  {

                                                  }
                                               }
                                          },
                                      
                                      ],
                              ],
                          ]);?>


                    <?php }else if ($triple_riding==true) {?>
                         <li class="nav-item ss"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index" style='text-decoration: none;'> All</a></li>
                         <li class="nav-item "><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?redlight_violation=true" style='text-decoration: none;'> Red Light </a></li>
                         <li class="nav-item ss "><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?helmet=true"  style='text-decoration: none;'>No Helmet</a></li>
                         <li class="nav-item ss "><a class="nav-link active tab-active" href="<?=Url::base();?>/master/challanlist/index?triple=true"  style='text-decoration: none;'><strong>Triple </strong></a></li>
                         <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?wrongway=true" style='text-decoration: none;'>Wrong Way</a></li>
                         <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?created=true" style='text-decoration: none;'>Challan Verified</a></li>
                         <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?rejected=true" style='text-decoration: none;'>Rejected</a></li>

                         <br><br><br><br>

                         <?=GridView::widget([
                                  'dataProvider' => $dataProvider,
                                  'filterModel' => $searchModel,
                              'columns' => [
                                  ['class' => 'yii\grid\SerialColumn'],
                                  // [
                                  //     'label' => 'Client Name',
                                  //     'attribute' => 'username',
                                  //     'value' => function ($data) {
                                  //         return $data->username;f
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


                                          $violation = explode(',',$data->violation_type);
                                          $v_array = array();
                                          if($violation!=''){ 
                                          foreach($violation as $v)
                                          {
                                              $v_name = ViolationType::find()->where(['offence_id'=>$v])->one(); 
                                              $v_array[] = $v_name->offence;
                                          }
                                          $v_list = implode(',', $v_array);
                                      }
                                          return $v_list;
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
                                  [
                                      'label' => 'Price',
                                      'headerOptions' => ['style' => 'color:#6c746e'],
                                      'attribute' => 'price',
                                      'value' => function ($data) {
                                          return $data->price;
                                      },
                                  ],
                                  [
                                       'label' => 'Action',
                                       // 'attribute' => 'username',
                                          'headerOptions' => ['style' => 'color:#6c746e'],
                                          'format'=>'raw',
                                          'contentOptions'=>[ 'style'=>'width: 35px'],
                                          'value' => function ($data) use ($assign) {
                                               if($data->status==1)
                                               {
                                                  if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/view'])->one()!='')
                                                  {
                                                      return Html::a('Verified',['view', 'v_no' =>$data->slno],['class' => 'btn btn-success']);
                                                  }
                                                  else
                                                  {

                                                  }

                                               }
                                               else if($data->status==2)
                                               {
                                                  if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/view'])->one()!='')
                                                  {
                                                      return Html::a('Rejected',['view', 'v_no' =>$data->slno],['class' => 'btn btn-danger']);
                                                  }
                                                  else
                                                  {

                                                  }
                                               }
                                               else
                                               {
                                                  if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/verify'])->one()!='')
                                                  {
                                                      return Html::a('Verify',['verify','v_no' =>$data->slno],['class' => 'btn btn-info','style'=>'border-redius:10px']);
                                                  }
                                                  else
                                                  {

                                                  }
                                               }
                                          },
                                      
                                      ],
                              ],
                          ]);?>
                          
                    <?php } else if ($wrongway_violation==true) {?>
                        <li class="nav-item ss"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index" style='text-decoration: none;'> All</a></li>
                        <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?redlight_violation=true" style='text-decoration: none;'> Red Light  </a></li>
                        <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?helmet=true" style='text-decoration: none;'>No Helmet</a></li>
                        <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?triple=true" style='text-decoration: none;'>Triple  </a></li>
                        <li class="nav-item ss "><a class="nav-link active tab-active" href="<?=Url::base();?>/master/challanlist/index?wrongway=true" style='text-decoration: none;'>Wrong Way</a></li>
                        <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?created=true" style='text-decoration: none;'>Challan Verified</a></li>
                        <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?rejected=true" style='text-decoration: none;'>Rejected</a></li>


                        <br><br><br><br>


                        <?=GridView::widget([
                                'dataProvider' => $dataProvider,
                                'filterModel' => $searchModel,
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


                                        $violation = explode(',',$data->violation_type);
                                        $v_array = array();
                                        if($violation!=''){ 
                                        foreach($violation as $v)
                                        {
                                            $v_name = ViolationType::find()->where(['offence_id'=>$v])->one(); 
                                            $v_array[] = $v_name->offence;
                                        }
                                        $v_list = implode(',', $v_array);
                                    }
                                        return $v_list;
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
                                [
                                    'label' => 'Price',
                                    'headerOptions' => ['style' => 'color:#6c746e'],
                                    'attribute' => 'price',
                                    'value' => function ($data) {
                                        return $data->price;
                                    },
                                ],
                                [
                                    'label' => 'Action',
                                    // 'attribute' => 'username',
                                        'headerOptions' => ['style' => 'color:#6c746e'],
                                        'format'=>'raw',
                                        'contentOptions'=>[ 'style'=>'width: 35px'],
                                        'value' => function ($data) use ($assign) {
                                            if($data->status==1)
                                            {
                                                if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/view'])->one()!='')
                                                {
                                                    return Html::a('Verified',['view', 'v_no' =>$data->slno],['class' => 'btn btn-success']);
                                                }
                                                else
                                                {

                                                }

                                            }
                                            else if($data->status==2)
                                            {
                                                if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/view'])->one()!='')
                                                {
                                                    return Html::a('Rejected',['view', 'v_no' =>$data->slno],['class' => 'btn btn-danger']);
                                                }
                                                else
                                                {

                                                }
                                            }
                                            else
                                            {
                                                if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/verify'])->one()!='')
                                                {
                                                    return Html::a('Verify',['verify','v_no' =>$data->slno],['class' => 'btn btn-info','style'=>'border-redius:10px']);
                                                }
                                                else
                                                {

                                                }
                                            }
                                        },
                                    
                                    ],
                            ],
                        ]);?>

                    <?php }else if($challan_created==true) {?>
                               <li class="nav-item ss"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index" style='text-decoration: none;'> All</a></li>
                             <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?redlight_violation=true" style='text-decoration: none;'> Red Light </a></li>
                             <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?helmet=true" style='text-decoration: none;'>No Helmet</a></li>
                             <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?triple=true" style='text-decoration: none;'>Triple  </a></li>
                             <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?wrongway=true" style='text-decoration: none;'>Wrong Way</a></li>
                             <li class="nav-item ss"><a class="nav-link active tab-active" href="<?=Url::base();?>/master/challanlist/index?created=true" style='text-decoration: none;'>Challan Verified</a></li>
                             <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?rejected=true" style='text-decoration: none;'>Rejected</a></li>


                             <br><br><br><br>


                          <?=GridView::widget([
                                  'dataProvider' => $dataProvider,
                                  'filterModel' => $searchModel,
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


                                          $violation = explode(',',$data->violation_type);
                                          $v_array = array();
                                          if($violation!=''){ 
                                          foreach($violation as $v)
                                          {
                                              $v_name = ViolationType::find()->where(['offence_id'=>$v])->one(); 
                                              $v_array[] = $v_name->offence;
                                          }
                                          $v_list = implode(',', $v_array);
                                      }
                                          return $v_list;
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
                                  [
                                      'label' => 'Price',
                                      'headerOptions' => ['style' => 'color:#6c746e'],
                                      'attribute' => 'price',
                                      'value' => function ($data) {
                                          return $data->price;
                                      },
                                  ],
                                  [
                                       'label' => 'Action',
                                       // 'attribute' => 'username',
                                          'headerOptions' => ['style' => 'color:#6c746e'],
                                          'format'=>'raw',
                                          'contentOptions'=>[ 'style'=>'width: 35px'],
                                          'value' => function ($data) use ($assign) {
                                               if($data->status==1)
                                               {
                                                  if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/view'])->one()!='')
                                                  {
                                                      return Html::a('Verified',['view', 'v_no' =>$data->slno],['class' => 'btn btn-success']);
                                                  }
                                                  else
                                                  {

                                                  }

                                               }
                                               else if($data->status==2)
                                               {
                                                  if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/view'])->one()!='')
                                                  {
                                                      return Html::a('Rejected',['view', 'v_no' =>$data->slno],['class' => 'btn btn-danger']);
                                                  }
                                                  else
                                                  {

                                                  }
                                               }
                                               else
                                               {
                                                  if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/verify'])->one()!='')
                                                  {
                                                      return Html::a('Verify',['verify','v_no' =>$data->slno],['class' => 'btn btn-info','style'=>'border-redius:10px']);
                                                  }
                                                  else
                                                  {

                                                  }
                                               }
                                          },
                                      
                                      ],
                              ],
                          ]);?>

                             
                    <?php } else if($challan_rejected==true) {?>
                            <li class="nav-item ss"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index" style='text-decoration: none;'> All</a></li>
                            <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?redlight_violation=true" style='text-decoration: none;'> Red Light </a></li>
                            <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?helmet=true" style='text-decoration: none;'>No Helmet</a></li>
                            <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?triple=true" style='text-decoration: none;'>Triple </a></li>
                            <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?wrongway=true" style='text-decoration: none;'>Wrong Way</a></li>
                            <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?created=true" style='text-decoration: none;'>Challan Verified</a></li>
                            <li class="nav-item ss"><a class="nav-link active tab-active" href="<?=Url::base();?>/master/challanlist/index?rejected=true" style='text-decoration: none;'>Rejected</a></li>


                            <br><br><br><br>


                          <?=GridView::widget([
                                  'dataProvider' => $dataProvider,
                                  'filterModel' => $searchModel,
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


                                          $violation = explode(',',$data->violation_type);
                                          $v_array = array();
                                          if($violation!=''){ 
                                          foreach($violation as $v)
                                          {
                                              $v_name = ViolationType::find()->where(['offence_id'=>$v])->one(); 
                                              $v_array[] = $v_name->offence;
                                          }
                                          $v_list = implode(',', $v_array);
                                      }
                                          return $v_list;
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
                                  // [
                                  //     'label' => 'Vehicle No. Image',
                                  //     'headerOptions' => ['style' => 'color:#6c746e'],
                                  //     'format'=>'raw',
                                  //     'value' => function ($data) {
                                  //        $images = $data->vehicle_no_image;
                                  //        return "<a href='#' class='pop'>

                                  //                         ".Html::img(Yii::$app->request->BaseUrl.'/offence-images/'.$images,['width' => '70px','class'=>'captured-image'])."    
                                  //                        </a>";
                                  //     },
                                  // ],
                                  [
                                      'label' => 'Reason Of Rejection',
                                      'headerOptions' => ['style' => 'color:#6c746e'],
                                      'attribute' => 'reason',
                                      'value' => function ($data) {
                                          return $data->reason;
                                      },
                                  ],
                                  [
                                       'label' => 'Action',
                                       // 'attribute' => 'username',
                                          'headerOptions' => ['style' => 'color:#6c746e'],
                                          'format'=>'raw',
                                          'contentOptions'=>[ 'style'=>'width: 35px'],
                                          'value' => function ($data) use ($assign) {
                                               if($data->status==1)
                                               {
                                                  if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/view'])->one()!='')
                                                  {
                                                      return Html::a('Verified',['view', 'v_no' =>$data->slno],['class' => 'btn btn-success']);
                                                  }
                                                  else
                                                  {

                                                  }

                                               }
                                               else if($data->status==2)
                                               {
                                                  if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/view'])->one()!='')
                                                  {
                                                      return Html::a('Rejected',['view', 'v_no' =>$data->slno],['class' => 'btn btn-danger']);
                                                  }
                                                  else
                                                  {

                                                  }
                                               }
                                               else
                                               {
                                                  if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/verify'])->one()!='')
                                                  {
                                                      return Html::a('Verify',['verify','v_no' =>$data->slno],['class' => 'btn btn-info','style'=>'border-redius:10px']);
                                                  }
                                                  else
                                                  {

                                                  }
                                               }
                                          },
                                      
                                      ],
                              ],
                          ]);?>

                    <?php }else if($redlight_violation==true) {?>
                        <li class="nav-item ss"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index" style='text-decoration: none;'> All</a></li>
                            <li class="nav-item ss"><a class="nav-link active tab-active" href="<?=Url::base();?>/master/challanlist/index?redlight_violation=true" style='text-decoration: none;'> Red Light</a></li>
                            <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?helmet=true" style='text-decoration: none;'>No Helmet</a></li>
                            <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?triple=true" style='text-decoration: none;'>Triple </a></li>
                            <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?wrongway=true" style='text-decoration: none;'>Wrong Way</a></li>
                        <!--    <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?elv=true" style='text-decoration: none;'>EV</a></li> -->
                            <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?created=true" style='text-decoration: none;'>Challan Verified</a></li>
                            <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?rejected=true" style='text-decoration: none;'>Rejected</a></li>



                            <br><br><br><br>


                        <?=GridView::widget([
                                'dataProvider' => $dataProvider,
                                'filterModel' => $searchModel,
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


                                        $violation = explode(',',$data->violation_type);
                                        $v_array = array();
                                        if($violation!=''){ 
                                        foreach($violation as $v)
                                        {
                                            $v_name = ViolationType::find()->where(['offence_id'=>$v])->one(); 
                                            $v_array[] = $v_name->offence;
                                        }
                                        $v_list = implode(',', $v_array);
                                    }
                                        return $v_list;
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
                                [
                                    'label' => 'Price',
                                    'headerOptions' => ['style' => 'color:#6c746e'],
                                    'attribute' => 'price',
                                    'value' => function ($data) {
                                        return $data->price;
                                    },
                                ],
                                [
                                    'label' => 'Action',
                                    // 'attribute' => 'username',
                                        'headerOptions' => ['style' => 'color:#6c746e'],
                                        'format'=>'raw',
                                        'contentOptions'=>[ 'style'=>'width: 35px'],
                                        'value' => function ($data) use ($assign) {
                                            if($data->status==1)
                                            {
                                                if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/view'])->one()!='')
                                                {
                                                    return Html::a('Verified',['view', 'v_no' =>$data->slno],['class' => 'btn btn-success']);
                                                }
                                                else
                                                {

                                                }

                                            }
                                            else if($data->status==2)
                                            {
                                                if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/view'])->one()!='')
                                                {
                                                    return Html::a('Rejected',['view', 'v_no' =>$data->slno],['class' => 'btn btn-danger']);
                                                }
                                                else
                                                {

                                                }
                                            }
                                            else
                                            {
                                                if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/verify'])->one()!='')
                                                {
                                                    return Html::a('Verify',['verify','v_no' =>$data->slno],['class' => 'btn btn-info','style'=>'border-redius:10px']);
                                                }
                                                else
                                                {

                                                }
                                            }
                                        },
                                    
                                    ],
                            ],
                        ]);?>
                    <?php }else {?>
                        <li class="nav-item ss"><a class="nav-link active tab-active" href="<?=Url::base();?>/master/challanlist/index" style='text-decoration: none;'> All</a></li>
                        <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?redlight_violation=true" style='text-decoration: none;'> Red Light </a></li>
                        <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?helmet=true" style='text-decoration: none;'>No Helmet</a></li>
                        <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?triple=true" style='text-decoration: none;'>Triple </a></li>
                        <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?wrongway=true" style='text-decoration: none;'>Wrong Way</a></li>
                        <!--    <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?elv=true" style='text-decoration: none;'>EV</a></li> -->
                            <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?created=true" style='text-decoration: none;'>Challan Verified</a></li>
                            <li class="nav-item"><a class="nav-link inactive" href="<?=Url::base();?>/master/challanlist/index?rejected=true" style='text-decoration: none;'>Rejected</a></li>



                            <br><br><br><br>


                        <?=GridView::widget([
                                'dataProvider' => $dataProvider,
                                'filterModel' => $searchModel,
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


                                        $violation = explode(',',$data->violation_type);
                                        $v_array = array();
                                        if($violation!=''){ 
                                        foreach($violation as $v)
                                        {
                                            $v_name = ViolationType::find()->where(['offence_id'=>$v])->one(); 
                                            $v_array[] = $v_name->offence;
                                        }
                                        $v_list = implode(',', $v_array);
                                    }
                                        return $v_list;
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
                                [
                                    'label' => 'Price',
                                    'headerOptions' => ['style' => 'color:#6c746e'],
                                    'attribute' => 'price',
                                    'value' => function ($data) {
                                        return $data->price;
                                    },
                                ],
                                [
                                    'label' => 'Action',
                                    // 'attribute' => 'username',
                                        'headerOptions' => ['style' => 'color:#6c746e'],
                                        'format'=>'raw',
                                        'contentOptions'=>[ 'style'=>'width: 35px'],
                                        'value' => function ($data) use ($assign) {
                                            if($data->status==1)
                                            {
                                                if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/view'])->one()!='')
                                                {
                                                    return Html::a('Verified',['view', 'v_no' =>$data->slno],['class' => 'btn btn-success']);
                                                }
                                                else
                                                {

                                                }

                                            }
                                            else if($data->status==2)
                                            {
                                                if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/view'])->one()!='')
                                                {
                                                    return Html::a('Rejected',['view', 'v_no' =>$data->slno],['class' => 'btn btn-danger']);
                                                }
                                                else
                                                {

                                                }
                                            }
                                            else
                                            {
                                                if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/challanlist/verify'])->one()!='')
                                                {
                                                    return Html::a('Verify',['verify','v_no' =>$data->slno],['class' => 'btn btn-info','style'=>'border-redius:10px']);
                                                }
                                                else
                                                {

                                                }
                                            }
                                        },
                                    
                                    ],
                            ],
                        ]);?>

                        <?php } ?>    
                        
                     </ul>
                     <br>


       
                  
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