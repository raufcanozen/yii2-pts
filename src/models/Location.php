<?php

namespace raufcanozen\pts\models;

use Yii;
use yii\db\ActiveRecord;
use raufcanozen\pts\Module;

/**
 * This is the model class for table "pts_location".
 *
 * @property int $id_location
 * @property string $name
 * @property string $city
 * @property string $district
 * @property float $latitude
 * @property float $longitude
 * @property int $id_workspace
 */
class Location extends ActiveRecord
{
    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%' . Module::$tablePrefix . 'location}}';
    }

    public static function primaryKey()
    {
        return ['id_location'];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['name', 'id_workspace'], 'required'],
            [['latitude', 'longitude'], 'number'],
            [['id_workspace'], 'integer'],
            [['name', 'city', 'district'], 'string', 'max' => 255],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_location' => Yii::t('pts', 'Location ID'),
            'name' => Yii::t('pts', 'Location Name'),
            'city' => Yii::t('pts', 'City'),
            'district' => Yii::t('pts', 'District'),
            'latitude' => Yii::t('pts', 'Latitude'),
            'longitude' => Yii::t('pts', 'Longitude'),
            'id_workspace' => Yii::t('pts', 'Workspace'),
        ];
    }

    /**
     * Scenarios
     */
    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['name', 'city', 'district', 'latitude', 'longitude', 'id_workspace'];
        $scenarios['update'] = ['name', 'city', 'district', 'latitude', 'longitude'];
        return $scenarios;
    }

    /**
     * Relations
     */
    public function getCameras()
    {
        return $this->hasMany(Camera::class, ['id_location' => 'id_location']);
    }

    public function getPlateDetections()
    {
        return $this->hasMany(PlateDetection::class, ['id_location' => 'id_location']);
    }

    /**
     * Helper: Full address
     */
    public function getFullAddress()
    {
        $parts = [];
        if ($this->name) $parts[] = $this->name;
        if ($this->district) $parts[] = $this->district;
        if ($this->city) $parts[] = $this->city;
        return implode(', ', $parts);
    }
}