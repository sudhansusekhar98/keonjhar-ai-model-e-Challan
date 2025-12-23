<?php

namespace backend\modules\master\models;

use Yii;

/**
 * This is the model class for table "challan_list".
 *
 * @property int $slno
 * @property string $vehicle_no
 * @property string $violation_type
 * @property string $date
 * @property string $location
 * @property string $image_capture
 * @property string $video
 * @property string $price
 * @property int $status
 * @property int $payment_status
 */
class ChallanList extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public $to_date;
    public static function tableName()
    {
        return 'challan_list';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['vehicle_no', 'violation_type', 'location', 'image_capture', 'video', 'price','to_date'], 'required'],
            [['date'], 'required','message' => 'From Date cannot be blank.'],
            [['date', 'is_snapshot1_checked', 'is_snapshot2_checked', 'is_snapshot3_checked', 'is_snapshot4_checked', 'is_snapshot5_checked', 'is_snapshot6_checked', 'is_snapshot7_checked', 'is_snapshot8_checked', 'is_contextimage_checked','violation_type','price','challan_verified_status','transaction_no','check_for_other_offence','to_date'], 'safe'],
            [['status','payment_status'], 'integer'],
            [['vehicle_no', 'location', 'image_capture', 'video','challan_no','vehicle_no_image'], 'string', 'max' => 255],
            [['reason'],'string'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'slno' => 'Slno',
            'vehicle_no' => 'Vehicle No',
            'violation_type' => 'Violation Type',
            'date' => 'Date',
            'location' => 'Location',
            'image_capture' => 'Image Capture',
            'video' => 'Video',
            'price' => 'Price',
            'status' => 'Status',
        ];
    }
}
