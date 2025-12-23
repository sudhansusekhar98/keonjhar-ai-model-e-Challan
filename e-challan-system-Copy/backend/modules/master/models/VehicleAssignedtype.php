<?php

namespace backend\modules\master\models;

use Yii;

/**
 * This is the model class for table "vehicle_assignedtype".
 *
 * @property int $id
 * @property string $vehicle_no
 * @property int $vehicle_type_id
 * @property string $created_at
 */
class VehicleAssignedtype extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'vehicle_assignedtype';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['vehicle_no', 'vehicle_type_id'], 'required'],
            [['vehicle_type_id'], 'integer'],
            [['created_at'], 'safe'],
            [['vehicle_no'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'vehicle_no' => 'Vehicle No',
            'vehicle_type_id' => 'Vehicle Type',
            'created_at' => 'Created At',
        ];
    }
}
