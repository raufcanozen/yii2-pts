<?php
namespace raufcanozen\pts\components;

use Yii;
use yii\base\Component;
use yii\data\ActiveDataProvider;
use raufcanozen\pts\models\Location;


class LocationComponent extends Component
{
    public $enableLogging = true;
    public $itemsPerPage = 25;

    public function init()
    {
        parent::init();
    }

    
    public function getLocationDataProvider($filters = [])
    {
        $query = Location::find();

        // Apply filters
        if (!empty($filters['city'])) {
            $query->andWhere(['like', 'city', $filters['city']]);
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

    
    public function getLocationById($id_location)
    {
        return Location::findOne(['id_location' => $id_location]);
    }

    
    public function getAllLocations()
    {
        return Location::find()
            ->orderBy(['name' => SORT_ASC])
            ->all();
    }

   
    public function getLocationCount()
    {
        return Location::find()->count();
    }

   
    public function createLocation($model)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            // Auto-set workspace if not provided
            if (empty($model->id_workspace) && !Yii::$app->user->isGuest) {
                $model->id_workspace = Yii::$app->workspace->getId();
            }

            if ($model->save()) {
                if ($this->enableLogging) {
                    $this->logAction('create', $model->id_location, 'Location created');
                }

                $transaction->commit();
                return $model;
            }
            
            $transaction->rollBack();
            return false;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Location creation error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Update location with transaction
     */
    public function updateLocation($model)
    {
        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($model->save()) {
                if ($this->enableLogging) {
                    $this->logAction('update', $model->id_location, 'Location updated');
                }

                $transaction->commit();
                return true;
            }
            
            $transaction->rollBack();
            return false;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Location update error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Delete location
     */
    public function deleteLocation($id_location)
    {
        $model = $this->getLocationById($id_location);
        
        if ($model === null) {
            return false;
        }

        // Check if any cameras are using this location
        $cameraCount = $model->getCameras()->count();
        if ($cameraCount > 0) {
            return Yii::t('pts', 'Cannot delete location: {count} cameras are assigned to this location.', [
                'count' => $cameraCount
            ]);
        }

        $transaction = Yii::$app->db->beginTransaction();
        try {
            if ($model->delete()) {
                if ($this->enableLogging) {
                    $this->logAction('delete', $id_location, 'Location deleted');
                }

                $transaction->commit();
                return true;
            }
            
            $transaction->rollBack();
            return false;
        } catch (\Exception $e) {
            $transaction->rollBack();
            Yii::error('Location delete error: ' . $e->getMessage());
            return false;
        }
    }

    
    protected function logAction($action, $locationId, $message)
    {
        Yii::info([
            'action' => $action,
            'location_id' => $locationId,
            'message' => $message,
            'user_id' => Yii::$app->user->id ?? null,
            'timestamp' => date('Y-m-d H:i:s'),
        ], 'location');
    }
}