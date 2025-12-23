


<?php

use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use mdm\admin\components\RouteRule;
use mdm\admin\components\Configs;
use backend\modules\master\models\UserDetails;

/* @var $this yii\web\View */
/* @var $searchModel backend\modules\master\models\UserDetailsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Roles';
$this->params['breadcrumbs'][] = $this->title;
$count = 1;


$rules = array_keys(Configs::authManager()->getRules());
// print_r(Configs::authManager()->getRules());
// die();
$rules = array_combine($rules, $rules);
unset($rules[RouteRule::RULE_NAME]);
?>
<style type="text/css">
    .table-bordered
    {
        margin-left: 0px; 
        width: 980px;
        padding-right: 0px;
    }
</style>

<!-- <div class="user-details-index">
</div> -->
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
    // alert();
    // $('.alert').fadeOut('slow');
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
            <div class="card" style="width: 100%;">
               <div class="card items">
             <!-- <div class=" no-shadow bg-transparent no-border rm-borders mb-3 col-md-12"> -->
                            <!-- <div class="card"> -->
                                <div class="no-gutters row">
                                    <div class="col-md-12">
                                        <ul class="list-group list-group-flush">
                                            <li class="bg-transparent list-group-item">
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-outer">
                                                        <div class="widget-content-wrapper row">
                                                            <div class="col-md-6">
                                                                <div><font size="5px"><strong>Roles</strong></font></div>
                                                            </div>
                                                            <div class="col-md-6 text-right" >
                                                              

                                                                    <a href="<?=Url::base()?>/admin/role/create" class="btn btn-warning btn-rounded"> <i class="fa fa-plus-circle" ></i> Create Role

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
                  <!-- <h5 class="card-title">Basic Datatable</h5> -->
                  <!-- <div class="table-responsive"> -->
                    <table
                      id="zero_config"
                      class="table table-striped table-bordered"
                    >
                      <thead>
                        <tr>
                          <th><strong style="">Sl No.</strong></th>
                          <th><strong style="">Name</strong></th>
                          <th><strong style="">Description</strong></th>
                          <th><strong style="">Action</strong></th>
                          <!--  -->
                        </tr>
                      </thead>
                      <tbody>
                        <?php if (!empty($dataProvider->getModels())) {?>   
                           <?php foreach ($dataProvider->getModels() as $key => $data): ?>
                            <tr>
                              <td width='5%'><?= $count ?></td>  
                              <td><?= Yii::t('rbac-admin', $data->name) ?></td>
                              <td><?= Yii::t('rbac-admin', $data->description) ?></td>
                             
                              <td>          
                                     <a href="<?=Url::base().'/admin/role/view?id='.urlencode($data->name)?>" class="edit" data-method="post"><button class="btn btn-success btn-sm rounded-0" type="button" data-toggle="tooltip" data-placement="top" title=""><i class="fa fa-eye"></i></button></a>
                                     <a href="<?=Url::base().'/admin/role/update?id='.urlencode($data->name)?>" style="text-decoration: none;"><button class="btn btn-info btn-sm rounded-0" type="button" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit" ><i class="fa fa-pencil-square-o"></i></button></a>


                                     <?php if(UserDetails::find()->where(['assigned_role'=>$data->name])->all()) { ?>

                                    <?php } else { ?>

                                        <a  class="remove deleteind" id='delete'  href="<?=Url::base().'/admin/role/delete?id='.urlencode($data->name) ?>" style="text-decoration: none;" data-method=post at="<?= $data->name?>"><button class="btn btn-danger btn-sm rounded-0" type="button" data-toggle="tooltip" data-placement="top" title="" data-original-title="Deactivate"><i class="fa fa-trash"></i></button></a>

                                    <?php } ?>   


                                    
                          </td>
                            </tr>
                            <?php $count++; ?>
                           <?php endforeach; ?>
                        <?php }?> 
                     
                      </tbody>
                    <!--   <tfoot>
                        <tr>
                          <th>Name</th>
                          <th>Position</th>
                          <th>Office</th>
                          <th>Age</th>
                          <th>Start date</th>
                          <th>Salary</th>
                        </tr>
                      </tfoot> -->
                    </table>
                  </div>
                </div>
              </div>
              
              

<?php ob_start();?>
<script type="text/javascript">
$(function() {
    $('#zero_config').DataTable( {
        "scrollX": true
    });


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
