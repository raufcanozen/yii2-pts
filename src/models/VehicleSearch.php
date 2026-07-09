<?php
namespace raufcanozen\pts\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use raufcanozen\pts\models\PlateDetection;

class VehicleSearch extends PlateDetection
{
    public $dateFrom;
    public $dateTo;

    public function rules()
    {
        return [
            [['id_camera', 'id_location'], 'integer'],
            [['vehicle_brand', 'vehicle_type', 'vehicle_color'], 'safe'],
            [['detection_time', 'dateFrom', 'dateTo'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params, $formName = null)
    {
        $query = PlateDetection::find()
            ->with(['camera', 'location'])
            ->andWhere(['or',
                ['not', ['vehicle_brand' => null]],
                ['not', ['vehicle_type' => null]],
                ['not', ['vehicle_color' => null]],
            ]);

        $perPage = (int) Yii::$app->request->get('per-page', 12);
        if ($perPage < 1) {
            $perPage = 12;
        } elseif ($perPage > 100) {
            $perPage = 100;
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['detection_time' => SORT_DESC],
            ],
            'pagination' => [
                'pageSize' => $perPage,
                'pageSizeLimit' => [1, 100],
            ],
        ]);

        $this->load($params, $formName);

        if (!$this->validate()) {
            return $dataProvider;
        }

        $query->andFilterWhere(['like', 'vehicle_brand', $this->vehicle_brand])
            ->andFilterWhere(['like', 'vehicle_type', $this->vehicle_type])
            ->andFilterWhere(['like', 'vehicle_color', $this->vehicle_color]);

        // Vehicle tab has single "Date" field - filter for that specific day
        if (!empty($this->dateFrom)) {
            $query->andWhere(['>=', 'detection_time', $this->dateFrom . ' 00:00:00']);
            $query->andWhere(['<=', 'detection_time', $this->dateFrom . ' 23:59:59']);
        }

        return $dataProvider;
    }
}