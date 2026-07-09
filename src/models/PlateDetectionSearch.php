<?php
namespace raufcanozen\pts\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use yii\data\Pagination;
use raufcanozen\pts\models\PlateDetection;

class PlateDetectionSearch extends PlateDetection
{
    public $dateFrom;
    public $dateTo;

    public function rules()
    {
        return [
            [['id_detection', 'id_camera', 'id_location'], 'integer'],
            [['plate_number', 'vehicle_brand', 'vehicle_type', 'vehicle_color'], 'safe'],
            [['detection_time', 'date_create', 'dateFrom', 'dateTo'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params, $formName = null)
    {
        $query = PlateDetection::find()->with(['camera', 'location']);

        // Honor per-page query param explicitly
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

        $query->andFilterWhere([
            'id_detection' => $this->id_detection,
            'id_camera' => $this->id_camera,
            'id_location' => $this->id_location,
        ]);

        $query->andFilterWhere(['like', 'plate_number', $this->plate_number])
            ->andFilterWhere(['like', 'vehicle_brand', $this->vehicle_brand])
            ->andFilterWhere(['like', 'vehicle_type', $this->vehicle_type])
            ->andFilterWhere(['like', 'vehicle_color', $this->vehicle_color]);

        if (!empty($this->dateFrom)) {
            $query->andWhere(['>=', 'detection_time', $this->dateFrom . ' 00:00:00']);
        }
        if (!empty($this->dateTo)) {
            $query->andWhere(['<=', 'detection_time', $this->dateTo . ' 23:59:59']);
        }

        return $dataProvider;
    }
}