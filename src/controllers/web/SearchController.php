<?php
namespace raufcanozen\pts\controllers\web;

use Yii;
use raufcanozen\pts\models\PlateDetection;
use raufcanozen\pts\models\PlateDetectionSearch;
use raufcanozen\pts\models\Alert;
use raufcanozen\pts\models\AlertSearch;
use raufcanozen\pts\models\VehicleSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class SearchController extends Controller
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
                            'actions' => [
                                'index',
                                'view-plate', 'view-alert',
                                'edit-plate',
                                'delete-alert'
                            ],
                            'roles' => ['@'],
                        ],
                    ],
                ],
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete-alert' => ['POST'],
                        'edit-plate' => ['GET', 'POST'],
                    ],
                ],
            ]
        );
    }

    public function actionIndex()
    {
        $plateSearchModel = new PlateDetectionSearch();
        $plateDataProvider = $plateSearchModel->search(Yii::$app->request->queryParams);

        $alertSearchModel = new AlertSearch();
        $alertDataProvider = $alertSearchModel->search(Yii::$app->request->queryParams);

        $vehicleSearchModel = new VehicleSearch();
        $vehicleDataProvider = $vehicleSearchModel->search(Yii::$app->request->queryParams);

        $activeTab = Yii::$app->request->get('tab', 'plate');
        if (!in_array($activeTab, ['plate', 'alert', 'vehicle'])) {
            $activeTab = 'plate';
        }

        return $this->render('index', [
            'plateSearchModel' => $plateSearchModel,
            'plateDataProvider' => $plateDataProvider,
            'alertSearchModel' => $alertSearchModel,
            'alertDataProvider' => $alertDataProvider,
            'vehicleSearchModel' => $vehicleSearchModel,
            'vehicleDataProvider' => $vehicleDataProvider,
            'activeTab' => $activeTab,
        ]);
    }

    public function actionViewPlate($id)
    {
        $model = PlateDetection::findOne(['id_detection' => $id]);
        if ($model === null) {
            throw new NotFoundHttpException(Yii::t('pts', 'The requested detection does not exist.'));
        }
        return $this->render('viewPlate', [
            'model' => $model,
        ]);
    }

    public function actionEditPlate($id)
    {
        $model = PlateDetection::findOne(['id_detection' => $id]);
        if ($model === null) {
            throw new NotFoundHttpException(Yii::t('pts', 'The requested detection does not exist.'));
        }

        // Use 'update' scenario - only vehicle_* fields are mass-assignable
        $model->setScenario('update');

        if (Yii::$app->request->isPost) {
            if ($model->load(Yii::$app->request->post()) && $model->save()) {
                Yii::$app->session->setFlash('success', Yii::t('pts', 'Vehicle details updated successfully.'));
                return $this->redirect(['view-plate', 'id' => $model->id_detection]);
            } else {
                Yii::$app->session->setFlash('error', Yii::t('pts', 'Failed to update.'));
            }
        }

        return $this->render('editPlate', [
            'model' => $model,
        ]);
    }

    public function actionViewAlert($id)
    {
        $model = Alert::findOne(['id_alert' => $id]);
        if ($model === null) {
            throw new NotFoundHttpException(Yii::t('pts', 'The requested alert does not exist.'));
        }
        return $this->render('viewAlert', [
            'model' => $model,
        ]);
    }

    public function actionDeleteAlert($id)
    {
        $model = Alert::findOne(['id_alert' => $id]);
        if ($model === null) {
            throw new NotFoundHttpException(Yii::t('pts', 'The requested alert does not exist.'));
        }
        if ($model->delete()) {
            Yii::$app->session->setFlash('success', Yii::t('pts', 'Alert deleted successfully.'));
        } else {
            Yii::$app->session->setFlash('error', Yii::t('pts', 'An error occurred while deleting the alert.'));
        }
        return $this->redirect(['index', 'tab' => 'alert']);
    }
}