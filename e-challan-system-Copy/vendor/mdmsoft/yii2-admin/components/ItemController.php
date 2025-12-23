<?php

namespace mdm\admin\components;

use Yii;
use mdm\admin\models\AuthItem;
use mdm\admin\models\searchs\AuthItem as AuthItemSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\base\NotSupportedException;
use yii\filters\VerbFilter;
use yii\rbac\Item;
use mdm\admin\models\AuthItemChild;
use backend\modules\master\models\UserDetails;
use backend\models\AuthAssignment;


/**
 * AuthItemController implements the CRUD actions for AuthItem model.
 *
 * @property integer $type
 * @property array $labels
 * 
 * @author Misbahul D Munir <misbahuldmunir@gmail.com>
 * @since 1.0
 */
class ItemController extends Controller
{

    /**
     * @inheritdoc
     */
    public function behaviors()
    {
        return [
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'delete' => ['post'],
                    'assign' => ['post'],
                    'remove' => ['post'],
                ],
            ],
        ];
    }

    /**
     * Lists all AuthItem models.
     * @return mixed
     */
    public function actionIndex()
    {
        Yii::$app->view->params['active']=2;
        $searchModel = new AuthItemSearch(['type' => $this->type]);
        $dataProvider = $searchModel->search(Yii::$app->request->getQueryParams());
        // print_r($dataProvider->getModels());
        // die();
        // $dataProvider->sort->defaultOrder = ['createdAt' => SORT_DESC];
        return $this->render('index', [
            'dataProvider' => $dataProvider,
            'searchModel' => $searchModel,
        ]);
    }

    /**
     * Displays a single AuthItem model.
     * @param  string $id
     * @return mixed
     */
    public function actionView($id)
    {
        Yii::$app->view->params['active']=2;
        $model = $this->findModel($id);

        $authchild=AuthItemChild::find()->select(['child'])->where(['parent'=>$id])->andWhere(['user_fixed'=>0])->column();
        return $this->render('view', ['model' => $model,'authchild'=>$authchild]);
    }

    /**
     * Creates a new AuthItem model.
     * If creation is successful, the browser will be redirected to the 'view' page.
     * @return mixed
     */
    public function actionCreate()
    {
        Yii::$app->view->params['active']=2;
        $model = new AuthItem(null);
        $model->type = $this->type;
        if ($model->load(Yii::$app->getRequest()->post()) && $model->save()) {
            Yii::$app->getSession()->setFlash('success', 'Role Created Successfully');
            return $this->redirect(['index']);
        } else {
            return $this->render('create', ['model' => $model,'update'=>'add']);
        }
    }

    /**
     * Updates an existing AuthItem model.
     * If update is successful, the browser will be redirected to the 'view' page.
     * @param  string $id
     * @return mixed
     */
    public function actionUpdate($id)
    {
        Yii::$app->view->params['active']=2;
        $model = $this->findModel($id);
        $oldmodel = $this->findModel($id);
        if ($model->load(Yii::$app->getRequest()->post()) && $model->save()) {

            $users = UserDetails::find()->where(['assigned_role'=>$oldmodel->name])->all();

            $auth_assignment = AuthAssignment::find()->where(['item_name'=>$oldmodel->name])->all();
            $authchild = AuthItemChild::find()->where(['parent'=>$oldmodel->name])->all();
            if($users)
            {
            //     print_r($users);
            // die();
                foreach($users as $user)
                {

                    $user->assigned_role = $model->name;
                    $user->save(false);
                }
            }
            if($auth_assignment)
            {
                foreach($auth_assignment as $auth)
                {
                    $auth->item_name = $model->name;
                    $auth->save(false);
                }
            }
            if($authchild)
            {
                foreach($authchild as $child)
                {
                    $child->parent = $model->name;
                    $child->save(false);
                }
            }
            Yii::$app->getSession()->setFlash('success', 'Role Updated Successfully');
            return $this->redirect(['index']);
        }

        return $this->render('update', ['model' => $model]);
    }

    /**
     * Deletes an existing AuthItem model.
     * If deletion is successful, the browser will be redirected to the 'index' page.
     * @param  string $id
     * @return mixed
     */
    public function actionDelete($id)
    {
        $model = $this->findModel($id);
        

        $users = UserDetails::find()->where(['assigned_role'=>$model->name])->all();
        if($users)
        {
            Yii::$app->getSession()->setFlash('error', 'Role assigned to users,Can not delete');
            return $this->redirect(['index']);
        }
        else
        {
            Configs::authManager()->remove($model->item);
            Helper::invalidate();
            Yii::$app->getSession()->setFlash('success', 'Role Deleted Successfully');
            return $this->redirect(['index']);
        }

        
    }

    /**
     * Assign items
     * @param string $id
     * @return array
     */
     public function actionAssign($id)
    {
        $items = Yii::$app->getRequest()->post('role');
        // $success = $model->removeChildren($items);
        AuthItemChild::deleteAll(['parent'=>$id,'managed'=>1,'user_fixed'=>0]);
        $model = $this->findModel($id);
        $success = $model->addChildren($items);
        Yii::$app->getResponse()->format = 'json';
        return $this->redirect(Yii::$app->request->referrer);
        return array_merge($model->getItems(), ['success' => $success]);
    }
    public function actionAssigndemo($id)
    {
        $items = Yii::$app->getRequest()->post('items',[]);
        $model = $this->findModel($id);
        $success = $model->addChildrendemo($items);
        Yii::$app->getResponse()->format = 'json';
        return array_merge($model->getItems(), ['success' => $success]);
    }
    /**
     * Assign items
     * @param string $id
     * @return array
     */
    public function actionGetUsers($id)
    {
        $page = Yii::$app->getRequest()->get('page', 0);
        $model = $this->findModel($id);
        Yii::$app->getResponse()->format = 'json';

        return array_merge($model->getUsers($page));
    }

    /**
     * Assign or remove items
     * @param string $id
     * @return array
     */
    public function actionRemove($id)
    {
        $items = Yii::$app->getRequest()->post('items', []);
        $model = $this->findModel($id);
        $success = $model->removeChildren($items);
        Yii::$app->getResponse()->format = 'json';

        return array_merge($model->getItems(), ['success' => $success]);
    }

    /**
     * @inheritdoc
     */
    public function getViewPath()
    {
        return $this->module->getViewPath() . DIRECTORY_SEPARATOR . 'item';
    }

    /**
     * Label use in view
     * @throws NotSupportedException
     */
    public function labels()
    {
        throw new NotSupportedException(get_class($this) . ' does not support labels().');
    }

    /**
     * Type of Auth Item.
     * @return integer
     */
    public function getType()
    {
        
    }

    /**
     * Finds the AuthItem model based on its primary key value.
     * If the model is not found, a 404 HTTP exception will be thrown.
     * @param string $id
     * @return AuthItem the loaded model
     * @throws NotFoundHttpException if the model cannot be found
     */
    protected function findModel($id)
    {
        $auth = Configs::authManager();
        $item = $this->type === Item::TYPE_ROLE ? $auth->getRole($id) : $auth->getPermission($id);
        if ($item) {
            return new AuthItem($item);
        } else {
            throw new NotFoundHttpException('The requested page does not exist.');
        }
    }
}
