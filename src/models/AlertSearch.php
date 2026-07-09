<?php

namespace raufcanozen\pts\models;

use Yii;
use yii\base\Model;
use yii\data\ActiveDataProvider;
use raufcanozen\pts\models\Alert;

class AlertSearch extends Alert
{
    public $dateFrom;
    public $dateTo;

    public function rules()
    {
        return [
            [['id_alert', 'id_detection', 'id_user', 'status'], 'integer'],
            [['alert_type'], 'safe'],
            [['date_create', 'dateFrom', 'dateTo'], 'safe'],
        ];
    }

    public function scenarios()
    {
        return Model::scenarios();
    }

    public function search($params, $formName = null)
    {
        $query = Alert::find()->with(['detection', 'detection.camera', 'detection.location']);

        $perPage = (int) Yii::$app->request->get('per-page', 12);
        if ($perPage < 1) {
            $perPage = 12;
        } elseif ($perPage > 100) {
            $perPage = 100;
        }

        $dataProvider = new ActiveDataProvider([
            'query' => $query,
            'sort' => [
                'defaultOrder' => ['date_create' => SORT_DESC],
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
            'id_alert' => $this->id_alert,
            'id_detection' => $this->id_detection,
            'status' => $this->status,
            'alert_type' => $this->alert_type,
        ]);

        if (!empty($this->dateFrom)) {
            $query->andWhere(['>=', 'date_create', $this->dateFrom . ' 00:00:00']);
        }
        if (!empty($this->dateTo)) {
            $query->andWhere(['<=', 'date_create', $this->dateTo . ' 23:59:59']);
        }

        return $dataProvider;
    }
}