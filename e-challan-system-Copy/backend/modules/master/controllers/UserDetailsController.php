<?php

namespace backend\modules\master\controllers;

use backend\modules\master\models\UserDetails;
use backend\modules\master\models\UserDetailsSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use Yii;
use yii\helpers\Html;
use yii\helpers\Url;
use common\models\User;
use yii\web\UploadedFile;
use yii\data\ActiveDataProvider;
use backend\models\AuthItem;
use backend\models\AuthAssignment;
use yii\helpers\ArrayHelper;

// use Mpdf\Mpdf;

/**
 * UserDetailsController implements the CRUD actions for UserDetails model.
 */
class UserDetailsController extends Controller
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
     * Lists all UserDetails models.
     * @return mixed
     */
    public function actionIndex()
    {
        Yii::$app->view->params['active']=1;
        $check_id = Yii::$app->user->identity->id;
        $searchModel = new UserDetailsSearch();
        $dataProvider = $searchModel->search($this->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    /**
     * Displays a single UserDetails model.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionView($id)
    {
        Yii::$app->view->params['active']=1;
        return $this->render('view', [
            'model' => $this->findModel($id),
        ]);
    }

    /**
     * Creates a new UserDetails model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        Yii::$app->view->params['active']=1;
        $model = new UserDetails(['scenario' => 'create']);
        $userind = new User();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {


           
            if($model->save()){
                $model->photo = UploadedFile::getInstance($model, 'photo');
                if($model->photo){
                $nameimage=(new \DateTime())->format('u');
                $model->photo->saveAs('user-uploads/' .$nameimage.'.'.$model->photo->extension);
                $model->photo=$nameimage. '.' . $model->photo->extension;
                }    
                $data = Yii::$app->request->post('UserDetails');
                if($data['middle_name']!='')
                  $userind->username = $data['first_name'].' '.$data['middle_name'].' '.$data['last_name'];
                else
                   $userind->username = $data['first_name'].' '.$data['last_name']; 
                $userind->email = $data['email'];
                $userind->setPassword($data['password']);
                $userind->generateAuthKey();
                $userind->generateEmailVerificationToken();
                if($model->status==1)
                   $userind->status =10;
                else
                   $userind->status =0;  
                $userind->save(false);
                $model->user_id=$userind->id;
                $model->save(false);
                if($model->assigned_role!='')
                {
                    $assignment = new AuthAssignment;
                    $assignment->item_name =  $model->assigned_role;
                    $assignment->user_id =$userind->id ;
                    $assignment->save(false); 
                }
                Yii::$app->getSession()->setFlash('success', 'User Created Successfully');
                return $this->redirect(['index']);
            }

            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    /**
     * Updates an existing UserDetails model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionUpdate($id)
    {
        Yii::$app->view->params['active']=1;
        $model = $this->findModel($id);
        
        $oldphoto=$model->photo;
        if ($this->request->isPost && $model->load($this->request->post())) {


            
           if($model->save()){        

                $model->photo = UploadedFile::getInstance($model, 'photo');
                if($model->photo){
                $nameimage=(new \DateTime())->format('u');
                $model->photo->saveAs('user-uploads/' .$nameimage.'.'.$model->photo->extension);
                $model->photo=$nameimage. '.' . $model->photo->extension;
                $model->save();
                }else{
                    $model->photo=$oldphoto;
                    $model->save(false);   
                }     
                $data = Yii::$app->request->post('UserDetails');

                $user=User::find()->where(['id'=>$model->user_id])->one();
                // print_r($user);
                // die();
                if($data['middle_name']!='')
                  $user->username = $data['first_name'].' '.$data['middle_name'].' '.$data['last_name'];
                else
                   $user->username = $data['first_name'].' '.$data['last_name']; 
                $user->email = $data['email'];
                // if($data['password']){
                // $user->setPassword($data['password']);
                $user->generateAuthKey();
                $user->generateEmailVerificationToken();
                // }
                 if($model->status==1)
                   $user->status =10;
                else
                   $user->status =0;  
                $user->save(false);


                if($model->assigned_role!='')
                { 
                    $assign = AuthAssignment::find()->where(['user_id'=>$user->id])->one();
                    if($assign!='')
                    {
                         $assign->delete();
                    }
                    $assignment = new AuthAssignment;
                    $assignment->item_name = $model->assigned_role;
                    $assignment->user_id =$user->id ;
                    $assignment->save(false); 
                }
                // $model->user_id=$user->id;
                // $model->save();
                Yii::$app->getSession()->setFlash('success', 'User Updated Successfully');
                return $this->redirect(['index']);
                }
             // } 
             // else
             // {
             //    print_r($model->errors);
             //    die();
             // }  
            
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    /**
     * Deletes an existing UserDetails model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param int $id ID
     * @return mixed
     * @throws NotFoundHttpException if the model cannot be found
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        $check_id = Yii::$app->user->identity->id;

        $user_type = AuthAssignment::find()->where(['user_id'=>$model->user_id])->one();
        if($user_type->item_name == 'Admin')
        {
            Yii::$app->getSession()->setFlash('success', 'Can Not Delete A Admin User');
            return $this->redirect(['index']);
        }
        else
        {
            $user=User::find()->where(['id'=>$model->user_id])->one();
            $user->delete();
            $this->findModel($id)->delete();
            $user_type->delete();


            Yii::$app->getSession()->setFlash('success', 'User Deleted Successfully');
            return $this->redirect(['index']);
        }


        
    }

    /**
     * Finds the UserDetails model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param int $id ID
     * @return UserDetails the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        if (($model = UserDetails::findOne($id)) !== null) {
            return $model;
        }

        throw new NotFoundHttpException('The requested page does not exist.');
    }
}
