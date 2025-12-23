<?php

namespace backend\modules\master\models;

use Yii;

/**
 * This is the model class for table "violation_type".
 *
 * @property int $vid
 * @property string $offence
 * @property int $offence_id
 */
class ViolationType extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'violation_type';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['offence', 'offence_id','offence_price'], 'required'],

            [['offence_price'], 'number'],
            [['offence_price'], 'match', 'pattern' =>'/^(0|[1-9]\d*)?(\.\d+)?(?<=\d)$/'],

            [['offence_id'], 'integer'],
            ['offence_id', 'unique','message'=>'This offence id has already exit'],
            
            [['offence'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'vid' => 'Vid',
            'offence' => 'Offence',
            'offence_id' => 'Offence ID',
        ];
    }
}
