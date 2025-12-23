<?php

namespace backend\modules\master\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\master\models\Challanlist;

/**
 * ChallanlistSearch represents the model behind the search form of `app\models\Challanlist`.
 */
class ChallanlistSearch extends Challanlist
{
    /**
     * {@inheritdoc}
     */
    public $to_date;
    public function rules()
    {
        return [
            [['slno'], 'integer'],
            [['vehicle_no', 'violation_type', 'date','to_date', 'location', 'image_capture', 'video', 'price','payment_status','vehicle_no_image'], 'safe'],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function scenarios()
    {
        // bypass scenarios() implementation in the parent class
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     *
     * @param array $params
     *
     * @return ActiveDataProvider
     */
    public function search($params, $redlight = null, $helmet = null,$triple = null, $wrongway = null, $created = null, $rejected = null,$redlight_violation = null)
    {
        if ($helmet == true) {
            $query = Challanlist::find()->where(['violation_type' => '6448'])->andWhere(['status' => '0'])->andWhere(['between', 'date', '2024-10-26 00:00:00', '2024-10-26 23:59:59']);
        } else if ($triple == true) {
            $query = Challanlist::find()->where(['violation_type' => '6447'])->andWhere(['status' => '0'])->andWhere(['between', 'date', '2024-10-26 00:00:00', '2024-10-26 23:59:59']);
        } else if ($wrongway == true) {
            $query = Challanlist::find()->where(['violation_type' => '6443'])->andWhere(['status' => '0']);
            // $query = Challanlist::find()->where(['chec_for_other_offence' => '1']);
        } 
        else if ($created == true) {
            $query = Challanlist::find()->where(['status' => '1'])->andWhere(['between', 'date', '2024-10-26 00:00:00', '2024-10-26 23:59:59']);
        } else if ($rejected == true) {
            $query = Challanlist::find()->Where(['status' => '2'])->andWhere(['between', 'date', '2024-10-26 00:00:00', '2024-10-26 23:59:59']);
        } else if($redlight_violation == true) {
            $query = Challanlist::find()->where(['violation_type' => '6439'])->andWhere(['status' => '0']);
        } else {
               $query = Challanlist::find()->where(['status' => '0']);
        }



        // add conditions that should always apply here

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
        ]);

        $this->load($params);

        if (!$this->validate()) {
            // uncomment the following line if you do not want to return any records when validation fails
            // $query->where('0=1');
            return $dataProvider;
        }

        // grid filtering conditions
        $query->andFilterWhere([
            'slno' => $this->slno,
            //'date' => $this->date,
        ]);
         $query->andFilterWhere(['between', 'date',$this->date,$this->to_date]);

        $query->andFilterWhere(['like', 'vehicle_no', $this->vehicle_no])
            // ->andFilterWhere(['like', 'violation_type', '6448'])
            ->andFilterWhere(['like', 'location', $this->location])
            ->andFilterWhere(['like', 'image_capture', $this->image_capture])
            ->andFilterWhere(['like', 'video', $this->video])
            ->andFilterWhere(['like', 'price', $this->price]);

        return $dataProvider;
    }
}
