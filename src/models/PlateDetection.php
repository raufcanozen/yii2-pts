<?php
namespace raufcanozen\pts\models;

use Yii;
use yii\db\ActiveRecord;
use raufcanozen\pts\Module;

class PlateDetection extends ActiveRecord
{
    public static function tableName()
    {
        return '{{%' . Module::$tablePrefix . 'plate_detection}}';
    }

    public function rules()
    {
        return [
            [['plate_number', 'id_camera', 'id_location'], 'required'],
            [['id_camera', 'id_location'], 'integer'],
            [['detection_time', 'date_create'], 'safe'],
            [['plate_number'], 'string', 'max' => 50],
            [['vehicle_brand', 'vehicle_type', 'vehicle_color'], 'string', 'max' => 100],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id_detection' => Yii::t('pts', 'Detection ID'),
            'plate_number' => Yii::t('pts', 'Plate Number'),
            'id_camera' => Yii::t('pts', 'Camera'),
            'id_location' => Yii::t('pts', 'Location'),
            'detection_time' => Yii::t('pts', 'Detection Time'),
            'vehicle_brand' => Yii::t('pts', 'Vehicle Brand'),
            'vehicle_type' => Yii::t('pts', 'Vehicle Type'),
            'vehicle_color' => Yii::t('pts', 'Vehicle Color'),
            'date_create' => Yii::t('pts', 'Created At'),
        ];
    }

    public static function primaryKey()
    {
        return ['id_detection'];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['plate_number', 'id_camera', 'id_location', 'detection_time', 'vehicle_brand', 'vehicle_type', 'vehicle_color'];
        $scenarios['update'] = ['plate_number', 'vehicle_brand', 'vehicle_type', 'vehicle_color'];
        return $scenarios;
    }

    public function getCamera()
    {
        return $this->hasOne(Camera::class, ['id_camera' => 'id_camera']);
    }

    public function getLocation()
    {
        return $this->hasOne(Location::class, ['id_location' => 'id_location']);
    }

    public function getAlerts()
    {
        return $this->hasMany(Alert::class, ['id_detection' => 'id_detection']);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                // Save timestamps in Turkey timezone (regardless of server timezone)
                $now = new \DateTime('now', new \DateTimeZone('Europe/Istanbul'));
                $nowStr = $now->format('Y-m-d H:i:s');

                $this->date_create = $nowStr;
                if (!$this->detection_time) {
                    $this->detection_time = $nowStr;
                }
            }
            return true;
        }
        return false;
    }

    public function getVehicleDetails()
    {
        $details = [];
        if ($this->vehicle_brand) $details[] = $this->vehicle_brand;
        if ($this->vehicle_type) $details[] = $this->vehicle_type;
        if ($this->vehicle_color) $details[] = $this->vehicle_color;
        return implode(' ', $details);
    }
}