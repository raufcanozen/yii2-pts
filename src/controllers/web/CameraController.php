<?php
namespace raufcanozen\pts\controllers\web;

use Yii;
use raufcanozen\pts\models\Camera;
use raufcanozen\pts\models\CameraSearch;
use yii\web\Controller;
use yii\web\NotFoundHttpException;
use yii\filters\VerbFilter;
use yii\filters\AccessControl;

class CameraController extends Controller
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
        $searchModel = new CameraSearch();
        $dataProvider = $searchModel->search(Yii::$app->request->queryParams);

        return $this->render('index', [
            'searchModel' => $searchModel,
            'dataProvider' => $dataProvider,
        ]);
    }

    public function actionView($id_camera)
    {
        $model = Yii::$app->camera->getCameraById($id_camera);

        if ($model === null) {
            throw new NotFoundHttpException(Yii::t('pts', 'The requested camera does not exist.'));
        }

        return $this->render('view', [
            'model' => $model,
        ]);
    }

    public function actionCreate()
    {
        $model = new Camera();

        if ($this->request->isPost) {
            if ($model->load($this->request->post())) {
                $createdCamera = Yii::$app->camera->createCamera($model);

                if ($createdCamera) {
                    Yii::$app->session->setFlash('success', Yii::t('pts', 'Camera created successfully.'));
                    return $this->redirect(['view', 'id_camera' => $createdCamera->id_camera]);
                } else {
                    Yii::$app->session->setFlash('error', Yii::t('pts', 'An error occurred while creating the camera.'));
                }
            }
        } else {
            $model->loadDefaultValues();
        }

        return $this->render('create', [
            'model' => $model,
        ]);
    }

    
    public function actionUpdate($id_camera)
    {
        $model = Yii::$app->camera->getCameraById($id_camera);

        if ($model === null) {
            throw new NotFoundHttpException(Yii::t('pts', 'The requested camera does not exist.'));
        }

        if ($this->request->isPost && $model->load($this->request->post())) {
            if (Yii::$app->camera->updateCamera($model)) {
                Yii::$app->session->setFlash('success', Yii::t('pts', 'Camera updated successfully.'));
                return $this->redirect(['view', 'id_camera' => $model->id_camera]);
            } else {
                Yii::$app->session->setFlash('error', Yii::t('pts', 'An error occurred while updating the camera.'));
            }
        }

        return $this->render('update', [
            'model' => $model,
        ]);
    }

    
    public function actionDelete($id_camera)
    {
        $result = Yii::$app->camera->deleteCamera($id_camera);

        if ($result) {
            Yii::$app->session->setFlash('success', Yii::t('pts', 'Camera deleted successfully.'));
        } else {
            Yii::$app->session->setFlash('error', Yii::t('pts', 'An error occurred while deleting the camera.'));
        }

        return $this->redirect(['index']);
    }
}