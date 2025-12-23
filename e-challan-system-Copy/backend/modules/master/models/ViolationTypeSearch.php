<?php

namespace backend\modules\master\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;
use backend\modules\master\models\ViolationType;

/**
 * ViolationTypeSearch represents the model behind the search form of `backend\modules\master\models\ViolationType`.
 */
class ViolationTypeSearch extends ViolationType
{
    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['vid', 'offence_id'], 'integer'],
            [['offence'], 'safe'],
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
        $query = ViolationType::find();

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
            'vid' => $this->vid,
            'offence_id' => $this->offence_id,
        ]);

        $query->andFilterWhere(['like', 'offence', $this->offence]);

        return $dataProvider;
    }
}
