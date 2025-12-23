<?php

namespace backend\controllers;

use common\models\LoginForm;
use Yii;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use backend\models\PasswordResetRequestForm;
use backend\modules\master\models\HeadOffices;
use backend\modules\master\models\ChallanList;
use backend\models\ResetPasswordForm;
use backend\modules\master\models\UserDetails;


/**
 * Site controller
 */
class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'rules' => [
                    [
                        'actions' => ['login', 'error','request-password-reset','reset-password','profile'],
                        'allow' => true,
                    ],
                    [
                        'actions' => ['logout', 'index'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex()
    {
        Yii::$app->view->params['active']=0;



        $date=date('n',time());
        $daily = date('w',time());
        for($i=6,$j=date('Y-m-d');$i>=0;$i--)
        {
            $j = date("Y-m-d", strtotime(-$i .'days'));
          $challan_verified = ChallanList::find()->where(['date(date)'=>$j])->andWhere(['status'=>1])->asArray()->count();
          $verified_count[] = $challan_verified;

          $challan_rejected = ChallanList::find()->where(['date(date)'=>$j])->andWhere(['status'=>2])->asArray()->count();
          $rejected_count[] = $challan_rejected;
 
          $challan = ChallanList::find()->where(['date(date)'=>$j])->asArray()->count();
          $challan_ct[] = $challan;
        }  
   

       if(date('n')<12)
            {
                for($i=$date+1;$i<13;$i++)
                {
                $client_graph=HeadOffices::find()->where(['year(created_at)'=>date('Y', time())-1,'month(created_at)'=>$i])->asArray()->count();
                $clientcount[]=$client_graph;

                $challan_approved_list = ChallanList::find()->where(['year(date)'=>date('Y', time())-1,'month(date)'=>$i])->andWhere(['status'=>1])->asArray()->count();
                $challan_approved_count[] = $challan_approved_list;

                $challan_rejected_list = ChallanList::find()->where(['year(date)'=>date('Y', time())-1,'month(date)'=>$i])->andWhere(['status'=>2])->asArray()->count();
                $challan_rejected_count[] = $challan_rejected_list;


                $challan_list = ChallanList::find()->where(['year(date)'=>date('Y', time())-1,'month(date)'=>$i])->asArray()->count();
                $challan_count[] = $challan_list;


                }
                for($i=1;$i<=$date;$i++)
                {
                    $client_graph=HeadOffices::find()->where(['year(created_at)'=>date('Y', time()),'month(created_at)'=>$i])->asArray()->count();
                    $clientcount[]=$client_graph;

                    $challan_approved_list = ChallanList::find()->where(['year(date)'=>date('Y', time()),'month(date)'=>$i])->andWhere(['status'=>1])->asArray()->count();
                    $challan_approved_count[] = $challan_approved_list;

                    $challan_rejected_list = ChallanList::find()->where(['year(date)'=>date('Y', time()),'month(date)'=>$i])->andWhere(['status'=>2])->asArray()->count();
                    $challan_rejected_count[] = $challan_rejected_list;


                    $challan_list = ChallanList::find()->where(['year(date)'=>date('Y', time()),'month(date)'=>$i])->asArray()->count();
                    $challan_count[] = $challan_list;
                }


            }
        else
        {
            for($i=$date-11;$i<13;$i++)
            {
                $client_graph=HeadOffices::find()->where(['year(created_at)'=>date('Y', time()),'month(created_at)'=>$i])->asArray()->count();
                $clientcount[]=$client_graph;

                $challan_approved_list = ChallanList::find()->where(['year(date)'=>date('Y', time()),'month(date)'=>$i])->andWhere(['status'=>1])->asArray()->count();
                $challan_approved_count[] = $challan_approved_list;

                $challan_rejected_list = ChallanList::find()->where(['year(date)'=>date('Y', time()),'month(date)'=>$i])->andWhere(['status'=>2])->asArray()->count();
                $challan_rejected_count[] = $challan_rejected_list;


                $challan_list = ChallanList::find()->where(['year(date)'=>date('Y', time()),'month(date)'=>$i])->asArray()->count();
                $challan_count[] = $challan_list;
            }
        }


                $challan_approved_list_all = ChallanList::find()->where(['status'=>1])->asArray()->count();
                // $challan_approved_count_all[] = $challan_approved_list_all;

                $challan_rejected_list_all = ChallanList::find()->where(['status'=>2])->asArray()->count();
                // $challan_rejected_count_all[] = $challan_rejected_list_all;

                $challan_list_all = ChallanList::find()->asArray()->count();
               
                $unpaid_sum = ChallanList::find()->where(['status'=>1])->andWhere(['payment_status'=>0])->all();
                $total_sum = ChallanList::find()->where(['status'=>1])->all();
                $rejected_sum = ChallanList::find()->where(['status'=>2])->all();
                $paid_sum = ChallanList::find()->where(['status'=>1])->andWhere(['payment_status'=>1])->all();

//                 $paid_amt = 0;
// $unpaid_amt = 0;
// $total_amt = 0;
// $rejected_amt = 0; 
//                 foreach ($paid_sum as $key => $value) {
//                     $paid_amt = $paid_amt + $value->price;    // code...
//                 }
//                 foreach ($unpaid_sum as $key => $val) {
//                     $unpaid_amt = $unpaid_amt + $val->price;
//                 }
//                 foreach ($total_sum as $key => $total) {
//                     $total_amt = $total_amt + $total->price;
//                     // code...
//                 }
//                 foreach ($rejected_sum as $key => $i) {
//                     $rejected_amt = $rejected_amt + $i->price;
//                     // code...
//                 }

//                 $amount_details = array(
//                 strval($total_amt),strval($paid_amt),strval($unpaid_amt),strval($rejected_amt));


        return $this->render('index',[
             'clientcount'=>json_encode($clientcount),
             'challan_approved_list'=>json_encode($challan_approved_count),
             'challan_rejected_list'=>json_encode($challan_rejected_count),
             'challan_count'=>json_encode($challan_count),
             'challan_approved_count_all'=>$challan_approved_list_all,
             'challan_rejected_count_all'=>$challan_rejected_list_all,
             'challan_count_all'=>$challan_list_all,
             'challan_ct'=>json_encode($challan_ct),
             'rejected_count'=>json_encode($rejected_count),
             'verified_count'=>json_encode($verified_count),
             // 'amount_details'=>json_encode($amount_details),

        ]);
    }

    /**
     * Login action.
     *
     * @return string|Response
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'login-main';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login() ) {
            return $this->goBack();
        }
        // $model->username = '';
        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    public function actionProfile()
    {
        $check_id = Yii::$app->user->identity->id;

        $model = UserDetails::find()->where(['user_id'=>$check_id])->one();
        // print_r('');
        // die();

        return $this->render('profile', [
            'model' => $model,
        ]);
    }


     public function actionResetPassword($token)
    {
        $this->layout= 'login-main';
        try {
            $model = new ResetPasswordForm($token);
        } catch (InvalidArgumentException $e) {
            throw new BadRequestHttpException($e->getMessage());
        }

        if ($model->load(Yii::$app->request->post()) && $model->validate() && $model->resetPassword()) {

            Yii::$app->user->logout();
            Yii::$app->getSession()->setFlash('success', 'Password Reset Successful.');
            return $this->goHome();
        }
        
        return $this->render('resetPassword', [
            'model' => $model,
        ]);
    }

     public function actionRequestPasswordReset()
    {

        // print_r('ee');
        //     die();
        $this->layout='login-main';
        $model = new PasswordResetRequestForm();
        if ($model->load(Yii::$app->request->post()) && $model->validate()) {
            if ($model->sendEmail()) {

                Yii::$app->getSession()->setFlash('success', 'Mail send Successfully.');
                return $this->goHome();
            }
        }
        return $this->render('requestPasswordResetToken', [
            'model' => $model,
        ]);
    }




}
