<?php

namespace backend\modules\master\models;

use Yii;

/**
 * This is the model class for table "user_details".
 *
 * @property int $id
 * @property int|null $user_id
 * @property string|null $first_name
 * @property string|null $middle_name
 * @property string|null $last_name
 * @property string|null $email
 * @property int|null $contact_no
 * @property string|null $designation
 * @property string|null $photo
 * @property string|null $dob
 * @property string|null $head_office
 * @property string|null $unique_id
 * @property int $status
 * @property string $created_at
 * @property string $updated_at
 */
class UserDetails extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'user_details';
    }

    public $password;
    public $confirm_password;

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['status','contact_no','email','first_name', 'last_name', 'designation', 'unique_id','head_office','assigned_role'], 'required'],
            [['user_id', 'contact_no', 'status'], 'integer'],
            [['head_office','address','photo','assigned_role'], 'string'],
            [['created_at', 'updated_at'], 'safe'],
            [['first_name', 'middle_name', 'last_name', 'designation', 'unique_id'], 'string', 'max' => 256],
            [['password','confirm_password'], 'required',  'on'=>'create'],
            [['contact_no'], 'string', 'max' => 10],
            ['photo', 'file', 'extensions' => ['png', 'jpg', 'gif'], 'maxSize' => 1024 * 1024 * 2],
            [['contact_no'], 'string','min'=>10, 'max' => 10],
            // [['password','confirm_password','current_password'],'safe'],
            [['contact_no'], 'match' ,'pattern'=>'/^\d{10}$/', 'message'=> 'Contact No should contain 10 digit and only numeric'],

            [['unique_id'], 'match' ,'pattern'=>'/^[0-9]+$/u', 'message'=> 'Unique Id Can Contain only numeric characters.'],

            [['confirm_password'], 'required', 'when' => function($model) {
                return $model->password ;
            },'whenClient' => "function (attribute, value) {
                return $('#userdetails-password').val() ;
            }"],
            [['email'], 'email'],
            ['confirm_password','compare','compareAttribute'=>'password','operator'=>'==','message'=>'*password don\'t match'], 
            ['email', 'unique', 'targetClass' => '\common\models\User','on'=>'create', 'message' => 'This email address has already been taken.'],
            ['email', 'unique', 'message' => 'This email address has already been taken.'],

            ['contact_no', 'unique', 'targetClass' => '\backend\modules\master\models\UserDetails','on'=>'create', 'message' => 'This number has already been taken.'],
            ['contact_no', 'unique', 'message' => 'This number has already been taken.'],

            ['unique_id', 'unique', 'targetClass' => '\backend\modules\master\models\UserDetails','on'=>'create', 'message' => 'This id has already been taken.'],
            ['unique_id', 'unique', 'message' => 'This id has already been taken.'],
            [['dob'], 'compare' ,'compareValue'=>date("Y-m-d"),'operator'=>'<=', 'message'=> 'DOB must be equal/smaller than todays date'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'user_id' => 'User ID',
            'first_name' => 'First Name',
            'middle_name' => 'Middle Name',
            'last_name' => 'Last Name',
            'email' => 'Email',
            'contact_no' => 'Contact No',
            'designation' => 'Designation',
            'photo' => 'Photo',
            'dob' => 'Dob',
            'head_office' => 'Head Office',
            'unique_id' => 'Unique ID',
            'status' => 'Status',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}
