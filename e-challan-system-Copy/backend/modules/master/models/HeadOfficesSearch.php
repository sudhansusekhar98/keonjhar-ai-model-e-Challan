<?php

namespace backend\modules\master\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\master\models\HeadOffices;

/**
 * HeadOfficesSearch represents the model behind the search form of `backend\modules\masters\models\HeadOffices`.
 */
class HeadOfficesSearch extends HeadOffices
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id', 'contact_no', 'office_fax', 'due_days'], 'integer'],
            [['office_name', 'office_email', 'office_city', 'office_state', 'office_logo', 'office_address', 'office_abbreviation', 'created_at', 'updated_at'], 'safe'],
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
    public function search($params)
    {
        $query = HeadOffices::find();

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
            'id' => $this->id,
            'contact_no' => $this->contact_no,
            'office_fax' => $this->office_fax,
            'due_days' => $this->due_days,
            //'created_at' => $this->created_at,
            //'updated_at' => $this->updated_at,
        ]);

        $query->andFilterWhere(['like', 'office_name', $this->office_name])
            ->andFilterWhere(['like', 'office_email', $this->office_email])
            ->andFilterWhere(['like', 'office_city', $this->office_city])
            ->andFilterWhere(['like', 'office_state', $this->office_state])
            ->andFilterWhere(['like', 'office_logo', $this->office_logo])
            ->andFilterWhere(['like', 'office_address', $this->office_address])
            ->andFilterWhere(['like', 'office_abbreviation', $this->office_abbreviation]);

        return $dataProvider;
    }
}
