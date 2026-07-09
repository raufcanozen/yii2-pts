<?php
namespace raufcanozen\pts\models;

use Yii;
use yii\db\ActiveRecord;
use raufcanozen\pts\Module;

class Alert extends ActiveRecord
{
    const TYPE_HOTLIST = 'hotlist';
    const TYPE_RESTRICTED = 'restricted';
    const TYPE_SYSTEM = 'system';

    const STATUS_RESOLVED = 0;
    const STATUS_ACTIVE = 1;

    public static function tableName()
    {
        return '{{%' . Module::$tablePrefix . 'alert}}';
    }

    public static function primaryKey()
    {
        return ['id_alert'];
    }

    
    public function rules()
    {
        return [
            [['id_detection'], 'required'],
            [['id_detection', 'id_user', 'status'], 'integer'],
            ['status', 'filter', 'filter' => 'intval'],
            [['status'], 'in', 'range' => [self::STATUS_RESOLVED, self::STATUS_ACTIVE]],
            [['date_create'], 'safe'],
            [['alert_type'], 'string', 'max' => 100],
            [['alert_type'], 'in', 'range' => [self::TYPE_HOTLIST, self::TYPE_RESTRICTED, self::TYPE_SYSTEM]],
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            ['alert_type', 'default', 'value' => self::TYPE_SYSTEM],
        ];
    }

    /**
     * {@inheritdoc}
     */
    public function attributeLabels()
    {
        return [
            'id_alert' => Yii::t('pts', 'Alert ID'),
            'id_detection' => Yii::t('pts', 'Detection'),
            'alert_type' => Yii::t('pts', 'Alert Type'),
            'status' => Yii::t('pts', 'Status'),
            'id_user' => Yii::t('pts', 'User'),
            'date_create' => Yii::t('pts', 'Created At'),
        ];
    }

    
    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['id_detection', 'alert_type', 'status', 'id_user'];
        $scenarios['update'] = ['status'];
        return $scenarios;
    }

    
    public function getDetection()
    {
        return $this->hasOne(PlateDetection::class, ['id_detection' => 'id_detection']);
    }

    public function getUser()
    {
        return $this->hasOne(\portalium\user\models\User::class, ['id_user' => 'id_user']);
    }

    public function beforeSave($insert)
    {
        if (parent::beforeSave($insert)) {
            if ($insert) {
                $this->date_create = date('Y-m-d H:i:s');
                if (!$this->id_user && !Yii::$app->user->isGuest) {
                    $this->id_user = Yii::$app->user->id;
                }
            }
            return true;
        }
        return false;
    }

    /**
     * Helper: Alert type label
     */
    public function getTypeLabel()
    {
        $types = self::getTypeOptions();
        return $types[$this->alert_type] ?? $this->alert_type;
    }

   
    public function getStatusLabel()
    {
        return $this->status == self::STATUS_ACTIVE ? Yii::t('pts', 'Active') : Yii::t('pts', 'Resolved');
    }

    
    public static function getTypeOptions()
    {
        return [
            self::TYPE_HOTLIST => Yii::t('pts', 'Hotlist Match'),
            self::TYPE_RESTRICTED => Yii::t('pts', 'Restricted Access'),
            self::TYPE_SYSTEM => Yii::t('pts', 'System Alert'),
        ];
    }

   
    public static function getStatusOptions()
    {
        return [
            self::STATUS_RESOLVED => Yii::t('pts', 'Resolved'),
            self::STATUS_ACTIVE => Yii::t('pts', 'Active'),
        ];
    }
}