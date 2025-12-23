<?php

namespace backend\modules\master\models;

use Yii;
use backend\modules\master\models\HeadOffices;

/**
 * This is the model class for table "head_offices".
 *
 * @property int $id
 * @property string|null $office_name
 * @property int|null $contact_no
 * @property string|null $office_email
 * @property int|null $office_fax
 * @property string|null $office_city
 * @property string|null $office_state
 * @property string|null $office_logo
 * @property string|null $office_address
 * @property int|null $due_days
 * @property string|null $office_abbreviation
 * @property string $created_at
 * @property string $updated_at
 */
class HeadOffices extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public $file;
   // public $message;
    public static function tableName()
    {
        return 'head_offices';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['contact_no','office_fax', 'due_days'], 'required'],

            [[ 'due_days'], 'integer'],
            [['due_days'], 'match', 'pattern' => '/^[0-9]+$/u'],
            
            [['office_logo', 'office_address'],'required','on'=>'create'],
            [['office_logo', 'office_address'], 'string'],

            [['office_logo'],'image','extensions' => 'jpg, gif, png'],

            [['contact_no'],'string','min'=>10,'max'=>10],
            [['contact_no'], 'match', 'pattern' => '/^[0-9]+$/u'],

            [['office_fax'],'string','min'=>10,'max'=>10],
            [['office_fax'], 'match', 'pattern' => '/^[0-9]+$/u'],
  
            // [['file'],'file'],
            [['office_name', 'office_email','office_state', 'office_city', 'office_abbreviation'], 'string', 'max' => 256],
            [['office_name', 'office_email','office_city','office_state', 'office_abbreviation'], 'required'],

            ['office_name', 'unique','message'=>'This office name has already exit'],
            [['office_name'], 'match', 'pattern' => '/^[A-Za-z ._]+$/'],

           // ['office_email', 'match', 'pattern' => '/^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/'],
            ['office_email','email'],
            ['office_email', 'unique','message'=>'This email has already exit'],



        ];
    }
        // public function scenarios() {
        //     $scenarios = parent::scenarios();
        //     $scenarios['create'] = ['office_name','contact_no','office_email','office_fax','office_state','office_city','due_days','office_abbreviation','office_address','office_logo'];//Scenario Values Only Accepted
        // return $scenarios;
        // }
    

    /**
     * {@inheritdoc}
     */
   
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'sl_no'=>'sl_no',
            'office_name' => 'Office Name',
            'contact_no' => 'Contact No',
            'office_email' => 'Office Email',
            'office_fax' => 'Office Fax',
            'office_state' => 'Office state',
            'office_city' => 'Office city',
            'office_logo' => 'Office Logo',
            'office_address' => 'Office Address',
            'due_days' => 'Due Days',
            'office_abbreviation' => 'Office Abbreviation',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}
