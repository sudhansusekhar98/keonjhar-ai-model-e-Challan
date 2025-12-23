<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use backend\models\AuthAssignment;
use backend\models\AuthItemChild;

$id = Yii::$app->user->identity->id;
$assign = AuthAssignment::find()->where(['user_id'=>$id])->one();

/* @var $this yii\web\View */
/* @var $searchModel backend\modules\masters\models\HeadOfficesSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */
?>
<head>
<link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" integrity="sha384-AYmEC3Yw5cVb3ZcuHtOA93w35dYTsvhLPVnYs9eStHfGJvOvKxVfELGroGkvsg+p" crossorigin="anonymous"/>
</head>
<?php
$this->title = 'Violation Types ';
$this->params['breadcrumbs'][] = $this->title;
$count = 1;
?>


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
<?php ob_start();?>
<script type="text/javascript">
 $(function()
 { 
  setTimeout(function() {
    $(".alert").animate({opacity: 1.0}, 3000).slideUp().fadeOut("slow");
}, 2000);
})
</script>
<?php $this->registerJs(preg_replace('~^\s*<script.*>|</script>\s*$~ U', '', ob_get_clean()))?>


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
                                                                <div><font size="5px" style="margin-left: -1px;"><strong>Violation Types</strong></font></div>
                                                            </div>
                                                            <div class="col-md-6 text-right" >


                                                                <?php if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/violation-type/create'])->one()!='')
                                                                { ?>
                                                                      <a href="<?=Url::base()?>/master/violation-type/create" class="btn btn-warning btn-rounded"> <i class="fa fa-plus-circle" ></i> Create
                                                                        </a>
                                                                <?php } else { ?>
                                                                
                                                                <?php } ?>

                                                                    
                                                                          
                                                                   
                                                                     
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

        <div class="card items">

                <div class="card-body">
                  
                    <table
                      id="zero_config"
                      class="table table-striped table-bordered"
                    >
                      <thead> 
                        <tr>
                          <th><strong style="white-space: nowrap;">Sl No.</strong></th>
                          <th><strong style="white-space: nowrap;">Offence Name</strong></th>
                          <th><strong style="white-space: nowrap;">Offence Id</strong></th>
                          <th><strong style="white-space: nowrap;">Offence Price</strong></th>
                          <th><strong style="white-space: nowrap;">Actions </strong></th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php if (!empty($dataProvider->getModels())) {?>   
                           <?php foreach ($dataProvider->getModels() as $key => $data): ?>
                            <tr>
                              <td style="white-space: nowrap;"> 
                                <div class="item-list striped">
                                    <?= $count ?>
                                </div>
                              </td>  
                              <td style="white-space: nowrap;">
                                <div class="item-list striped">
                                    <?= $data['offence'] ?></div>
                                               
                              </td>
                              <td style="white-space: nowrap;">
                                <div class="item-list striped">
                                    <?= $data['offence_id'] ?>
                                </div>
                              </td>
                              <td style="white-space: nowrap;"> 
                                <div class="item-list striped">
                                    <?= $data['offence_price'] ?>
                                </div> 
                              </td>
                             
                              <td style="white-space: nowrap;">



                                    <?php if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/violation-type/update'])->one()!='')
                                    { ?>
                                            <a href="<?=Url::base().'/master/violation-type/update?id='.$data['vid']?>" class="edit" data-method="post"><button class="btn btn-info btn-sm rounded-0" type="button" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit" ><i class="fa fa-pencil-square-o"></i></button></a>
                                    <?php } else { ?>
                                    
                                    <?php } ?>

                                    <?php if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/violation-type/view'])->one()!='')
                                    { ?>
                                            <a href="<?=Url::base().'/master/violation-type/view?id='.$data['vid']?>" class="edit" data-method="post"><button class="btn btn-success btn-sm rounded-0" type="button" data-toggle="tooltip" data-placement="top" title="View" data-original-title="Send Mail"><i class="fa fa-eye"></i></button></a>
                                    <?php } else { ?>
                                    
                                    <?php } ?>

                                       

                                       
                   
                                      <!--  <a style="display: none;" href="<?=Url::base().'/master/violation-type/delete?id='.$data['vid']?> " class="remove deleteind" data-method="post" at="<?= $data['offence'] ?>"><button class="btn btn-danger btn-sm rounded-0" type="button" data-toggle="tooltip" data-placement="top" title="" data-original-title="Deactivate"><i class="fa fa-trash"></i></button></a> -->
                                                          
                             </td>
                            </tr>
                           <?php $count++; ?>
                           <?php endforeach; ?>
                        <?php }?> 
                     
                      </tbody>
                   
                    </table>
                  </div>
                </div>
              </div>

<?php ob_start();?>
<script type="text/javascript">
$(function() {
    $('#zero_config').DataTable( {
        "scrollX": true
    } );

$('.deleteind').click(function(){
var value = $(this).attr("at");    
var confirm = window.confirm("Are you sure want to delete this office  "+value+"?");
if (confirm == true)
return true;
else
return false;
})
} );


</script>
<?php $this->registerJs(preg_replace('~^\s*<script.*>|</script>\s*$~ U', '', ob_get_clean()))?>                       






