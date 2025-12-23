<?php

namespace backend\modules\master\models;

use Yii;

/**
 * This is the model class for table "offence_type".
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $application_section
 * @property string|null $offence_type
 * @property float|null $offence_price
 * @property string $created_at
 * @property string $updated_at
 */
class OffenceType extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'offence_type';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['offence_price'], 'number'],
            [['offence_price'], 'match', 'pattern' =>'/^(0|[1-9]\d*)?(\.\d+)?(?<=\d)$/'],
            [['created_at', 'updated_at'], 'safe'],
            ['name', 'unique','message'=>'This offence name has already exit'],
            

            [['name', 'application_section', 'offence_type'], 'string', 'max' => 256],
            [['name', 'application_section', 'offence_type','offence_price'],'required'],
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
            'application_section' => 'Application Section',
            'offence_type' => 'Offence Type',
            'offence_price' => 'Offence Price',
            'created_at' => 'Created At',
            'updated_at' => 'Updated At',
        ];
    }
}
