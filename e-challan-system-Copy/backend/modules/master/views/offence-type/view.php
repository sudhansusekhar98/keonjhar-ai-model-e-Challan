<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use yii\helpers\Url;

/* @var $this yii\web\View */
/* @var $model backend\modules\masters\models\OffenceType */

//$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => 'Offence Types', 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="offence-type-view">

    <!-- <h1><?= Html::encode($this->title) ?></h1>

    <p>
        <?= Html::a('Update', ['update', 'id' => $model->id], ['class' => 'btn btn-primary']) ?>
        <?= Html::a('Delete', ['delete', 'id' => $model->id], [
            'class' => 'btn btn-danger',
            'data' => [
                'confirm' => 'Are you sure you want to delete this item?',
                'method' => 'post',
            ],
        ]) ?>
    </p> -->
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
                                                                    <div><font size="5px">View User</font></div>
                                                            </div>
                                                            <div class="col-lg-6 text-right" >
                                                                    <a href="<?=Url::base()?>/master/offence-type/index" class="btn btn-oval btn-success" style='color: white;'><i class="fa fa-chevron-circle-left"></i> Back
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
                                                    <span class="text"><?=$model->name?> </span>
                                                </li>
                                                <li>
                                                    <span class="title">Application Section:</span>
                                                    <span class="text"><?=$model->application_section?></span>
                                                </li>
                                                <li>
                                                    <span class="title">Offence Type:</span>
                                                    <span class="text"><?=$model->offence_type?></span>
                                                </li>
                                                <li>
                                                    <span class="title">First Offence Fine:</span>
                                                    <span class="text"><?= $model->offence_price ?></span>
                                                </li>
                                               
                                            </ul>
                                            </div>
                                        </div>
</div>
</div>
</div>
</div>                                  