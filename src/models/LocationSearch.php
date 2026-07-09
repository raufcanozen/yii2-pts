<?php
namespace raufcanozen\pts\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;


class LocationSearch extends Location
{
    public function rules()
    {
        return [
            [['id_location'], 'integer'],
            [['name', 'city', 'district'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    /**
     * Creates data provider instance with search query applied
     */
    public function search($params)
    {
        $query = Location::find();

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => 20,
            ],
            'sort' => [
                'defaultOrder' => [
                    'name' => SORT_ASC,
                ]
            ],
        ]);

        $this->load($params);

        if (!$this->validate()) {
            return $dataProvider;
        }

        // Filter conditions
        $query->andFilterWhere([
            'id_location' => $this->id_location,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
              ->andFilterWhere(['like', 'city', $this->city])
              ->andFilterWhere(['like', 'district', $this->district]);

        return $dataProvider;
    }
}