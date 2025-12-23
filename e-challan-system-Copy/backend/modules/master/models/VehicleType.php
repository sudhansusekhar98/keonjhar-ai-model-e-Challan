<?php

namespace backend\modules\master\models;

use Yii;

/**
 * This is the model class for table "vehicle_type".
 *
 * @property int $id
 * @property string $vehicle_type
 * @property string $created_at
 * @property string $updated_at
 */
class VehicleType extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'vehicle_type';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['vehicle_type'], 'required'],
            [['created_at', 'updated_at'], 'safe'],
            [['vehicle_type'], 'string', 'max' => 256],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'vehicle_type' => 'Vehicle Type',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}
