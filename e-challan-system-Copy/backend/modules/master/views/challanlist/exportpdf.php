<?php
use yii\helpers\Html;
use yii\grid\GridView;
use yii\helpers\Url;
use common\models\User;
use backend\modules\master\models\ViolationType;
/* @var $this yii\web\View */
/* @var $searchModel backend\models\TicketsSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = 'Purchase Report By product Details';
$this->params['breadcrumbs'][] = $this->title;
?>
<style>
     body
  {
    font-size: 15px;
    /*font-family: arial,Liberation Serif;*/
  }
table, th, td {
  border: 1px solid #CDCBCB;
  border-collapse: collapse !important;

}
th, td {
  padding: 5px !important;
  text-align: left !important; 

}
th
{
  text-decoration-color: black;  
  background-color: #CDCBCB;
  border: none;
}
td
{
  border: 1px solid #CDCBCB;
}
</style>

    <p style="text-align:center"><strong>Vehicle List</strong><br><br>
   
   
    </p>
    <?= GridView::widget([
          'dataProvider' => $dataProvider,
          // 'filterModel' => $searchModel,
          'showFooter' => true,
          'footerRowOptions'=>['style'=>'font-weight:bold;'],
          "id" => "grid",
          'columns' => [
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
                                  
              ],
      ]); ?>


</div>
</div>
</div>
