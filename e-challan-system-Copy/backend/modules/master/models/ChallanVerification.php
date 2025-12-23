<?php

namespace backend\modules\master\models;

use Yii;

/**
 * This is the model class for table "challan_verification".
 *
 * @property int $id
 * @property string $name
 * @property string $phone_no
 * @property string $email
 * @property string $pincode
 * @property string $address
 * @property string $vehicle_no
 */
class ChallanVerification extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'challan_verification';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'phone_no', 'email', 'pincode', 'address', 'vehicle_no'], 'required'],
            [['name', 'vehicle_no'], 'string', 'max' => 255],
            [['phone_no'], 'string', 'max' => 12],
            [['email', 'address'], 'string', 'max' => 200],
            [['pincode'], 'string', 'max' => 20],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'name' => 'Name',
            'phone_no' => 'Phone No',
            'email' => 'Email',
            'pincode' => 'Pincode',
            'address' => 'Address',
            'vehicle_no' => 'Vehicle No',
        ];
    }
}
