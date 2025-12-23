<?php

namespace backend\modules\master\controllers;


use backend\modules\master\models\Challanlist;
use backend\modules\master\models\ChallanVerification;
use backend\modules\master\models\ChallanlistSearch;
use backend\modules\master\models\ViolationType;
use DateTime;
use Mpdf\Mpdf;
use yii\data\ActiveDataProvider;
use backend\modules\master\models\Challanlistdummy;
use backend\modules\master\models\Challanlistdummycheck;
use backend\modules\master\models\VehicleAssignedtype;
use FilesystemIterator;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;
use Yii;
use yii\helpers\Json;
use yii\helpers\ArrayHelper;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Pool;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils as Psr7Utils;
use DOMDocument;
use DirectoryIterator;
use yii\helpers\Url;
use yii\db\Expression;
use yii\imagine\image;
use yii\imagine\Image\ImageInterface;
use Imagine\Image\Point;
use Imagine\Gd\Font;



/**
 * ChallanlistController implements the CRUD actions for Challanlist model.
 */
class ChallanlistController extends Controller
{
    /**
     * @inheritDoc
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

    /**
     * Lists all Challanlist models.
     * @return mixed
     */
    public function actionIndex($id = null, $redlight = null, $helmet = null, $wrongway = null, $created = null, $rejected = null,$print=null,$excel=null,$redlight_violation=null)
    {

        Yii::$app->view->params['active'] = 5;
        $model = new Challanlist();
        $searchModel = new ChallanlistSearch();
        // $dataProvider = $searchModel->search(Yii::$app->request->queryParams,$deactive,$client=true);
       // $s = Challanlist::find()->where(['violation_ty' => '6443'])->andWhere(['status' => '0']);
        $dataProvider = $searchModel->search($this->request->queryParams, $redlight, $helmet, $wrongway, $created, $rejected,$redlight_violation);
        $dataProvider->sort->defaultOrder = ['slno' => SORT_DESC];
        // print_r($dataProvider);
        // die();
        if ($helmet == true) {
            $all = false;
            $redlight_violation = false;
            $helmet_violation = true;
            $wrongway_violation = false;
            $challan_created = false;
            $challan_rejected = false;
        } else if ($wrongway == true) {
            $all = false;
            // print_r('ddd');
            // die();
            $redlight_violation = false;
            $helmet_violation = false;
            $wrongway_violation = true;
            $challan_created = false;
            $challan_rejected = false;
        } else if ($created == true) {
            $all = false;
            $redlight_violation = false;
            $helmet_violation = false;
            $wrongway_violation = false;
            $challan_created = true;
            $challan_rejected = false;
        } else if ($rejected == true) {
            $all = false;
            $redlight_violation = false;
            $helmet_violation = false;
            $wrongway_violation = false;
            $challan_created = false;
            $challan_rejected = true;
        } else if ($redlight_violation == true) {
            $all = false;
            $redlight_violation = true;
            $helmet_violation = false;
            $wrongway_violation = false;
            $challan_created = false;
            $challan_rejected = false;
        }else{
            $all = true;
            $redlight_violation = false;
            $helmet_violation = false;
            $wrongway_violation = false;
            $challan_created = false;
            $challan_rejected = false;

        }
if($model->load(Yii::$app->request->get())){
    $data=Yii::$app->request->get();
    //print_r($data);die();
    //print_r($data['ChallanList']['date']);die(); 
    $fromdate = $travelDates = date('Y-m-d H:i:s',strtotime($data['ChallanList']['date']));
    $todate = date('Y-m-d H:i:s', strtotime($data['ChallanList']['to_date'] . ' +1 day'));

    if (isset($data['helmet'])) {
            $query = Challanlist::find()->where(['violation_type' => $data['ChallanList']['violation_type']])->andWhere(['status' => '0'])->andWhere(['between', 'Date',$fromdate,$todate]);
        } else if (isset($data['wrongway'])) {
            $query = Challanlist::find()->where(['violation_type' => $data['ChallanList']['violation_type']])->andWhere(['between', 'Date',$fromdate,$todate])->andWhere(['status' => '0']);
        } 
        else if (isset($data['created'])) {
            $query = Challanlist::find()->where(['status' => '1'])->andWhere(['between', 'Date',$fromdate,$todate])->andWhere(['violation_type' => $data['ChallanList']['violation_type']]);
        } else if (isset($data['rejected'])) {
            $query = Challanlist::find()->Where(['status' => '2'])->andWhere(['between', 'Date',$fromdate,$todate])->andWhere(['violation_type' => $data['ChallanList']['violation_type']]);
        } else if( isset($data['redlight_violation'])){
            $query = Challanlist::find()->where(['violation_type' => $data['ChallanList']['violation_type']])->andWhere(['status' => '0'])->andWhere(['between', 'Date',$fromdate,$todate]);
        }else{
            $query = Challanlist::find()->where(['status' => '0'])->andWhere(['between', 'Date', $fromdate,$todate])->andWhere(['=','violation_type',$data['ChallanList']['violation_type']]);
        }



        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

}

        // $red?$active=false:$active=true;

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {

                $challan = Challanlist::find()->where(['vehicle_no' => $model->current_id])->one();
                if ($model->verify_id == 1) {
                    $challan->status = 1;
                    $challan->save(false);
                } else if ($model->verify_id == 2) {
                    $challan->status = 2;
                    $challan->save(false);
                }
            }
        }
        if($print!=null)
              {
              
                $this->actionExportpdf($dataProvider,$model);
              }
              if($excel!=null)
              {
                  $dataProvider->pagination = false;
                  $this->actionExcelreport($dataProvider,$model);
              }

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            'model' => $model,
            'redlight_violation' => $redlight_violation,
            'helmet_violation' => $helmet_violation,
            'wrongway_violation' => $wrongway_violation,
            'challan_created' => $challan_created,
            'challan_rejected' => $challan_rejected,
        ]);
    }

    public function actionExportpdf($data=null,$model=null)
    {
       
            $data->pagination = false;
              $mpdf = new mPDF;
              $mpdf->showImageErrors = true;
              $mpdf->WriteHTML($this->renderPartial('/challanlist/exportpdf', [
                  'dataProvider' => $data,
                  'model'=>$model,

                ]));

            $mpdf->Output('Purchase-report-by-product.pdf', 'D');
    }
    public function actionExcelreport($dataProvider=null,$model)
  {
     $phpExcel  = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $phpExcel ->getProperties()->setDescription("Excel SpreadSheet in PHP");
      $writer = \PhpOffice\PhpSpreadsheet\IOFactory::createWriter($phpExcel, 'Xls');
      $sheet = $phpExcel ->getActiveSheet();

      
      // Making headers text bold and larger
      $sheet->getStyle('A1:F1')->getFont()->setBold(true)->setSize(12);
      


      $sheet->getColumnDimension('A')->setWidth(30);
      $sheet->getColumnDimension('B')->setWidth(50);
      $sheet->getColumnDimension('C')->setWidth(20);
    

      $sheet->setCellValue('A1',  'Vehicle Number');
      $sheet->setCellValue('B1',  'Offence Type');
      $sheet->setCellValue('C1',  'Date');
     $row=3;

      $sheet->getStyle('A1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
      $sheet->getStyle('B1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
      $sheet->getStyle('C1')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
     
       $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(12);
       $sheet->getStyle('B1')->getFont()->setBold(true)->setSize(12);
       $sheet->getStyle('C1')->getFont()->setBold(true)->setSize(12);
       // echo "<pre>";
       // print_r($dataProvider->models);die();
       foreach ($dataProvider->models as $data) {
        $sheet->setCellValue('A' . $row,  $data['vehicle_no']);
          $v = $data['violation_type'];


                                          $violation = explode(',',$data['violation_type']);
                                          $v_array = array();
                                          if($violation!=''){ 
                                          foreach($violation as $v)
                                          {
                                              $v_name = ViolationType::find()->where(['offence_id'=>$v])->one(); 
                                              $v_array[] = $v_name->offence;
                                          }
                                          $v_list = implode(',', $v_array);
                                      }
                                $sheet->setCellValue('B' . $row,$v_list);
                                $sheet->setCellValue('C' . $row, $data['date']);
                                $row++;
       }

       ob_clean();
             ob_start();
             
          header('Content-Type: application/vnd.ms-excel');
$filename = "Vehicle.xls";
header('Content-Disposition: attachment;filename='.$filename .' ');
header('Cache-Control: max-age=0');
// Do your stuff here
//$phpExcel->exportSample();

            $writer->save('php://output');
            ob_flush();
            exit();
         //  print_r(1);
          //  die();

}
    
    public function actionDemo()
    {
        Yii::$app->view->params['active'] = 5;
        $model = new Challanlistdummy();
        // $searchModel = new ChallanlistSearch();
        $query = Challanlistdummy::find()->where(['entry_status'=>'0']);
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [ 'pageSize' => 200 ],

        ]);
        // $dataProvider = $searchModel->search(Yii::$app->request->queryParams,$deactive,$client=true);
        // $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->sort->defaultOrder = ['slno' => SORT_DESC];


        // $red?$active=false:$active=true;

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {

                if($model->from_date!='' && $model->to_date!='' )
                {
                 $datas = Challanlistdummy::find()->where(['between', 'date', $model->from_date, $model->to_date])->andFilterWhere(['=','entry_status',0])->all();
                
                //echo '<pre>'; print_r($model->to_date);die();
                foreach ($datas as $data) {
                    //ssecho '<pre>';print_r($data);die();
                    // if(file_exists(Yii::$app->basePath . '/web/offence-images/' . $data->vehicle_no_image))
                    //     unlink(Yii::$app->basePath . '/web/offence-images/' . $data->vehicle_no_image);
                    // if(file_exists(Yii::$app->basePath . '/web/offence-images/' . $data->image_capture))
                    //     unlink(Yii::$app->basePath . '/web/offence-images/'. $data->image_capture);
                    $currentdata = Challanlistdummy::find()->where(['slno' => $data->slno])->one()->delete();
                }}
                if($model->offence_vehicle_no!='')
                {
                     $query = Challanlistdummy::find()->where(['vehicle_no'=>$model->offence_vehicle_no])->orderBy(['date'=>SORT_DESC]);
                        $dataProvider = new ActiveDataProvider([
                            'query' => $query,
                            'pagination' => [ 'pageSize' => 200 ],

                        ]);
                }

                // $challan = Challanlist::find()->where(['vehicle_no' => $model->current_id])->one();
                // if ($model->verify_id == 1) {
                //     $challan->status = 1;
                //     $challan->save(false);
                // } else if ($model->verify_id == 2) {
                //     $challan->status = 2;
                //     $challan->save(false);
                // }
            }
        }

        return $this->render('demo', [
           
            'dataProvider' => $dataProvider,
            'model'=>$model
        ]);
    }


    public function actionDemoEdit($v_no)
    {
        // print_r('ddd');

       $model = Challanlistdummy::find()->where(['slno' => $v_no])->one();

       if ($model->load($this->request->post())) {
            $model->save(false);

            Yii::$app->getSession()->setFlash('success', 'Data Updated Successfully');
            return $this->redirect(['demo']);


       }


       return $this->render('demo-edit', [
            'model' => $model,

        ]);
    }



    public function actionAddoriginal($v_no,$offence_id)
    {
        $model = Challanlistdummy::find()->where(['slno' => $v_no])->one();

        $checkmodel = Challanlist::find()->where(['vehicle_no'=>$model->vehicle_no])->orderBy(['date' => SORT_DESC])->limit(1)->one();


        // print_r($model->date);
        // die()
        if($checkmodel)
        {
            $diff =strtotime($model->date)-strtotime($checkmodel->date);
                $hours= floor($diff/(60*60));
                $mins= floor(($diff-($hours*60*60))/60);

             // $time_diff=$hours.':'.sprintf("%02d",$mins);
                 $time_diff=$hours;
              // print_r($time_diff);
              // die();

            if($time_diff >= '24') {
               $newmodel = new Challanlist();
               $data = $model->attributes;
            // print_r($data);
            // die();
               $newmodel->setAttributes($data);
               $newmodel->violation_type =  $offence_id;
               if($newmodel->violation_type=='6443')
               {
                $newmodel->check_for_other_offence=1;
               }
               $newmodel->save(false);
               $model->entry_status = 1;
               $model->save(false);
               Yii::$app->getSession()->setFlash('success', 'Data Saved Successfully');
                
            } else {
                 $model->entry_status = 5;
                 $model->save(false);
                 Yii::$app->getSession()->setFlash('error', 'Can not genetate challan as previous challan is pending');
            }
        }
        else
        {
             $newmodel = new Challanlist();
               $data = $model->attributes;
            // print_r($data);
            // die();
               $newmodel->setAttributes($data);
                $newmodel->violation_type =  $offence_id;
               if($newmodel->violation_type=='6443')
               {
                $newmodel->check_for_other_offence=1;
               }
               $newmodel->save(false);
               $model->entry_status = 1;
               $model->save(false);
               Yii::$app->getSession()->setFlash('success', 'Data Saved Successfully');
        }

        
        return $this->redirect(['demo']);

        // $newmodel
    }



    public function actionDeleteoffence($v_no)
    {
        $model = Challanlistdummy::find()->where(['slno' => $v_no])->one();
        unlink(Yii::$app->basePath . '/web/offence-images/' . $model->image_capture);
        unlink(Yii::$app->basePath . '/web/offence-images/' . $model->vehicle_no_image);
        $model->delete();
        Yii::$app->getSession()->setFlash('success', 'Data Deleted Successfully');
        return $this->redirect(['demo']);

        // $newmodel
    }
    
    
    public function actionImagedecoder()
    {
        $image = file_get_contents('php://input');
        $data = json_decode($image, true);
        // print_r($data);die();
        $vehicle_no = $data['vehicle_no'];
        $path_image = Yii::getAlias('@webroot') . "/offence-images/" . $vehicle_no;
        file_put_contents($path_image, base64_decode($data['image']));
        echo 'image uploaded';
    }
    
    public function actionReadjson()
{

    $connection = Yii::$app->getDb();
    $command = $connection->createCommand("select url from settings");
    $result = $command->queryAll();
    // print_r($result[0]['url']);
    // die();
    $url = $result[0]['url'];
    //$iterator = new \GlobIterator(Yii::getAlias('@webroot') . '/RLVD DATA/*.json', FilesystemIterator::KEY_AS_FILENAME);
    // $dir = new DirectoryIterator(Yii::getAlias('@webroot') . '/RLVD DATA/*.json');
    
    $files = file_get_contents($url);
    // print_r($files);
    // die();
    // $a1   = str_getcsv($file);
    preg_match_all('/<a href="([-\w\d.]+\.(json))"/', $files, $file);
    // echo '<pre>';
    // print_r($file);
    // die();
    $date_time = [];
    $files = [];
    $command = $connection->createCommand("select latest_time from latest_offence_time where lto_id=1");
    $result = $command->queryAll();
    $latest_time = $result[0]['latest_time'];
    // print_r(gettype($latest_time));
    // die();
    // $a = new DateTime("2020-06-19 04:25:10");
    // $b = new DateTime("2020-01-01 02:06:06");
    // if ($a > $b) {
    //     print_r('a is bigger than b');
    //     die();
    // }
    $new_data = [];
    $j = 0;
    $latest_offence_time = '';
    // $a = new DateTime($latest_time);
    // $max_till_now = $a;
    //checking for the new record
    $i = 0;
    $max_so_far =0;
    foreach ($file[1] as $fileinfo) {
        //echo '<pre>';
        // var_dump($latest_time);
        // die();
        // echo strtotime($latest_time);
        // die();
        //print_r($fileinfo);die();
        //$fileinfo=str_replace(['"',"'"], "", $fileinfo);
        //print_r($fileinfo);die();
        $path='C:/xampp/htdocs/e-challan-system/backend/web/RLVD Data file/';
        //print_r($path);die();
        $date_modiefied = date("Y-m-d H:i:s", filemtime($path . $fileinfo));
        if (strtotime($date_modiefied) > strtotime($latest_time)) {
            $new_data[$i++] = $fileinfo;
            $max_so_far = max(strtotime($max_so_far), strtotime($date_modiefied));
            $max_so_far = date("Y-m-d H:i:s", $max_so_far);
        }
    }
    if ($max_so_far) {
        $command1 = $connection->createCommand("update latest_offence_time set latest_time='" . $max_so_far . "'where lto_id=1 ");
        $result = $command1->queryAll();
    }
        for ($i = 0; $i < sizeof($new_data); $i++) {
            $str = file_get_contents($url . '/' . $new_data[$i]);
            $json = json_decode($str, true); // decode the JSON into an associative array
            // echo '<pre>' . print_r($json, true) . '</pre>';
    // print_r($json['LprUnitName']);
    // die();
    // die();
    $random = rand();
    $image_no = $json['ViolationInformation']['LicensePlate'];
    $model = new Challanlist();
    $model->location = $json['LprUnitName'];
    $model->date = $json['ReadTimestamp'];

    //for storing images

    $image = $json['ReadImage'];
            $context_image = $json['ContextImage'];
            if (isset($json['Snapshots'][0]))
                $snapshot1 = $json['Snapshots'][0];
            if (isset($json['Snapshots'][1]))
                $snapshot2 = $json['Snapshots'][1];
            if (isset($json['Snapshots'][2]))
                $snapshot3 = $json['Snapshots'][2];
            if (isset($json['Snapshots'][3]))
                $snapshot4 = $json['Snapshots'][3];
            if (isset($json['Snapshots'][4]))
                $snapshot5 = $json['Snapshots'][4];
            if (isset($json['Snapshots'][5]))
                $snapshot6 = $json['Snapshots'][5];
            if (isset($json['Snapshots'][6]))
                $snapshot7 = $json['Snapshots'][6];
            if (isset($json['Snapshots'][7]))
                $snapshot8 = $json['Snapshots'][7];
    $path_image = Yii::getAlias('@webroot') . "/offence-images/" . $image_no . '_' . $random . ".png";
            $path_context = Yii::getAlias('@webroot') . "/offence-images/" . $image_no . '_' . $random . "_context_image.png";
            if (isset($json['Snapshots'][0]))
                $path_snap1 = Yii::getAlias('@webroot') . "/offence-images/" . $image_no . '_' . $random . "_snap1.png";
            if (isset($json['Snapshots'][1]))
                $path_snap2 = Yii::getAlias('@webroot') . "/offence-images/" . $image_no . '_' . $random . "_snap2.png";
            if (isset($json['Snapshots'][2]))
                $path_snap3 = Yii::getAlias('@webroot') . "/offence-images/" . $image_no . '_' . $random . "_snap3.png";
            if (isset($json['Snapshots'][3]))
                $path_snap4 = Yii::getAlias('@webroot') . "/offence-images/" . $image_no . '_' . $random . "_snap4.png";
            if (isset($json['Snapshots'][4]))
                $path_snap5 = Yii::getAlias('@webroot') . "/offence-images/" . $image_no . '_' . $random . "_snap5.png";
            if (isset($json['Snapshots'][5]))
                $path_snap6 = Yii::getAlias('@webroot') . "/offence-images/" . $image_no . '_' . $random . "_snap6.png";
            if (isset($json['Snapshots'][6]))
                $path_snap7 = Yii::getAlias('@webroot') . "/offence-images/" . $image_no . '_' . $random . "_snap7.png";
            if (isset($json['Snapshots'][7]))
                $path_snap8 = Yii::getAlias('@webroot') . "/offence-images/" . $image_no . '_' . $random . "_snap8.png";

            file_put_contents($path_image, base64_decode($image));
            file_put_contents($path_context, base64_decode($context_image));
            if (isset($json['Snapshots'][0]))
                file_put_contents($path_snap1, base64_decode($snapshot1));
            if (isset($json['Snapshots'][1]))
                file_put_contents($path_snap2, base64_decode($snapshot2));
            if (isset($json['Snapshots'][2]))
                file_put_contents($path_snap3, base64_decode($snapshot3));
            if (isset($json['Snapshots'][3]))
                file_put_contents($path_snap4, base64_decode($snapshot4));
            if (isset($json['Snapshots'][4]))
                file_put_contents($path_snap5, base64_decode($snapshot5));
            if (isset($json['Snapshots'][5]))
                file_put_contents($path_snap6, base64_decode($snapshot6));
            if (isset($json['Snapshots'][6]))
                file_put_contents($path_snap7, base64_decode($snapshot7));
            if (isset($json['Snapshots'][7]))
                file_put_contents($path_snap8, base64_decode($snapshot8));
            $model->vehicle_no_image = $image_no . '_' . $random . '.png';
            $model->image_capture = $image_no . '_' . $random . '_context_image.png';
            if (isset($json['Snapshots'][0]))
                $model->snapshot1 = $image_no . '_' . $random . '_snap1.png';
            if (isset($json['Snapshots'][1]))
                $model->snapshot2 = $image_no . '_' . $random . '_snap2.png';
            if (isset($json['Snapshots'][2]))
                $model->snapshot3 = $image_no . '_' . $random . '_snap3.png';
            if (isset($json['Snapshots'][3]))
                $model->snapshot4 = $image_no . '_' . $random . '_snap4.png';
            if (isset($json['Snapshots'][4]))
                $model->snapshot5 = $image_no . '_' . $random . '_snap5.png';
            if (isset($json['Snapshots'][5]))
                $model->snapshot6 = $image_no . '_' . $random . '_snap6.png';
            if (isset($json['Snapshots'][6]))
                $model->snapshot7 = $image_no . '_' . $random . '_snap7.png';
            if (isset($json['Snapshots'][7]))
                $model->snapshot8 = $image_no . '_' . $random . '_snap8.png';
            $model->price = $json['ViolationInformation']['Amount'];
            $model->vehicle_no = $json['ViolationInformation']['LicensePlate'];
            $model->violation_type = '6439';
            $model->save(false);
    }
    // die();
    echo 'data Inserted Successfully';
    }
    /**
     * Displays a single Challanlist model.
     * @param int $slno Slno
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($v_no)
    {
        Yii::$app->view->params['active'] = 5;
        $model = Challanlist::find()->where(['slno' => $v_no])->one();
        $connection = \Yii::$app->getDb();
        // $command = $connection->createCommand("SELECT challan_list.vehicle_no, challan_list.violation_type,challan_list.date,challan_list.location,challan_list.image_capture,challan_list.image_capture,challan_list.video,challan_list.price ,challan_list.status,challan_verification.name,challan_verification.vehicle_colour,challan_verification.vehicle_type,challan_verification.vehicle_buy_date
        // FROM  challan_list  INNER JOIN challan_verification ON
        //  challan_list.vehicle_no =challan_verification.vehicle_no
        //  WHERE challan_list.vehicle_no = '$model->vehicle_no' and  slno='$v_no'");            
        //  $results = $command->queryAll();
        //  if($results==null)
        //  {
        //     Yii::$app->getSession()->setFlash('error', 'Details of this vehicle number is not found so it was rejected ');
        //     $model->status=2;
        //     $model->save(false);
        //     return $this->redirect(['index']);  
        //  }
        //  else{
        //  $results = call_user_func_array('array_merge', $results);

        //  }

        $client = new Client([
            'headers' => ['Content-Type' => 'application/json']
        ]);
       //$url = 'https://mockups.ajatus.us/vlaccess/getVehicle.php?vehicleNo=' . $model->vehicle_no;
       
       $url = 'https://parivahan.gov.in/applservices/vahan/applications/vehcatg/' . $model->vehicle_no;


        $response = $client->request('GET', $url);
        
        if ($response->getBody()) {
            $res = $response->getBody();
            $xmlObj = simplexml_load_string($res);
            $json = json_encode($xmlObj);
            
            $array = json_decode($json, TRUE);
            //print_r($array);die();
            if (count($array) == 1) {
                $vehctg = "NOT FOUND";
                $maker ="NOT FOUND";
                $model_no ="NOT FOUND";
                $color = "NOT FOUND";
                $found = 0;
            }
            else
            {
                 $vehctg = $array['vehctg'];
                 $maker = $array['maker'];
                 $model_no = $array['model'];
                 $color = $array['color'];
                  $found = 1;
            }
           
        }
        // if ($response->getBody()) {
        //     $res = $response->getBody();
        //     $xmlObj = simplexml_load_string($res);
        //     $json = json_encode($xmlObj);
        //     $array = json_decode($json, TRUE);
        //     $vehctg = $array['vehctg'];
        //     $maker = $array['maker'];
        //     $model_no = $array['model'];
        //     $color = $array['color'];
        // }
        return $this->render('view', [
            //'model' => Challanlist::find()->where(['slno'=>$id])->one(),
            'model' => $model,

            'vehctg' => $vehctg,
            'maker' => $maker,
            'model_no' => $model_no,
            'color' => $color,
        ]);
    }

    /**
     * Creates a new Challanlist model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        Yii::$app->view->params['active'] = 5;
        $model = new Challanlist();
        $verification = new ChallanVerification();
        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {

                $images = UploadedFile::getInstances($model, 'image_capture');
                $captured_image = [];
                $count = 0;
                foreach ($images as $image) {
                    $image->saveAs('uploads/' . $image->baseName . '.' . $image->extension);
                    $captured_image[$count] = $image->baseName . '.' . $image->extension;
                    $count++;
                }
                $model->image_capture = implode(",", $captured_image);
                $model->save();

                $videos = UploadedFile::getInstances($model, 'video');
                $captured_video = [];
                $count = 0;
                foreach ($videos as $video) {
                    $video->saveAs('videos/' . $video->baseName . '.' . $video->extension);
                    $captured_video[$count] = $video->baseName . '.' . $video->extension;
                    $count++;
                }
                $model->video = implode(",", $captured_video);
                $model->save();
                $verify = ChallanVerification::find()->where(['vehicle_no' => $model->vehicle_no])->one();
                if (!$verify) {
                    $verification->name = "eee";
                    $verification->email = "eee@gmail.com";
                    $verification->phone_no = rand(10, 10000000000);
                    $verification->pincode = rand(100, 1000000);
                    $verification->address = $model->location;
                    $verification->vehicle_no = $model->vehicle_no;
                    $verification->save(false);
                }



                Yii::$app->getSession()->setFlash('success', 'Data Saved Successfully');
                return $this->redirect(['index', 'id' => $model->slno]);
            }
        } else {
            $model->loadDefaultValues();
        }
        return $this->render('create', [
            'model' => $model,

        ]);
    }

    /**
     * Updates an existing Challanlist model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $slno Slno
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        Yii::$app->view->params['active'] = 5;
        //  print_r($id); die();
        //$model = $this->findModel(slno);
        $model = Challanlist::find()->where(['slno' => $id])->one();
        $oldpicture = $model->image_capture;
        $oldvideo = $model->video;

        if ($model->load(Yii::$app->request->post())) {
            $images = UploadedFile::getInstances($model, 'image_capture');
            if ($images) {
                $captured_image = [];
                $count = 0;
                foreach ($images as $image) {
                    $image->saveAs('uploads/' . $image->baseName . '.' . $image->extension);
                    $captured_image[$count] = $image->baseName . '.' . $image->extension;
                    $count++;
                }
                // print_r(implode(",",$captured_image)); die();
                $model->image_capture = implode(",", $captured_image);
                $model->save();
            } else {
                $model->image_capture = $oldpicture;
            }
            $model->save();


            $videos = UploadedFile::getInstances($model, 'video');
            if ($videos) {
                $captured_video = [];
                $count = 0;
                foreach ($videos as $video) {
                    $video->saveAs('uploads/' . $video->baseName . '.' . $video->extension);
                    $captured_video[$count] = $video->baseName . '.' . $video->extension;
                    $count++;
                }
                // print_r(implode(",",$captured_image)); die();
                $model->video = implode(",", $captured_video);
                $model->save();
            } else {
                $model->video = $oldvideo;
            }
            $model->save();

            return $this->redirect(['index', 'id' => $model->slno]);
        }


        return $this->render('update', [
            'model' => $model,

        ]);
    }

    /**
     * Deletes an existing Challanlist model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $slno Slno
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        // print_r($id); die();
        // $this->findModel($slno)->delete();
        $model = Challanlist::find()->where(['slno' => $id])->one()->delete();
        return $this->redirect(['index']);
    }

    public function actionVerify($v_no)
    {

        Yii::$app->view->params['active'] = 5;
        $model = Challanlist::find()->where(['slno' => $v_no])->one();
        $connection = \Yii::$app->getDb();
        // $command = $connection->createCommand("SELECT challan_list.vehicle_no, challan_list.violation_type,challan_list.date,challan_list.location,challan_list.image_capture,challan_list.image_capture,challan_list.video,challan_list.price ,challan_list.status,challan_verification.name,challan_verification.vehicle_colour,challan_verification.vehicle_type,challan_verification.vehicle_buy_date
        // FROM  challan_list  INNER JOIN challan_verification ON
        //  challan_list.vehicle_no =challan_verification.vehicle_no
        //  WHERE challan_list.vehicle_no = '$model->vehicle_no' and  slno='$v_no'");            
        //  $results = $command->queryAll();
        //  if($results==null)
        //  {
        //     Yii::$app->getSession()->setFlash('error', 'Details of this vehicle number is not found so it was rejected ');
        //     $model->status=2;
        //     $model->save(false);
        //     return $this->redirect(['index']);  
        //  }
        //  else{
        //  $results = call_user_func_array('array_merge', $results);

        //  }


        $client = new Client([
            'headers' => ['Content-Type' => 'application/json']
        ]);
        //$url = 'https://mockups.ajatus.us/vlaccess/getVehicle.php?vehicleNo=' . $model->vehicle_no;
       
         $url = 'https://parivahan.gov.in/applservices/vahan/applications/vehcatg/' . $model->vehicle_no;
      
       $response = $client->request('GET', $url);
         //echo "<pre>";
         //print_r(simplexml_load_string($response->getBody()));die();
    
        
        
        if ($response->getBody()) {
        $res = $response->getBody();
     
            $xmlObj = simplexml_load_string($res);
            $json = json_encode($xmlObj);
            
            $array = json_decode($json, TRUE);
            //print_r($array);die();
            if (count($array) == 1) {
                $vehctg = "NOT FOUND";
                $maker ="NOT FOUND";
                $model_no ="NOT FOUND";
                $color = "NOT FOUND";
                $found = 0;
            }
            else
            {
                 $vehctg = $array['vehctg'];
                 $maker = $array['maker'];
                 $model_no = $array['model'];
                 $color = $array['color'];
                  $found = 1;
            }
           
        }
        /*
        $vehctg ='ddd';
            $maker = 'ddd';
            $model_no = 'ddd';
            $color = 'ddd'; */
        // if ($this->request->isPost) {
        //     if ($model->load($this->request->post())) {
        //         $model->save(false);
        //     }
        // }
        if (Yii::$app->request->post() && $model->load(Yii::$app->request->post()) ) {

            //FOR MULTIPLE OFFENCE 
          
            $offence_array = array();
            $prices = array(); //FOR MULTIPLE PRICES
            $offence_name = array();
            if($model->violation_type){
                    foreach($model->violation_type as $value){
                        $offence_array[] = $value;
                        $off_price = ViolationType::find()->where(['offence_id'=>$value])->one();
                        $prices[] = $off_price->offence_price;
                        $offence_name[] = $off_price->offence;
                    }
                }
            $List = implode(', ', $offence_array);
            $model->violation_type = $List;

            $price_list = implode(',', $prices);
            $model->price = $price_list;

            $offence_name =  $offence_name[0];
           // print_r( $offence_name);
           // die();

            $model->save(false);
              // print_r($model->violation_type);
              //   die();

            //-----END OF MULTIPLE OFFENCE------//

            $transactions = array(); //FOR MULTIPLE TRANSACTIONS
            $verified_status = array(); // FOR MULTIPLE STATUS

            if (Yii::$app->request->post('create') == 1 && $model->status == 0) {
             
                foreach ($offence_array as $key => $value) {

                $current_time = date('Y-m-d h:i:s.u');
                //print_r($current_time);
                //die();
                $v_time = $model->date;
                $v_no = $model->vehicle_no;
                $location = $model->location;

                $v_type = $value;
                $images = [];
                $i = 0;
                $image = URL::base(true);
                $transaction_no = 'REAMN_'.$v_no.'_'. rand(1, 9999999999);
                $model->transaction_no=$transaction_no;
                $model->save(false);
                $base_loc = 'C:/xampp/htdocs' . Url::base() . '/offence-images-updated/';
                 
               // print_r($offence_name);die();
                $text ="Violation Time- ".$v_time."   Violation Type- ".$offence_name."\nLocation- ".$location."  Transcation Number- ".$transaction_no."  Vehicle Number- ".$v_no;
                // echo $text;die();
               
                $img =  Image::getImagine()->open($image . '/offence-images/' . $model->image_capture);
                $size = $img->getSize();
                // $img->draw()->rectangle(new Point(1, 1), new Point($size->getWidth(), 100), $img->palette()->color('000'), $fill=true,1);

                $img->draw()->rectangle(new Point(1, 1), new Point($size->getWidth(), 100), $img->palette()->color('000', 10), $fill=true,1);

                $img->draw()->text($text, new Font('OpenSans-Bold.ttf', 18, $img->palette()->color('fff')),new Point(10, 10));
                $img->save('C:/xampp/htdocs' . Url::base() . '/offence-images-updated/' . $model->image_capture, ['jpeg_quality' => 50]);

                if ($model->is_contextimage_checked) {
                    $image1 = $image . '/offence-images-updated/' . $model->image_capture;
                    $source = $base_loc . $model->image_capture;
                   // $source = $image1;
                    $info = getimagesize($source);
                    if ($info['mime'] == 'image/jpeg')
                        $image = imagecreatefromjpeg($source);

                    elseif ($info['mime'] == 'image/gif')
                        $image = imagecreatefromgif($source);

                    elseif ($info['mime'] == 'image/png')
                        $image = imagecreatefrompng($source);

                    imagejpeg($image, $base_loc . $model->image_capture.'com' . '.jpg', 55);

                    $images[$i++] = base64_encode(file_get_contents($base_loc . $model->image_capture.'com' . '.jpg'));

                }
                if ($model->is_snapshot1_checked) {
                    $image1 = $image . '/offence-images/' . $model->snapshot1;
                    $source = $base_loc . $model->snapshot1;
                    $info = getimagesize($base_loc . $model->snapshot1);
                    if ($info['mime'] == 'image/jpeg')
                        $image = imagecreatefromjpeg($source);

                    elseif ($info['mime'] == 'image/gif')
                        $image = imagecreatefromgif($source);

                    elseif ($info['mime'] == 'image/png')
                        $image = imagecreatefrompng($source);
                    $vehicle_no = explode('.', $model->snapshot1);
                    imagejpeg($image, $base_loc . $vehicle_no[0] . '.jpg', 55);

                    $images[$i++] = base64_encode(file_get_contents($base_loc . $vehicle_no[0] . '.jpg'));
                }
                if ($model->is_snapshot2_checked) {
                    // $image2 = $image . '/offence-images/' . $model->snapshot2;
                    // $images[$i++] = base64_encode(file_get_contents($image2));
                    $source = $base_loc . $model->snapshot2;
                    $info = getimagesize($base_loc . $model->snapshot2);
                    if ($info['mime'] == 'image/jpeg')
                        $image = imagecreatefromjpeg($source);

                    elseif ($info['mime'] == 'image/gif')
                        $image = imagecreatefromgif($source);

                    elseif ($info['mime'] == 'image/png')
                        $image = imagecreatefrompng($source);
                    $vehicle_no = explode('.', $model->snapshot2);
                    imagejpeg($image, $base_loc . $vehicle_no[0] . '.jpg', 55);

                    $images[$i++] = base64_encode(file_get_contents($base_loc . $vehicle_no[0] . '.jpg'));
                }
               if ($model->is_snapshot3_checked) {
                    // $image3 = $image . '/offence-images/' . $model->snapshot3;
                    // $images[$i++] = base64_encode(file_get_contents($image3));
                    $source = $base_loc . $model->snapshot3;
                    $info = getimagesize($base_loc . $model->snapshot3);
                    if ($info['mime'] == 'image/jpeg')
                        $image = imagecreatefromjpeg($source);

                    elseif ($info['mime'] == 'image/gif')
                        $image = imagecreatefromgif($source);

                    elseif ($info['mime'] == 'image/png')
                        $image = imagecreatefrompng($source);
                    $vehicle_no = explode('.', $model->snapshot3);
                    imagejpeg($image, $base_loc . $vehicle_no[0] . '.jpg', 55);

                    $images[$i++] = base64_encode(file_get_contents($base_loc . $vehicle_no[0] . '.jpg'));
                }
                if ($model->is_snapshot4_checked) {
                    //$image4 = $image . '/offence-images/' . $model->snapshot4;
                    //$images[$i++] = base64_encode(file_get_contents($image4));
                    $source = $base_loc . $model->snapshot4;
                    $info = getimagesize($base_loc . $model->snapshot4);
                    if ($info['mime'] == 'image/jpeg')
                        $image = imagecreatefromjpeg($source);

                    elseif ($info['mime'] == 'image/gif')
                        $image = imagecreatefromgif($source);

                    elseif ($info['mime'] == 'image/png')
                        $image = imagecreatefrompng($source);
                    $vehicle_no = explode('.', $model->snapshot4);
                    imagejpeg($image, $base_loc . $vehicle_no[0] . '.jpg', 55);

                    $images[$i++] = base64_encode(file_get_contents($base_loc . $vehicle_no[0] . '.jpg'));
                }
                if ($model->is_snapshot5_checked) {
                    //$image5 = $image . '/offence-images/' . $model->snapshot5;
                    //$images[$i++] = base64_encode(file_get_contents($image5));
                    $source = $base_loc . $model->snapshot5;
                    $info = getimagesize($base_loc . $model->snapshot5);
                    if ($info['mime'] == 'image/jpeg')
                        $image = imagecreatefromjpeg($source);

                    elseif ($info['mime'] == 'image/gif')
                        $image = imagecreatefromgif($source);

                    elseif ($info['mime'] == 'image/png')
                        $image = imagecreatefrompng($source);
                    $vehicle_no = explode('.', $model->snapshot5);
                    imagejpeg($image, $base_loc . $vehicle_no[0] . '.jpg', 55);

                    $images[$i++] = base64_encode(file_get_contents($base_loc . $vehicle_no[0] . '.jpg'));
                }
                if ($model->is_snapshot6_checked) {
                    //$image6 = $image . '/offence-images/' . $model->snapshot6;
                    //$images[$i++] = base64_encode(file_get_contents($image6));
                    $source = $base_loc . $model->snapshot6;
                    $info = getimagesize($base_loc . $model->snapshot6);
                    if ($info['mime'] == 'image/jpeg')
                        $image = imagecreatefromjpeg($source);

                    elseif ($info['mime'] == 'image/gif')
                        $image = imagecreatefromgif($source);

                    elseif ($info['mime'] == 'image/png')
                        $image = imagecreatefrompng($source);
                    $vehicle_no = explode('.', $model->snapshot6);
                    imagejpeg($image, $base_loc . $vehicle_no[0] . '.jpg', 55);

                    $images[$i++] = base64_encode(file_get_contents($base_loc . $vehicle_no[0] . '.jpg'));
                }
                if ($model->is_snapshot7_checked) {
                    //$image7 = $image . '/offence-images/' . $model->snapshot7;
                    //$images[$i++] = base64_encode(file_get_contents($image7));
                    $source = $base_loc . $model->snapshot7;
                    $info = getimagesize($base_loc . $model->snapshot7);
                    if ($info['mime'] == 'image/jpeg')
                        $image = imagecreatefromjpeg($source);

                    elseif ($info['mime'] == 'image/gif')
                        $image = imagecreatefromgif($source);

                    elseif ($info['mime'] == 'image/png')
                        $image = imagecreatefrompng($source);
                    $vehicle_no = explode('.', $model->snapshot7);
                    imagejpeg($image, $base_loc . $vehicle_no[0] . '.jpg', 55);
                    $images[$i++] = base64_encode(file_get_contents($base_loc . $vehicle_no[0] . '.jpg'));
                }
                if ($model->is_snapshot8_checked) {
                    //$image8 = $image . '/offence-images/' . $model->snapshot8;
                    //$images[$i++] = base64_encode(file_get_contents($image8));
                    $source = $base_loc . $model->snapshot8;
                    $info = getimagesize($base_loc . $model->snapshot8);
                    if ($info['mime'] == 'image/jpeg')
                        $image = imagecreatefromjpeg($source);

                    elseif ($info['mime'] == 'image/gif')
                        $image = imagecreatefromgif($source);

                    elseif ($info['mime'] == 'image/png')
                        $image = imagecreatefrompng($source);
                    $vehicle_no = explode('.', $model->snapshot8);
                    imagejpeg($image, $base_loc . $vehicle_no[0] . '.jpg', 55);
                    $images[$i++] = base64_encode(file_get_contents($base_loc . $vehicle_no[0] . '.jpg'));
                }
                $voilationSource = $value;
                $connection = Yii::$app->getDb();
                $command = $connection->createCommand("
                    SELECT offence
                    FROM violation_type
                    WHERE offence_id =$value"); 
                    $result = $command->queryAll();

                $voilationSourceCatg = $result[0]['offence'];

    /*$data = '{
                            "cctvNoticeData": [
                                {
                                    "offenceId": "' . $v_type . '",
                                    "dpCd": "TP",
                                    "latitude": 21.635979,
                                    "transactionNo": "' . $transaction_no . '",
                                    "userId": "1",
                                    "regnNo": "' . $v_no . '",
                                    "voilationSource": "No Helmet Detection",
                                    "voilationSourceCatg": "'.$voilationSourceCatg.'",
                                    "stateCd": "OR",
                                    "districtId": 375,
                                    "location": "' . $location . '",
                                    "offCd": 55,
                                    "equipmentId": "GTFGF23542",
                                    "vendorName": "VEH",
                                    "vehicleSpeed": 0,
                                    "speedLimit": 0,
                                    "vehicleWeight": 0,
                                    "voilationTime": "' . $v_time . '",
                                    "actionTime": "' . $current_time . '",
                                    "longitude": 85.617185,
                                    "image1": "'.$b64image.'"
                                }
                            ]
                        }'; */
                        
                $client = new Client([
                    'headers' => ['Content-Type' => 'application/json']
                ]);
                //echo '<pre>';
                //print_r($images);
                //die();
                
                //$url = https://itmschallan.parivahan.gov.in/pushws/api/echallan/pushdata/

               /* $response = $client->request('POST', 'https://itmschallan.parivahan.gov.in/pushws/api/echallan/pushdata/', [
                      //'http://164.100.78.218/pushws/api/echallan/pushdata/', [
                    'body' => '{
                            "cctvNoticeData": [
                                {
                                    "offenceId": "' . $v_type . '",
                                    "dpCd": "TP",
                                    "latitude": 21.635979,
                                    "transactionNo": "' . $transaction_no . '",
                                    "userId": "832",
                                    "regnNo": "' . $v_no . '",
                                    "voilationSource": "No Helmet Detection",
                                    "voilationSourceCatg": "'.$voilationSourceCatg.'",
                                    "stateCd": "OR",
                                    "districtId": 375,
                                    "location": "' . $location . '",
                                    "offCd": 55,
                                    "equipmentId": "GTFGF23542",
                                    "vendorName": "VEH",
                                    "vehicleSpeed": 0,
                                    "speedLimit": 0,
                                    "vehicleWeight": 0,
                                    "voilationTime": "' . $v_time . '",
                                    "actionTime": "' . $current_time . '",
                                    "longitude": 85.617185,
                                    "image1": "' . $images[0] . '"
                                
                                }
                            ]
                        }'
                ]); */
                if (sizeof($images) >= 3) {
                    $response = $client->request('POST', 'https://itmschallan.parivahan.gov.in/pushws/api/echallan/pushdata/', [
                        //'http://164.100.78.218/pushws/api/echallan/pushdata/', [
                        'body' => '{
                              "cctvNoticeData": [
                                  {
                                      "offenceId": "' . $v_type . '",
                                      "dpCd": "TP",
                                      "latitude": 21.635979,
                                      "transactionNo": "' . $transaction_no . '",
                                      "userId": "832",
                                      "regnNo": "' . $v_no . '",
                                      "voilationSource": "' . $voilationSourceCatg . '",
                                      "voilationSourceCatg": "' . $voilationSourceCatg . '",
                                      "stateCd": "OR",
                                      "districtId": 375,
                      "district":"Kendujhar",
                                      "location": "' . $location . '",
                                      "offCd": 55,
                                      "equipmentId": "GTFGF23542",
                                      "vendorName": "VEH",
                                      "vehicleSpeed": 0,
                                      "speedLimit": 0,
                                      "vehicleWeight": 0,
                                      "voilationTime": "' . $v_time . '",
                                      "actionTime": "' . $current_time . '",
                                      "longitude": 85.617185,
                                      "image1": "' . $images[0] . '",
                                      "image2": "' . $images[1] . '",
                                      "image3": "' . $images[2] . '"
                                  
                                  }
                              ]
                          }'
                    ]);
                } else if (sizeof($images) == 2) {
                    $response = $client->request('POST', 'https://itmschallan.parivahan.gov.in/pushws/api/echallan/pushdata/', [
                        //'http://164.100.78.218/pushws/api/echallan/pushdata/', [
                        'body' => '{
                              "cctvNoticeData": [
                                  {
                                      "offenceId": "' . $v_type . '",
                                      "dpCd": "TP",
                                      "latitude": 21.635979,
                                      "transactionNo": "' . $transaction_no . '",
                                      "userId": "832",
                                      "regnNo": "' . $v_no . '",
                                      "voilationSource": "' . $voilationSourceCatg . '",
                                      "voilationSourceCatg": "' . $voilationSourceCatg . '",
                                      "stateCd": "OR",
                                      "districtId": 375,
                      "district":"Kendujhar",
                                      "location": "' . $location . '",
                                      "offCd": 55,
                                      "equipmentId": "GTFGF23542",
                                      "vendorName": "VEH",
                                      "vehicleSpeed": 0,
                                      "speedLimit": 0,
                                      "vehicleWeight": 0,
                                      "voilationTime": "' . $v_time . '",
                                      "actionTime": "' . $current_time . '",
                                      "longitude": 85.617185,
                                      "image1": "' . $images[0] . '",
                                      "image2": "' . $images[1] . '"
                                  
                                  }
                              ]
                          }'
                    ]);
                } else {



                    // print_r('{
                    //           "cctvNoticeData": [
                    //               {
                    //                   "offenceId": "' . $v_type . '",
                    //                   "dpCd": "TP",
                    //                   "latitude": 21.635979,
                    //                   "transactionNo": "' . $transaction_no . '",
                    //                   "userId": "832",
                    //                   "regnNo": "' . $v_no . '",
                    //                   "voilationSource": "' . $voilationSourceCatg . '",
                    //                   "voilationSourceCatg": "' . $voilationSourceCatg . '",
                    //                   "stateCd": "OR",
                    //                   "districtId": 375,
                    //   "district":"Kendujhar",
                    //   "location": "' . $location . '",
                    //                   "offCd": 55,
                    //                   "equipmentId": "GTFGF23542",
                    //                   "vendorName": "VEH",
                    //                   "vehicleSpeed": 0,
                    //                   "speedLimit": 0,
                    //                   "vehicleWeight": 0,
                    //                   "voilationTime": "' . $v_time . '",
                    //                   "actionTime": "' . $current_time . '",
                    //                   "longitude": 85.617185,
                    //                   "image1": "' . $images[0] . '"
                                  
                    //               }
                    //           ]
                    //       }');
                    // die();
            //print_r(1);die();
                    $response = $client->request('POST', 'https://itmschallan.parivahan.gov.in/pushws/api/echallan/pushdata/', [
                        //'http://164.100.78.218/pushws/api/echallan/pushdata/', [
                        'body' => '{
                              "cctvNoticeData": [
                                  {
                                      "offenceId": "' . $v_type . '",
                                      "dpCd": "TP",
                                      "latitude": 21.635979,
                                      "transactionNo": "' . $transaction_no . '",
                                      "userId": "832",
                                      "regnNo": "' . $v_no . '",
                                      "voilationSource": "' . $voilationSourceCatg . '",
                                      "voilationSourceCatg": "' . $voilationSourceCatg . '",
                                      "stateCd": "OR",
                                      "districtId": 375,
                      "district":"Kendujhar",
                      "location": "' . $location . '",
                                      "offCd": 55,
                                      "equipmentId": "GTFGF23542",
                                      "vendorName": "VEH",
                                      "vehicleSpeed": 0,
                                      "speedLimit": 0,
                                      "vehicleWeight": 0,
                                      "voilationTime": "' . $v_time . '",
                                      "actionTime": "' . $current_time . '",
                                      "longitude": 85.617185,
                                      "image1": "' . $images[0] . '"
                                  
                                  }
                              ]
                          }'
                    ]);
                }
                
                

               $checkresponcestatus = json_decode($response->getBody()->getContents());
       // echo '<pre>'; print_r($checkresponcestatus);die();
               
              // print_r("BELOW THIS IS THE REQUEST TO THE API");
               
              // print_r($data);
              // die(); 
                // if ($checkresponcestatus->responseMsg->status == '200') {
                //     Yii::$app->getSession()->setFlash('success', ' Challan Created ');
                //     $model->status = 1;
                //     $model->save(false);
                //     return $this->redirect(['index']);
                // } else {

                //     Yii::$app->getSession()->setFlash('error', ' Challan Generation Failed, Please Check Details and try again ');
                //     return $this->redirect(['index']);

                //     //    print_r($checkresponcestatus->responseMsg->reason);
                //     //     die();
                // }
                $transactions[] =   $transaction_no; 
                $verified_status[] = $checkresponcestatus->responseMsg->status;
            }

              $t_list = implode(', ', $transactions);
              $model->transaction_no = $t_list;

              $verified_list = implode(', ', $verified_status);
              $model->challan_verified_status = $verified_list;

              $model->save(false);

              $verified_list_count = 0;
              $list_count_success = 0;
              $list_count_error = 0;

              foreach ($verified_status as $key => $lt) {

                if($lt == 200)
                {
                    $list_count_success = $list_count_success + 1;
                }
                else
                {
                    $list_count_error = $list_count_error + 1;
                }

                $verified_list_count = $verified_list_count + 1;
              }

              if($verified_list_count == $list_count_error)
              {
                     $model->status = 2;
                     $model->save(false); 
                     Yii::$app->getSession()->setFlash('error', ' Challan Generation Failed, Please Check Details and try again ');
                     if($model->violation_type == '6439')
                        return $this->redirect(['index']);
                     elseif ($model->check_for_other_offence=='1') {
                    return $this->redirect(['index','wrongway'=>'true']);
                }
                     else
                        return $this->redirect(['index','helmet'=>'true']);
              }
              else
              {
                     Yii::$app->getSession()->setFlash('success', ' Challan Created ');
                     $model->status = 1;
                     $model->save(false);
                    
                     if($model->violation_type == '6439')
                        return $this->redirect(['index']);
                     elseif ($model->check_for_other_offence=='1') {
                    return $this->redirect(['index','wrongway'=>'true']);
                }
                     else
                        return $this->redirect(['index','helmet'=>'true']);
              }

            } 
            elseif (Yii::$app->request->post('reject') == 2 && $model->status == 0) {
                Yii::$app->getSession()->setFlash('error', ' Rejected ');
                $model->status = 2;
                $model->save(false);
                if($model->violation_type == '6439')
                    return $this->redirect(['index']);
                 elseif ($model->check_for_other_offence=='1') {
                    return $this->redirect(['index','wrongway'=>'true']);
                }
                else
                    return $this->redirect(['index','helmet'=>'true']);
            } else {

                if ($model->status == 1) {
                    Yii::$app->getSession()->setFlash('success', ' This Offence is already Verified');
                } elseif ($model->status == 2) {
                    Yii::$app->getSession()->setFlash('success', ' This Offence is already Rejected');
                }
                if($model->violation_type == '6439')
                    return $this->redirect(['index']);
                elseif ($model->check_for_other_offence=='1') {
                    return $this->redirect(['index','wrongway'=>'true']);
                }
                else
                    return $this->redirect(['index','helmet'=>'true']);

            }
        }


        return $this->render('verify', [
            'model' => $model,
            'vehctg' => $vehctg,
            'maker' => $maker,
            'model_no' => $model_no,
            'color' => $color,
            'found' => $found,
        ]);
    }
    public function actionReadXml()
    {   
    //print_r(1);die();
        
        $files = array_diff(scandir('C:/xampp/htdocs/e-challan-system/backend/web/ALPRTEMP'), array('.', '..'));
        
        // print_r($files[0]);
        // die();
        //$files = file_get_contents('http://localhost:8080/e-challan-system/backend/web/ALPRData');
        //preg_match_all('/<a href="([-\w\d.]+\.(xml))"/', $files, $file);
        $size = sizeof($files);
            // print_r($size);
            // die();
        // echo '<pre>';
        // print_r($files);
        // die();
        $connection = Yii::$app->getDb();
        $command = $connection->createCommand("select latest_time from helmet_violation_latest_time where latest_time_id=1");
        $result = $command->queryAll();
        $latest_time = $result[0]['latest_time'];
        $latest_time = "2022-05-30 00:00:00";
        // print_r($latest_time);
         //die();
        $max_till_now = $latest_time;
        //echo $size;
        $j=0;
        //print_r($files[3]);die();
        for ($i = 2; $i < $size; $i++) {
            //$date_modiefied = date("Y-m-d H:i:s", filemtime('C:/xampp/htdocs/e-challan-system/backend/web/ALPRData/' . $files[$i]));
            //  print_r( $size);
            // die();

            //if (strtotime($date_modiefied) > strtotime($latest_time)) {
                //echo $date_modiefied; echo '<br>';
            //  $j++;
                //$max_till_now = max($max_till_now, $date_modiefied);
                //print_r($files[$i]);die();
                if(filesize("./ALPRTEMP/" . $files[$i])<5000)
                {
                    //unlink('C:/xampp/htdocs/e-challan-system/backend/web/ALPRTEMP/'.$files[$i]);
                    $i++;
                }
                $objDOM = new DOMDocument();
                $objDOM->load("./ALPRTEMP/" . $files[$i],);
                $context_image = $objDOM->getElementsByTagName("ContextImage");
                $plate_image = $objDOM->getElementsByTagName("PlateImage");
                $plate = $objDOM->getElementsByTagName("Plate");
                $date = $objDOM->getElementsByTagName("Date");
                $time = $objDOM->getElementsByTagName("Time");
                $location = $objDOM->getElementsByTagName("SharpName");
                $random = rand();
                $plate_no = '';
                $violation_date = '';
                $violation_time = '';
                $camera_location = '';
                foreach ($plate as $plate)
                    $plate_no = $plate->nodeValue;
                foreach ($context_image as $context_image) {
                    $vehicle_image = $context_image->nodeValue;
                }
                foreach ($date as $date) {
                    $violation_date = $date->nodeValue;
                }
                foreach ($time as $time) {
                    $violation_time = $time->nodeValue;
                }
                foreach ($plate_image as $plate_image) {
                    $number_pate = $plate_image->nodeValue;
                }
                foreach ($location as $location) {
                    $camera_location = $location->nodeValue;
                }
                $violation__formated_date = date('Y-m-d', strtotime($violation_date));
                $datetime = $violation__formated_date . ' ' . $violation_time;
            //print_r($datetime);die();
               $currentdt = date("YmdHis");
                // print_r($currentdt);
                // die();
                $vehicle_no_image = Yii::getAlias('@webroot') . "/offence-images/" . $plate_no . '_' . $random . ".png";
                $path_context = Yii::getAlias('@webroot') . "/offence-images/" . $plate_no . '_'. $random .'_' . $currentdt . "_context_image.png";
                file_put_contents($path_context, base64_decode($vehicle_image));
                $get_image = Yii::getAlias('@webroot') . "/offence-images/" . $plate_no . '_' . $random .'_' . $currentdt . "_context_image.png";
                // $get_image = "C:/xampp/htdocs/e-challan-system/backend/web/offence-images\AN9V106_143080564_context_image.png";
               // print_r($j); die();
          // echo $get_image; die();

                $client = new Client();
                // print_r($get_image);die();
                $options = [
                    'multipart' => [
                        [
                            'name' => 'file',
                            'contents' => Psr7Utils::tryFopen($get_image, 'r'),
                            'filename' => $get_image,
                            'headers'  => [
                                'Content-Type' => '<Content-type header>'
                            ]
                        ]
                    ]
                ];
                $request = new Request('POST', 'http://127.0.0.1:8001/detect');
                $res = $client->sendAsync($request, $options)->wait();

                
                $data = json_decode($res->getBody());
               $data = get_object_vars($data);

// print_r($data);
// die();
//                echo "<pre>";
// print_r($data);
// die();

               $ct = count($data['result']);

                $count = 0;
                $offene  = array();

                for($k = 0; $k < $ct ; $k++)
                {
                  $innerdata = get_object_vars($data['result'][$k]);
               //   print_r($innerdata);die();
              
                  if($innerdata['class']=='1' || $innerdata['class']=='4')
                  {
                   
                    $offene[$count]['offence'] = $innerdata['name'];
                    $offene[$count]['percentage'] = $innerdata['confidence']*100;
                    $count++;
                  }
                }
             //   print_r($offene);die();

                if(!empty($offene))
                {
                      $is_exist=Challanlistdummy::find()
                        ->where(['vehicle_no'=>$plate_no])
                        ->andWhere(['<=', 'date', new Expression('UNIX_TIMESTAMP(NOW() - INTERVAL 1 DAY)')])->count();

                      $accuracy = $offene[0]['percentage'];

                      //  print_r($offene);die();
                       $percentage = 0;
                       $max_offence='';

                        foreach ($offene as $value) {
                          if ($value['percentage'] > $percentage) {
                                $percentage = $value['percentage'];
                                $max_offence= $value['offence'];
                              }
                
                        }

                       //   print_r($percentage );
                        // // print_r($accuracy);
        
                        //  die();



                       // if ($accuracy > 85 && $is_exist==0) {
                        if ( $percentage > 80 && $is_exist==0) {
                            // print_r(1); die();
                           
                            file_put_contents($vehicle_no_image, base64_decode($number_pate));
                            $model = new Challanlistdummy();
                            $model->vehicle_no = $plate_no;
                           // if( $offene[0]['offence'] =='Triple_ride')
                            if($max_offence == 'Triple_ride')
                            {
                                $model->violation_type = '6447';
                            }
                            else
                            {
                                $model->violation_type = '6448';
                            }
                            $model->date = $datetime;
                            $model->location = $camera_location;
                            $model->vehicle_no_image = $plate_no . '_' . $random . '.png';
                            $model->image_capture = $plate_no . '_'. $random .'_'. $currentdt .'_context_image.png';
                            $vehicle = VehicleAssignedtype::find() ->where( [ 'vehicle_no' => $plate_no ] )->exists(); 
                                if($vehicle == 1){

                                }
                                else{
                                    
                                     $model->save(false);
                                }
                            }
                            else
                            {   
                             
                                unlink($get_image);

                            }

                }
                else
                {
                   unlink($get_image);
                }



// echo "<pre>";
// print_r( $i);
// die();
              
//                  $accuracy = 0;
                


               // $accuracy = $data[3][1] * 100;
                // echo $accuracy; echo "\n";echo $is_exist;
                  
            if(file_exists('C:/xampp/htdocs/e-challan-system/backend/web/ALPRTEMP/'.$files[$i]))
              unlink('C:/xampp/htdocs/e-challan-system/backend/web/ALPRTEMP/'.$files[$i]);

        }
        // $command1 = $connection->createCommand("update helmet_violation_latest_time set latest_time='" . $max_till_now . "'where latest_time_id=1 ");
        // $result = $command1->queryAll();
        echo 'data Inserted Successfully';
         // print_r($node);
         // die();

    }
    public function actionOptimizedReadXml()
    {

        // echo 'Image Deleted';die();
       /* $files = glob('C:/xampp/htdocs/e-challan-system/backend/web/ALPRData/*.xml');
        
        usort($files, function($a, $b) {
            return filemtime($b) - filemtime($a);
        }); */
        $files = array_diff(scandir('C:/xampp/htdocs/e-challan-system/backend/web/alpr1'), array('.', '..'));
        
        usort($files, function($a, $b) {
            return filemtime('C:/xampp/htdocs/e-challan-system/backend/web/alpr1/'.$b) - filemtime('C:/xampp/htdocs/e-challan-system/backend/web/alpr1/'.$a);
        });
        print_r($files);die();
        $connection = Yii::$app->getDb();
        $command = $connection->createCommand("select latest_time from helmet_violation_latest_time where latest_time_id=1");
        $result = $command->queryAll();
        $latest_time = $result[0]['latest_time'];
        $i=0;
        $arr=[];
        foreach($files as $file)
        {   prin_r($file);die();
            if(date('Y-m-d H:i:s',filemtime($file))>$latest_time)
            {
                $arr[$i++]= $file;
            }else{
                break;
            }
        }
        echo '<pre>';print_r($arr);die();
        $max_date=date('Y-m-d H:i:s',filemtime($arr[0]));
        for($i=0;$i<sizeof($arr);$i++)
        {
            $objDOM = new DOMDocument();
            $objDOM->load($arr[$i]);
            $context_image = $objDOM->getElementsByTagName("ContextImage");
            $plate_image = $objDOM->getElementsByTagName("PlateImage");
            $plate = $objDOM->getElementsByTagName("Plate");
            $date = $objDOM->getElementsByTagName("Date");
            $time = $objDOM->getElementsByTagName("Time");
            $location = $objDOM->getElementsByTagName("SharpName");
            $random = rand();
            $plate_no = '';
            $violation_date = '';
            $violation_time = '';
            $camera_location = '';
            foreach ($plate as $plate)
                $plate_no = $plate->nodeValue;
            foreach ($context_image as $context_image) {
                $vehicle_image = $context_image->nodeValue;
            }
            foreach ($date as $date) {
                $violation_date = $date->nodeValue;
            }
            foreach ($time as $time) {
                $violation_time = $time->nodeValue;
            }
            foreach ($plate_image as $plate_image) {
                $number_pate = $plate_image->nodeValue;
            }
            foreach ($location as $location) {
                $camera_location = $location->nodeValue;
            }
            $violation__formated_date = date('Y-m-d', strtotime($violation_date));
            $datetime = $violation__formated_date . ' ' . $violation_time;
            $vehicle_no_image = Yii::getAlias('@webroot') . "/offence-images/" . $plate_no . '_' . $random . ".png";
            $path_context = Yii::getAlias('@webroot') . "/offence-images/" . $plate_no . '_' . $random . "_context_image.png";
            file_put_contents($path_context, base64_decode($vehicle_image));
            $get_image = Yii::getAlias('@webroot') . "/offence-images/" . $plate_no . '_' . $random . "_context_image.png";
            $client = new Client();
                $options = [
                    'multipart' => [
                        [
                            'name' => 'file',
                            'contents' => Psr7Utils::tryFopen($get_image, 'r'),
                            'filename' => $get_image,
                            'headers'  => [
                                'Content-Type' => '<Content-type header>'
                            ]
                        ]
                    ]
                ];
                $request = new Request('POST', 'http://65.0.166.167:5000/predict');
                $res = $client->sendAsync($request, $options)->wait();
                $data = json_decode($res->getBody());
                $accuracy = $data[3][1] * 100;
                if ($accuracy > 70) {
                    file_put_contents($vehicle_no_image, base64_decode($number_pate));
                    $model = new Challanlistdummy();
                    $model->vehicle_no = $plate_no;
                    $model->violation_type = '6448';
                    $model->date = $datetime;
                    $model->location = $camera_location;
                    $model->vehicle_no_image = $plate_no . '_' . $random . '.png';
                    $model->image_capture = $plate_no . '_' . $random . '_context_image.png';
                    $model->save(false);
                }else{
                    unlink($get_image);
                }
                $command1 = $connection->createCommand("update helmet_violation_latest_time set latest_time='" . $max_date . "'where latest_time_id=1 ");
                $result = $command1->queryAll();
                echo 'data Inserted Successfully';
                
        }
        

    }

    /**
     * Finds the Challanlist model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $slno Slno
     * @return Challanlist the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($slno)
    {
        if (($model = Challanlist::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException(Yii::t('app', 'The requested page does not exist.'));
    }


      public function actionOffencedetails($searchTerm=null)
    {
         if(!$searchTerm)
            $offence=ViolationType::find()->limit(10)->all();
            else
            $offence=ViolationType::find()->where(["like","offence_id",$searchTerm])->limit(10)->all();

            $offencelist=ArrayHelper::map($offence, 'offence_id', 'offence');
            return json_encode($offencelist);
    }


        public function actionDemocheck()
    {
        // Yii::$app->view->params['active'] = 5;
        $model = new Challanlistdummycheck();
        // $searchModel = new ChallanlistSearch();
        $query = Challanlistdummycheck::find()->where(['entry_status'=>'NONE']);
        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [ 'pageSize' => 200 ],

        ]);
        // $dataProvider = $searchModel->search(Yii::$app->request->queryParams,$deactive,$client=true);
        // $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->sort->defaultOrder = ['slno' => SORT_DESC];


        // $red?$active=false:$active=true;


        return $this->render('democheck', [
           
            'dataProvider' => $dataProvider,
            'model'=>$model
        ]);
    }


        public function actionCheckchallan($v_no,$offence_id)
    {
        $model = Challanlistdummycheck::find()->where(['slno' => $v_no])->one();

        // $checkmodel = Challanlist::find()->where(['vehicle_no'=>$model->vehicle_no])->orderBy(['date' => SORT_DESC])->limit(1)->one();


        // print_r($model->date);
        // die()
        // if($checkmodel)
        // {
        //     $diff =strtotime($model->date)-strtotime($checkmodel->date);
        //         $hours= floor($diff/(60*60));
        //         $mins= floor(($diff-($hours*60*60))/60);

        //      // $time_diff=$hours.':'.sprintf("%02d",$mins);
        //          $time_diff=$hours;
        //       // print_r($time_diff);
        //       // die();

        //     if($time_diff >= '24') {
        //        $newmodel = new Challanlist();
        //        $data = $model->attributes;
        //     // print_r($data);
        //     // die();
        //        $newmodel->setAttributes($data);
        //        $newmodel->violation_type =  $offence_id;
        //        if($newmodel->violation_type=='6443')
        //        {
        //         $newmodel->check_for_other_offence=1;
        //        }
        //        $newmodel->save(false);
        //        $model->entry_status = 1;
        //        $model->save(false);
        //        Yii::$app->getSession()->setFlash('success', 'Data Saved Successfully');
                
        //     } else {
        //          $model->entry_status = 5;
        //          $model->save(false);
        //          Yii::$app->getSession()->setFlash('error', 'Can not genetate challan as previous challan is pending');
        //     }
        // }
        // else
        // {
            
            //    $data = $model->attributes;
            // // print_r($data);
            // // die();
              
            //     $newmodel->violation_type =  $offence_id;
            //    if($newmodel->violation_type=='6443')
            //    {
            //     $newmodel->check_for_other_offence=1;
            //    }
            //    $newmodel->save(false);
               $model->entry_status = $offence_id;
               $model->save(false);
               Yii::$app->getSession()->setFlash('success', 'Data Saved Successfully');
        // }

        
        return $this->redirect(['democheck']);

        // $newmodel
    }




}
