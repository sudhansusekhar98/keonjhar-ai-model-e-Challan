<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use backend\modules\master\models\TblStates;
use backend\modules\master\models\TblCities;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model backend\modules\masters\models\HeadOffices */

//$this->title = $model->id;
$this->params['breadcrumbs'][] = ['label' => 'Head Offices', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<style>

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

<div class="card items">

                                <div class="no-gutters row">
                                    <div class=" col-lg-12">
                                        <ul class="list-group list-group-flush">
                                            <li class="bg-transparent list-group-item">
                                                <div class="widget-content p-0">
                                                    <div class="widget-content-outer">
                                                        <div class="widget-content-wrapper row">
                                                            <div class="col-lg-6">
                                                                    <div><font size="5px">View Head Office</font></div>
                                                            </div>
                                                            <div class="col-lg-6 text-right" >
                                                                    <a href="<?=Url::base()?>/master/head-offices/index" class="btn btn-warning btn-rounded" style='color: white;'><i class="fa fa-chevron-circle-left"></i> Back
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

    <div class="rowview ">
                      <div class="col-md-12">
                         <div class="card-box">
                       
                        
                         <div class="rowview">
                        <div class="col-md-6" style="margin-top: 20px;">
                        <h4 class="card-title">Basic Details</h4>
                                            <ul class="personal-info">
                                                 <li>
                                                    <span class="title">Office Name:</span>
                                                    <span class="text"><?=$model->office_name?> </span>
                                                </li>
                                                
                                                <li>
                                                    <span class="title">Contact No:</span>
                                                    <span class="text"><?=$model->contact_no?></span>
                                                </li>
                                                <li>
                                                    <span class="title">Office Email:</span>
                                                    <span class="text"><?= $model->office_email ?></span>
                                                </li>
                                                 <li>
                                                    <span class="title">Office Fax:</span>
                                                    <span class="text"><?= $model->office_fax ?></span>
                                                </li>
                                                <li>
                                                    <span class="title">OChallan Abbreviation:</span>
                                                    <span class="text"><?= $model->office_abbreviation ?></span>
                                                </li>
                                               
                                            </ul>
                                        </div>
                                        <div class="col-md-6" style="margin-top: 20px;">
                                        <h4 class="card-title" style="visibility: hidden;">Basic Details</h4>
                                 
                                            <ul class="personal-info">
                                                <li>
                                                    <span class="title">Office Logo:</span>
                                                    <span class="text"><?php if($model->office_logo!=''){ ?>
                                                            <a href="<?=Url::base().'/uploads/'.$model->office_logo."" ?>" target="_blank"><?= $model->office_name?></a> 
                                                        <?php } else { ?>
                                                            
                                                        <?php } ?>
                                                    </span>
                                                </li>
                                                <li>
                                                    <span class="title">Challan Due Days:</span>
                                                    <span class="text"><?= $model->due_days ?></span>
                                                </li>
                                                <li>
                                                    <span class="title">Office Address:</span>
                                                    <span class="text"> <?=$model->office_address?></span>
                                                </li>
                                                 <li>
                                                    <span class="title">Office City:</span>
                                                    <span class="text"> <?=$model->office_city ?></span>
                                                </li>
                                                <li>
                                                    <span class="title">Office State:</span>
                                                    <span class="text"> <?= $state->name ?>   
                                                    </span>
                                                </li>
                                            </ul>
                                       
                                        </div>
                      </div>
                        

</div>
</div>
</div>
</div>























