<?php
namespace raufcanozen\pts\controllers\web;

use Yii;
use raufcanozen\pts\models\PlateDetection;
use raufcanozen\pts\models\Alert;
use yii\web\Controller;
use yii\filters\AccessControl;

class StatsController extends Controller
{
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
        // Defaults: last 30 days
        $dateFrom = Yii::$app->request->get('dateFrom', date('Y-m-d', strtotime('-30 days')));
        $dateTo = Yii::$app->request->get('dateTo', date('Y-m-d'));
        $idCamera = Yii::$app->request->get('id_camera') ?: null;

        // Validate date format (defensive)
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateFrom)) {
            $dateFrom = date('Y-m-d', strtotime('-30 days'));
        }
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $dateTo)) {
            $dateTo = date('Y-m-d');
        }

        // ---- Plate detections per day ----
        $plateQuery = PlateDetection::find()
            ->select(['DATE(detection_time) AS day', 'COUNT(*) AS cnt'])
            ->where(['>=', 'detection_time', $dateFrom . ' 00:00:00'])
            ->andWhere(['<=', 'detection_time', $dateTo . ' 23:59:59'])
            ->groupBy(['DATE(detection_time)'])
            ->orderBy(['DATE(detection_time)' => SORT_ASC])
            ->asArray();

        if ($idCamera) {
            $plateQuery->andWhere(['id_camera' => (int) $idCamera]);
        }

        $plateRows = $plateQuery->all();

        // ---- Alerts per day ----
        // Alerts join plate_detection for camera filter
        $alertQuery = Alert::find()
            ->alias('a')
            ->select(['DATE(a.date_create) AS day', 'COUNT(*) AS cnt'])
            ->where(['>=', 'a.date_create', $dateFrom . ' 00:00:00'])
            ->andWhere(['<=', 'a.date_create', $dateTo . ' 23:59:59'])
            ->groupBy(['DATE(a.date_create)'])
            ->orderBy(['DATE(a.date_create)' => SORT_ASC])
            ->asArray();

        if ($idCamera) {
            $alertQuery->innerJoin(
                PlateDetection::tableName() . ' d',
                'd.id_detection = a.id_detection'
            )->andWhere(['d.id_camera' => (int) $idCamera]);
        }

        $alertRows = $alertQuery->all();

        // Fill missing days with 0 so the chart has a continuous line
        $plateChartData = $this->fillMissingDays($plateRows, $dateFrom, $dateTo);
        $alertChartData = $this->fillMissingDays($alertRows, $dateFrom, $dateTo);

        return $this->render('index', [
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
            'idCamera' => $idCamera,
            'plateChartData' => $plateChartData,
            'alertChartData' => $alertChartData,
        ]);
    }

    /**
     * Fill missing days in the range with zero count.
     */
    protected function fillMissingDays(array $rows, $from, $to)
    {
        $map = [];
        foreach ($rows as $row) {
            $map[$row['day']] = (int) $row['cnt'];
        }

        $result = [];
        $current = strtotime($from);
        $end = strtotime($to);
        while ($current <= $end) {
            $day = date('Y-m-d', $current);
            $result[] = [
                'x' => $day,
                'y' => $map[$day] ?? 0,
            ];
            $current = strtotime('+1 day', $current);
        }

        return $result;
    }
}