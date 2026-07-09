<?php
namespace raufcanozen\pts\controllers\web;

use Yii;
use raufcanozen\pts\models\PlateDetection;
use raufcanozen\pts\models\PlateDetectionSearch;
use raufcanozen\pts\models\Camera;
use raufcanozen\pts\models\Location;
use raufcanozen\pts\models\Alert;
use yii\web\Controller;
use yii\filters\AccessControl;

class DashboardController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return array_merge(
            parent::behaviors(),
            [
                'access' => [
                    'class' => AccessControl::class,
                    'rules' => [
                        [
                            'allow' => true,
                            'actions' => ['index'],
                            'roles' => ['@'],
                        ],
                    ],
                ],
            ]
        );
    }

    public function actionIndex()
    {
        // Statistics - widget expects keys: cameras, locations, plates, alerts
        $stats = [
            'cameras' => (int) Camera::find()->where(['status' => 1])->count(),
            'locations' => (int) Location::find()->count(),
            'plates' => (int) PlateDetection::find()
                ->where(['>=', 'date_create', date('Y-m-d H:i:s', strtotime('-7 days'))])
                ->count(),
            'alerts' => (int) Alert::find()->where(['status' => 1])->count(),
        ];

        
        $searchModel = new PlateDetectionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'stats' => $stats,
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }
}