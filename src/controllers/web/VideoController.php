<?php
namespace raufcanozen\pts\controllers\web;

use Yii;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\AccessControl;
use raufcanozen\pts\models\PlateDetection;
use raufcanozen\pts\models\PlateDetectionSearch;


class VideoController extends Controller
{
    const DETECTION_TIMEZONE = 'Europe/Istanbul';

    const SEGMENT_TIMEZONE = 'UTC';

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
                            'actions' => ['index', 'play', 'stream'],
                            'roles' => ['@'],
                        ],
                    ],
                ],
            ]
        );
    }

    public function actionIndex()
    {
        $searchModel = new PlateDetectionSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionPlay($id)
    {
        $detection = $this->findDetection($id);
        $segmentInfo = $this->findSegmentForDetection($detection);

        return $this->render('play', [
            'detection' => $detection,
            'segmentInfo' => $segmentInfo,
        ]);
    }

    public function actionStream($id)
    {
        $detection = $this->findDetection($id);
        $segmentInfo = $this->findSegmentForDetection($detection);

        if (!$segmentInfo || !file_exists($segmentInfo['path'])) {
            throw new NotFoundHttpException(
                Yii::t('pts', 'Video segment not found.')
            );
        }

        return Yii::$app->response->sendFile(
            $segmentInfo['path'],
            $segmentInfo['filename'],
            [
                'inline' => true,
                'mimeType' => 'video/mp4',
            ]
        );
    }

    protected function findDetection($id)
    {
        $detection = PlateDetection::findOne(['id_detection' => $id]);
        if ($detection === null) {
            throw new NotFoundHttpException(
                Yii::t('pts', 'The requested detection does not exist.')
            );
        }
        return $detection;
    }

    protected function findSegmentForDetection(PlateDetection $detection)
    {
        if (empty($detection->id_camera) || empty($detection->detection_time)) {
            return null;
        }

        $cameraDir = Yii::getAlias('@app/../data/recordings/cam_'
            . $detection->id_camera);
        if (!is_dir($cameraDir)) {
            return null;
        }

        // detection_time is stored in Europe/Istanbul -> UTC timestamp
        try {
            $detectionDt = new \DateTime(
                $detection->detection_time,
                new \DateTimeZone(self::DETECTION_TIMEZONE)
            );
            $detectionTs = $detectionDt->getTimestamp();
        } catch (\Exception $e) {
            Yii::warning('Detection time parse failed: ' . $e->getMessage(), __METHOD__);
            return null;
        }

        $segments = glob($cameraDir . '/*.mp4');
        if (empty($segments)) {
            return null;
        }

        $segmentDuration = 60;
        $segmentTz = new \DateTimeZone(self::SEGMENT_TIMEZONE);

        foreach ($segments as $segmentPath) {
            $filename = basename($segmentPath);
            if (preg_match(
                '/^(\d{4})-(\d{2})-(\d{2})_(\d{2})-(\d{2})-(\d{2})\.mp4$/',
                $filename, $m
            )) {
                try {
                    // Parse segment name as UTC -> UTC timestamp
                    $segmentDt = new \DateTime(
                        sprintf('%s-%s-%s %s:%s:%s',
                            $m[1], $m[2], $m[3],
                            $m[4], $m[5], $m[6]),
                        $segmentTz
                    );
                    $segmentStart = $segmentDt->getTimestamp();
                    $segmentEnd = $segmentStart + $segmentDuration;

                    if ($detectionTs >= $segmentStart && $detectionTs <= $segmentEnd) {
                        return [
                            'path' => $segmentPath,
                            'filename' => $filename,
                            'offset' => $detectionTs - $segmentStart,
                        ];
                    }
                } catch (\Exception $e) {
                    continue;
                }
            }
        }

        return null;
    }
}