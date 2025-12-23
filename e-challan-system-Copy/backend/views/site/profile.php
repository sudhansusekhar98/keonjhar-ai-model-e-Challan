<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model backend\modules\master\models\UserDetails */

$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'User Details', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>

<div class="card">
<div class="card items">

                                <div class="no-gutters row">
                                    <div class=" col-lg-12">
                                        <ul class="list-group list-group-flush">
                                            <li class="bg-transparent list-group-item">
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-outer">
                                                        <div class="widget-content-wrapper row">
                                                            <div class="col-lg-6">
                                                                    <div><font size="5px">User Profile</font></div>
                                                            </div>
                                                            <div class="col-lg-6 text-right" >
                                                                    <a href="<?=Url::base();?>/site/index" class="btn btn-warning btn-rounded" style='color: white;'><i class="fa fa-chevron-circle-left"></i> Back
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

            <div class="tab-pane tabs-animation fade show active" id="tab-content-0" role="tabpanel">
                <div class="form-row">
    <table id="w0" class="table table-striped table-bordered detail-view"><tbody><tr><th><div style="font-weight: bold;">First Name</div></th><td><?= $model->first_name ?></td></tr>
<tr><th><div style="font-weight: bold;">Middle Name</div></th><td><?= $model->middle_name ?></td></tr>
<tr><th><div style="font-weight: bold;">Last Name</div></th><td><?= $model->last_name ?></td></tr>
<tr><th><div style="font-weight: bold;">Email</div></th><td><?= $model->email ?></td></tr>
<tr><th><div style="font-weight: bold;">Contact No</div></th><td><?= $model->contact_no ?></td></tr>
<tr><th><div style="font-weight: bold;">Designation</div></th><td><?= $model->designation ?></td></tr>
<tr><th><div style="font-weight: bold;">Photo</div></th><td>

    <?php if($model->photo!=''){ ?>
        <a href="<?=Url::base().'/user-uploads/'.$model->photo."" ?>" target="_blank"><?= $model->first_name.' '.$model->middle_name.' '.$model->last_name ?></a> 
    <?php } else { ?>
        
    <?php } ?>

      
</td></tr>
<tr><th><div style="font-weight: bold;">DOB</div></th><td><?= date('F j Y', strtotime($model->dob)) ?></td></tr>
<tr><th><div style="font-weight: bold;">Head Office</div></th><td><?= $model->head_office ?></td></tr>
<tr><th><div style="font-weight: bold;">Unique ID</div></th><td><?= $model->unique_id ?></td></tr>
<tr><th><div style="font-weight: bold;">Status</div></th><td>    
   <?php if($model->status=='1'){ ?>
        <?= 'Active' ?>
    <?php } else { ?>
        <?= 'InActive' ?>
    <?php } ?>    
</td></tr></tbody></table>
</div>
</div>
</div>



    

</div>
</div>
