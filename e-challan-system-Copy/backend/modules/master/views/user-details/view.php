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
?><style>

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
</style>

<!-- <div class="card"> -->
<div class="card items">

                                <div class="no-gutters row">
                                    <div class=" col-lg-12">
                                        <ul class="list-group list-group-flush">
                                            <li class="bg-transparent list-group-item">
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-outer">
                                                        <div class="widget-content-wrapper row">
                                                            <div class="col-lg-6">
                                                                    <div><font size="5px">View User</font></div>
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
                            <!-- </div>  -->
                            <!-- <div class="card"> -->
 <div class="card item" >




    <div class="rowview ">
                      <div class="col-md-12">
                         <div class="card-box">
                       
                        
                         <div class="rowview">
                        <div class="col-md-6" style="margin-top: 20px;">
                        <h4 class="card-title">Basic Details</h4>
                                            <ul class="personal-info">
                                                 <li>
                                                    <span class="title">First Name:</span>
                                                    <span class="text"><?=$model->first_name?> </span>
                                                </li>
                                                <li>
                                                    <span class="title">Middle Name:</span>
                                                    <span class="text"><?=$model->middle_name?> </span>
                                                </li>
                                                <li>
                                                    <span class="title">Last Name:</span>
                                                    <span class="text"><?=$model->last_name?> </span>
                                                </li>
                                           
                                                
                                                <li>
                                                    <span class="title">Email:</span>
                                                    <span class="text"><?=$model->email?></span>
                                                </li>
                                                <li>
                                                    <span class="title">Contact No:</span>
                                                    <span class="text"><?= $model->contact_no ?></span>
                                                </li>
                                                 <li>
                                                    <span class="title">Designation:</span>
                                                    <span class="text"><?= $model->designation ?></span>
                                                </li>
                                                
                                               
                                            </ul>
                                        </div>
                                        <div class="col-md-6" style="margin-top: 20px;">
                                        <h4 class="card-title" style="visibility: hidden;">Basic Details</h4>
                                 
                                            <ul class="personal-info">
                                                <li>
                                                    <span class="title">Photo:</span>
                                                    <span class="text"><?php if($model->photo!=''){ ?>
                                                            <a href="<?=Url::base().'/user-uploads/'.$model->photo."" ?>" target="_blank"><?= $model->first_name.' '.$model->middle_name.' '.$model->last_name ?></a> 
                                                        <?php } else { ?>
                                                            
                                                        <?php } ?>
                                                    </span>
                                                </li>
                                                <li>
                                                    <span class="title">DOB:</span>
                                                    <span class="text"><?= date('F j Y', strtotime($model->dob)) ?></span>
                                                </li>
                                                <li>
                                                    <span class="title">Head Office:</span>
                                                    <span class="text"> <?=$model->head_office?></span>
                                                </li>
                                                 <li>
                                                    <span class="title">Unique ID:</span>
                                                    <span class="text"> <?=$model->unique_id?></span>
                                                </li>
                                                <li>
                                                    <span class="title">Status:</span>
                                                    <span class="text"> <?php if($model->status=='1'){?>
                                                                            <?= "Active" ?>
                                                                        <?php } else { ?>
                                                                            <?= "InActive" ?>
                                                                        <?php }?>    
                                                    </span>
                                                </li>
                                            </ul>
                                       
                                        </div>
                      </div>
                        

</div>
</div>
</div>
