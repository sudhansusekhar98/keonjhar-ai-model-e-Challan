<?php

namespace backend\modules\master\controllers;
use yii;
use backend\modules\master\models\HeadOffices;
use backend\modules\master\models\HeadOfficesSearch;
use backend\modules\master\models\TblCities;
use backend\modules\master\models\TblStates;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\web\UploadedFile;

/**
 * HeadOfficesController implements the CRUD actions for HeadOffices model.
 */
class HeadOfficesController extends Controller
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
     * Lists all HeadOffices models.
     * @return mixed
     */
    public function actionIndex()
    {
        Yii::$app->view->params['active']=4;
        $searchModel = new HeadOfficesSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);
        $dataProvider->sort->defaultOrder=['id'=>SORT_DESC];

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
            
        ]);
    }

    /**
     * Displays a single HeadOffices model.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        Yii::$app->view->params['active']=4;
        $model=HeadOffices::find()->where(['id'=> $id])->one();
        $state= TblStates::find()->select('name')->where(['id'=> $model->office_state])->one();
                   //print_r($state->name);  die();
        return $this->render('view', [
            'model' => $this->findModel($id),
            'state'=>$state,
        ]);
    }
    public function actionLists($id){

        // $id = Yii::$app->request->post();
           $countCities = TblCities::find()
                        ->where (['state_id' => $id])
                        ->count();
         $cities = TblCities::find()
                     ->where (['state_id' => $id])
                     ->limit(94)->all();
                     if($id==29){
                        if($countCities > 0){
                            foreach($cities as  $name){
                                echo "<option value='".$name->name."'>".$name->name."</options>";
                            }
                           }
                           else{
                               echo "<option value='Others'>Others</option>";
                           } 
     
                     }
                     else{
                        echo "<option value='Others'>Others</option>";
                    } 
                     
    }

    // public function actionValidatemail(){
    //    $email=yii::$app->request->post('data');
    // //    $email ='www@gmail.com';
    //     $user=HeadOffices::find()->where(['office_email'=>$email])->one();
    //     //print_r($user);die();
    //     if($user!=''){
    //         // print_r($user);die();

    //     return 'true';
    //     }
    //     else{
    //         return 'false';
    //     }
  
    // }

    /**
     * Creates a new HeadOffices model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        Yii::$app->view->params['active']=4;
        $up=2;
        $model = new HeadOffices();
         $model->scenario="create";
        if ($this->request->isPost) {
        if ($model->load($this->request->post()))
            {               
        $imageName = $model->office_name;
         $model->file = UploadedFile::getInstance($model,'office_logo');
         $model->file->saveAs('uploads/'.$imageName.'.'.$model->file->extension);
         $model->office_logo = $imageName.'.'.$model->file->extension;
         if($model->validate() == true){
          $model->save();
            Yii::$app->getSession()->setFlash('success', 'Data Saved successfully');
            return $this->redirect(['index']);
                }
                else{
                    $error = $model->getErrors();
                 }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
            'up'=>$up,
        ]);
        

    }

    /**
     * Updates an existing HeadOffices model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        Yii::$app->view->params['active']=4;
        $up=1;
        $model = $this->findModel($id);
        $oldmodel =  $this->findModel($id);
        if ($this->request->isPost && $model->load($this->request->post())) {
            $model->office_logo = UploadedFile::getInstance($model,'office_logo');    
        if($model->office_logo!='')
        {
            $imageName = $model->office_name;
            $model->file = UploadedFile::getInstance($model,'office_logo');
            $model->file->saveAs('uploads/'.$imageName.'.'.$model->file->extension);
            $model->office_logo = $imageName.'.'.$model->file->extension;
        }
        else{
            $model->office_logo = $oldmodel->office_logo;
        }
        if($model->validate() == true){
            $model->save();
            Yii::$app->getSession()->setFlash('success', 'Data Update successfully');
            return $this->redirect(['index']);
        }
        else{
            $error = $model->getErrors();
            }
        }
        
       return $this->render('update', [
            'model' => $model,
            'up'=>$up,
        ]);
    }

    /**
     * Deletes an existing HeadOffices model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {   
        $this->findModel($id)->delete();
        Yii::$app->getSession()->setFlash('success', 'Data Deleted successfully');

        return $this->redirect(['index']);
    }

    /**
     * Finds the HeadOffices model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * 
     * @return HeadOffices the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = HeadOffices::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
