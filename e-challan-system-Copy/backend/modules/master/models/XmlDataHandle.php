<?php

namespace backend\modules\master\models;

use Yii;

/**
 * This is the model class for table "xml_data_handle".
 *
 * @property int $id
 * @property string $count
 * @property string $created_at
 */
class XmlDataHandle extends \yii\db\ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return 'xml_data_handle';
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['count'], 'required'],
            [['created_at'], 'safe'],
            [['count'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id' => 'ID',
            'count' => 'Count',
            'created_at' => 'Created At',
        ];
    }
}
