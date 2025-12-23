<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model backend\modules\master\models\ViolationType */

$this->title = $model->vid;
$this->params['breadcrumbs'][] = ['label' => 'Violation Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="violation-type-view">

            <style type="text/css">
            .header {
           height: 50px;
           font-weight: bold;
           text-align: left;
           background-color: #cccccc;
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
                                                                             <div><font size="5px">View Violation</font></div>
                                                                     </div>
                                                                     <div class="col-lg-6 text-right" >
                                                                             <a href="<?=Url::base()?>/master/violation-type/index" class="btn btn-oval btn-success" style='color: white;'><i class="fa fa-chevron-circle-left"></i> Back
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
                                                             <span class="title"> Offence Name:</span>
                                                             <span class="text"><?=$model->offence?> </span>
                                                         </li>
                                                         <li>
                                                             <span class="title">Offence Id:</span>
                                                             <span class="text"><?=$model->offence_id?></span>
                                                         </li>
                                                         <li>
                                                             <span class="title">Offence price:</span>
                                                             <span class="text"><?=$model->offence_price?></span>
                                                         </li>
                                                        
                                                     </ul>
                                                     </div>
                                                 </div>
         </div>
         </div>
         </div>
         </div>

</div>
