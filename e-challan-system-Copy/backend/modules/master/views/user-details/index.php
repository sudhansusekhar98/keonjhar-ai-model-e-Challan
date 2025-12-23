<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use backend\models\AuthAssignment;
use backend\models\AuthItemChild;

$id = Yii::$app->user->identity->id;
$assign = AuthAssignment::find()->where(['user_id'=>$id])->one();

/* @var $this yii\web\View */
/* @var $searchModel backend\modules\master\models\UserDetailsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'User Details';
$this->params['breadcrumbs'][] = $this->title;
$count = 1;
?>
<style type="text/css">
        
   /* .zero_config_previous
    {
        background-color: red !important;
    }*/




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
            <div class="card" style="width: 100%">
                <div class="card items">
                                <div class="no-gutters row">
                                    <div class="col-md-12">
                                        <ul class="list-group list-group-flush">
                                            <li class="bg-transparent list-group-item">
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-outer">
                                                        <div class="widget-content-wrapper row">
                                                            <div class="col-md-6">
                                                                <div><font size="5px" style="margin-left: -1px;"><strong>User Details</strong></font></div>
                                                            </div>
                                                            <div class="col-md-6 text-right" >
                                                              
                                                                <?php if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/user-details/create'])->one()!='')
                                                                { ?>
                                                                      <a href="<?=Url::base()?>/master/user-details/create" class="btn btn-warning btn-rounded"> <i class="fa fa-plus-circle" ></i> Create User
                                                                    </a>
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

        <div class="card items">

                <div class="card-body">
                  
                    <table
                      id="zero_config"
                      class="table table-striped table-bordered"
                    >
                      <thead>
                        <tr>
                          <th><strong style="white-space: nowrap;">Sl No.</strong></th>
                          <th><strong style=" white-space: nowrap;">Name</strong></th>
                          <th><strong style="white-space: nowrap;">Email</strong></th>
                          <!-- <th><strong>Contact</strong></th> -->
                          <th><strong style="white-space: nowrap;">Designation</strong></th>
                          <th><strong style="white-space: nowrap;">Head Office</strong></th>
                          <th><strong style="white-space: nowrap;">Status</strong></th>
                          <th><strong style="white-space: nowrap;">Assigned Role</strong></th>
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
                              </td >  
                              <td style="white-space: nowrap;">
                                <div class="item-list striped">
                                    <?= $data['first_name'].' '.$data['middle_name'].' '.$data['last_name'] ?></div>
                                               
                              </td>
                              <td style="white-space: nowrap;">
                                <div class="item-list striped">
                                    <?= $data['email'] ?>
                                </div>
                              </td>
                              <td style="white-space: nowrap;"> 
                                <div class="item-list striped">
                                    <?= $data['designation'] ?>
                                </div> 
                              </td>
                              <td style="white-space: nowrap;">
                                <div class="item-list striped">
                                   <?= $data['head_office'] ?>
                                </div>     
                              </td>
                              <td style="white-space: nowrap;">
                                <div class="item-list striped">
                                    <?php if ($data['status']=='1') {?>
                                            <?= 'Active' ?>
                                         <?php } else {?>
                                            <?= 'InActive' ?>
                                         <?php } ?>
                                </div> 
                              </td>
                              <td style="white-space: nowrap;">
                                <div class="item-list striped">
                                    <?= $data['assigned_role'] ?>  
                                </div>
                              </td>           
                              <td style="white-space: nowrap;">
                                                    <?php if ($data['assigned_role']=='Admin') {?> 

                                                       

                                                            <?php if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/user-details/view'])->one()!='')
                                                            { ?>
                                                                   <a href="<?=Url::base().'/master/user-details/view?id='.$data['id']?>" class="edit" data-method="post"><button class="btn btn-success btn-sm rounded-0" type="button" data-toggle="tooltip" data-placement="top" title="View" data-original-title="Send Mail"><i class="fa fa-eye"></i></button></a>
                                                            <?php } else { ?>
                                                            
                                                            <?php } ?>
                                                            
                                                            <?php if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/user-details/update'])->one()!='')
                                                            { ?>
                                                                    <a href="<?=Url::base().'/master/user-details/update?id='.$data['id']?>" style="text-decoration: none;"><button class="btn btn-info btn-sm rounded-0" type="button" data-toggle="tooltip" data-placement="top" title="Edit" data-original-title="Edit" ><i class="fa fa-pencil-square-o"></i></button></a>
                                                            <?php } else { ?>
                                                            
                                                            <?php } ?> 
                                                       

                                                    <?php } else {?>


                                                        

                                                        <?php if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/user-details/view'])->one()!='')
                                                        { ?>
                                                                <a href="<?=Url::base().'/master/user-details/view?id='.$data['id']?>" class="edit" data-method="post"><button class="btn btn-success btn-sm rounded-0" type="button" data-toggle="tooltip" data-placement="top" title="View" data-original-title="View" ><i class="fa fa-eye"></i></button></a>
                                                        <?php } else { ?>
                                                        
                                                        <?php } ?>
                                                        
                                                        
                                                        <?php if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/user-details/update'])->one()!='')
                                                        { ?>
                                                              <a href="<?=Url::base().'/master/user-details/update?id='.$data['id']?>" style="text-decoration: none;"><button class="btn btn-info btn-sm rounded-0" type="button" data-toggle="tooltip" data-placement="top" title="Edit" data-original-title="Edit" ><i class="fa fa-pencil-square-o"></i></button></a>
                                                        <?php } else { ?>
                                                        <?php } ?> 
                                                        
                                                        
                                                            <?php if(AuthItemChild::find()->where(['parent'=>$assign->item_name,'child'=>'/master/user-details/delete'])->one()!='')
                                                            { ?>
                                                                  
                                                              <a  class="remove deleteind" id='delete'  href="<?=Url::base().'/master/user-details/delete?id='.$data['id']?> " style="text-decoration: none;" data-method=post at="<?= $data['first_name'].' '.$data['middle_name'].' '.$data['last_name'] ?>"><button class="btn btn-danger btn-sm rounded-0" type="button" data-toggle="tooltip" data-placement="top" title="Delete" title="" data-original-title="Deactivate"><i class="fa fa-trash"></i></button></a>
                            
                                                            <?php } else { ?>
                                                            <?php } ?>  
                                                        
                                                    
                                                    <?php } ?>   
                                                    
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
<!-- 
                    <nav class="text-right">
                        <ul class="pagination">
                            <li class="page-item">
                                <a class="page-link" href=""> Prev </a>
                            </li>
                            <li class="page-item active">
                                <a class="page-link" href=""> 1 </a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href=""> 2 </a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href=""> 3 </a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href=""> 4 </a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href=""> 5 </a>
                            </li>
                            <li class="page-item">
                                <a class="page-link" href=""> Next </a>
                            </li>
                        </ul>
                    </nav>              
              
               -->

<?php ob_start();?>
<script type="text/javascript">
$(function() {
     $('#zero_config').DataTable( {
        "scrollX": true
    } );



$('.deleteind').click(function(){
var value = $(this).attr("at");    
var confirm = window.confirm("Are you sure want to delete "+value+"?");
if (confirm == true)
return true;
else
return false;
})

});
</script>
<?php $this->registerJs(preg_replace('~^\s*<script.*>|</script>\s*$~ U', '', ob_get_clean()))?>                       