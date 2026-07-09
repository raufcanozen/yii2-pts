<?php
namespace raufcanozen\pts\models;

use yii\base\Model;
use yii\data\ActiveDataProvider;


class CameraSearch extends Camera
{
    public function rules()
    {
        return [
            [['id_camera', 'id_location', 'status'], 'integer'],
            [['name', 'camera_type'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    
    public function search($params)
    {
        $query = Camera::find()->with(['location']);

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

       
        $query->andFilterWhere([
            'id_camera' => $this->id_camera,
            'id_location' => $this->id_location,
            'status' => $this->status,
        ]);

        $query->andFilterWhere(['like', 'name', $this->name])
              ->andFilterWhere(['like', 'camera_type', $this->camera_type]);

        return $dataProvider;
    }
}