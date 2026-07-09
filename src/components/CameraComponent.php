<?php
namespace raufcanozen\pts\components;

use Yii;
use yii\base\Component;
use yii\data\ActiveDataProvider;
use raufcanozen\pts\models\Camera;

class CameraComponent extends Component
{
    public $enableLogging = true;
    public $itemsPerPage = 25;

    public function init()
    {
        parent::init();
    }

    public function getCameraDataProvider($filters = [])
    {
        $query = Camera::find()->with(['location']);


        if (isset($filters['status'])) {
            $query->andWhere(['status' => $filters['status']]);
        }

        if (!empty($filters['id_location'])) {
            $query->andWhere(['id_location' => $filters['id_location']]);
        }

        return new ActiveDataProvider([
            'query' => $query,
            'pagination' => [
                'pageSize' => $this->itemsPerPage,
            ],
            'sort' => [
                'defaultOrder' => [
                    'name' => SORT_ASC,
                ]
            ],
        ]);
    }

    public function getCameraById($id_camera)
    {
        return Camera::findOne(['id_camera' => $id_camera]);
    }

    public function getActiveCameras()
    {
        return Camera::find()
            ->where(['status' => 1])
            ->orderBy(['name' => SORT_ASC])
            ->all();
    }

   
    public function getCameraCount($status = null)
    {
        $query = Camera::find();

        if ($status !== null) {
            $query->andWhere(['status' => $status]);
        }

        return $query->count();
    }


    public function createCamera($model)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($model->save()) {
                if ($this->enableLogging) {
                    $this->logAction('create', $model->id_camera, 'Camera created');
                }

                $transaction->commit();
                return $model;
            }
            
            $transaction->rollBack();
            return false;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Camera creation error: ' . $e->getMessage());
            return false;
        }
    }

   
    public function updateCamera($model)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($model->save()) {
                if ($this->enableLogging) {
                    $this->logAction('update', $model->id_camera, 'Camera updated');
                }

                $transaction->commit();
                return true;
            }
            
            $transaction->rollBack();
            return false;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Camera update error: ' . $e->getMessage());
            return false;
        }
    }

   
    public function deleteCamera($id_camera)
    {
        $model = $this->getCameraById($id_camera);
        
        if ($model === null) {
            return false;
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($model->delete()) {
                if ($this->enableLogging) {
                    $this->logAction('delete', $id_camera, 'Camera deleted');
                }

                $transaction->commit();
                return true;
            }
            
            $transaction->rollBack();
            return false;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Camera delete error: ' . $e->getMessage());
            return false;
        }
    }

  
    public function changeStatus($id_camera, $status)
    {
        $model = $this->getCameraById($id_camera);
        
        if ($model === null) {
            return false;
        }

        $model->status = $status;
        return $this->updateCamera($model);
    }

   
    protected function logAction($action, $cameraId, $message)
    {
        Yii::info([
            'action' => $action,
            'camera_id' => $cameraId,
            'message' => $message,
            'user_id' => Yii::$app->user->id ?? null,
            'timestamp' => date('Y-m-d H:i:s'),
        ], 'camera');
    }
}