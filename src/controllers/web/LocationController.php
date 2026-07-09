<?php
namespace raufcanozen\pts\controllers\web;

use Yii;
use raufcanozen\pts\models\Location;
use raufcanozen\pts\models\LocationSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class LocationController extends Controller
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
                            'actions' => ['index', 'view', 'create', 'update', 'delete'],
                            'roles' => ['@'],
                        ],
                    ],
                ],
                'verbs' => [
                    'class' => VerbFilter::className(),
                    'actions' => [
                        'delete' => ['POST'],
                    ],
                ],
            ]
        );
    }

  
    public function actionIndex()
    {
        $searchModel = new LocationSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

   
    public function actionView($id_location)
    {
        $model = Yii::$app->location->getLocationById($id_location);

        if ($model === null) {
            throw new NotFoundHttpException(Yii::t('pts', 'The requested location does not exist.'));
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionCreate()
    {
        $model = new Location();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $createdLocation = Yii::$app->location->createLocation($model);

                if ($createdLocation) {
                    Yii::$app->session->setFlash('success', Yii::t('pts', 'Location created successfully.'));
                    return $this->redirect(['view', 'id_location' => $createdLocation->id_location]);
                } else {
                    Yii::$app->session->setFlash('error', Yii::t('pts', 'An error occurred while creating the location.'));
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }


    public function actionUpdate($id_location)
    {
        $model = Yii::$app->location->getLocationById($id_location);

        if ($model === null) {
            throw new NotFoundHttpException(Yii::t('pts', 'The requested location does not exist.'));
        }

        if ($this->request->isPost && $model->load($this->request->post())) {
            if (Yii::$app->location->updateLocation($model)) {
                Yii::$app->session->setFlash('success', Yii::t('pts', 'Location updated successfully.'));
                return $this->redirect(['view', 'id_location' => $model->id_location]);
            } else {
                Yii::$app->session->setFlash('error', Yii::t('pts', 'An error occurred while updating the location.'));
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    public function actionDelete($id_location)
    {
        $result = Yii::$app->location->deleteLocation($id_location);

        if ($result === true) {
            Yii::$app->session->setFlash('success', Yii::t('pts', 'Location deleted successfully.'));
        } elseif (is_string($result)) {
            Yii::$app->session->setFlash('error', $result);
        } else {
            Yii::$app->session->setFlash('error', Yii::t('pts', 'An error occurred while deleting the location.'));
        }

        return $this->redirect(['index']);
    }
}