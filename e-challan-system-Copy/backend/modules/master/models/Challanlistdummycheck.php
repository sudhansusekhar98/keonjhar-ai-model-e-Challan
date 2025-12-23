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
 * @property string $is_snapshot1_checked
 */

class Challanlistdummycheck extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'challan_list_dummycheck';
    }

    /**
     * {@inheritdoc}
     */
    public $from_date;
    public $to_date;
    public $fff;
    public $offence_vehicle_no;
    public function rules()
    {
        return [
            [['vehicle_no', 'violation_type', 'date', 'location', 'image_capture', 'video', 'price'], 'required'],
            [['date', 'is_snapshot1_checked', 'is_snapshot2_checked', 'is_snapshot3_checked', 'is_snapshot4_checked', 'is_snapshot5_checked', 'is_snapshot6_checked', 'is_snapshot7_checked', 'is_snapshot8_checked', 'is_contextimage_checked','from_date','to_date'], 'safe'],
            [['status', 'payment_status'], 'integer'],
            [['vehicle_no', 'violation_type', 'location', 'image_capture', 'video', 'price', 'challan_no','entry_status'], 'string', 'max' => 255],
            [['snapshots', 'fff','offence_vehicle_no'], 'string'],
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
