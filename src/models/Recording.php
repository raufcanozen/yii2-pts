<?php
namespace raufcanozen\pts\models;

use Yii;
use yii\db\ActiveRecord;
use raufcanozen\pts\Module;

class Recording extends ActiveRecord
{
    const STATUS_RECORDING = 'recording';
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';

    /**
     * {@inheritdoc}
     */
    public static function tableName()
    {
        return '{{%' . Module::$tablePrefix . 'recording}}';
    }

    public static function primaryKey()
    {
        return ['id_video'];
    }

    /**
     * {@inheritdoc}
     */
    public function rules()
    {
        return [
            [['id_camera'], 'required'],
            [['id_camera'], 'integer'],
            [['start_time', 'end_time'], 'safe'],
            [['resolution'], 'string', 'max' => 50],
            [['status'], 'string', 'max' => 50],
            ['status', 'default', 'value' => self::STATUS_RECORDING],
            ['status', 'in', 'range' => [
                self::STATUS_RECORDING,
                self::STATUS_COMPLETED,
                self::STATUS_FAILED,
            ]],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_video' => Yii::t('pts', 'Video ID'),
            'id_camera' => Yii::t('pts', 'Camera'),
            'start_time' => Yii::t('pts', 'Start Time'),
            'end_time' => Yii::t('pts', 'End Time'),
            'resolution' => Yii::t('pts', 'Resolution'),
            'status' => Yii::t('pts', 'Status'),
        ];
    }

    /**
     * Scenarios
     */
    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['id_camera', 'start_time', 'resolution', 'status'];
        $scenarios['update'] = ['end_time', 'resolution', 'status'];
        return $scenarios;
    }

    /**
     * Camera relation
     */
    public function getCamera()
    {
        return $this->hasOne(Camera::class, ['id_camera' => 'id_camera']);
    }

    
    public function getDuration()
    {
        if ($this->start_time && $this->end_time) {
            return strtotime($this->end_time) - strtotime($this->start_time);
        }
        return null;
    }

   
    public function getFormattedDuration()
    {
        $duration = $this->getDuration();
        
        if ($duration === null) {
            return Yii::t('pts', 'Recording...');
        }

        $hours = floor($duration / 3600);
        $minutes = floor(($duration % 3600) / 60);
        $seconds = $duration % 60;

        return sprintf('%02d:%02d:%02d', $hours, $minutes, $seconds);
    }

   
    public function getStatusLabel()
    {
        $labels = [
            self::STATUS_RECORDING => Yii::t('pts', 'Recording'),
            self::STATUS_COMPLETED => Yii::t('pts', 'Completed'),
            self::STATUS_FAILED => Yii::t('pts', 'Failed'),
        ];
        return $labels[$this->status] ?? $this->status;
    }

   
    public function isActive()
    {
        return $this->status === self::STATUS_RECORDING;
    }

   
    public static function getStatusOptions()
    {
        return [
            self::STATUS_RECORDING => Yii::t('pts', 'Recording'),
            self::STATUS_COMPLETED => Yii::t('pts', 'Completed'),
            self::STATUS_FAILED => Yii::t('pts', 'Failed'),
        ];
    }
}