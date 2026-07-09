<?php
namespace raufcanozen\pts\models;

use Yii;
use yii\db\ActiveRecord;
use raufcanozen\pts\Module;
use portalium\user\models\User;

class Camera extends ActiveRecord
{
    const STATUS_INACTIVE = 0;
    const STATUS_ACTIVE = 1;

    public static function tableName()
    {
        return '{{%' . Module::$tablePrefix . 'camera}}';
    }

    public static function primaryKey()
    {
        return ['id_camera'];
    }

    public function rules()
    {
        return [
            [['name', 'id_location'], 'required'],
            [['id_location', 'status', 'id_user'], 'integer'],
            ['status', 'filter', 'filter' => 'intval'],
            [['status'], 'in', 'range' => [self::STATUS_INACTIVE, self::STATUS_ACTIVE]],
            [['name'], 'string', 'max' => 255],
            [['camera_type'], 'string', 'max' => 100],
            ['status', 'default', 'value' => self::STATUS_ACTIVE],
            [['rtsp_url'], 'string', 'max' => 500],
            [['rtsp_url'], 'trim'],
            [['rtsp_url'], 'default', 'value' => null],
        ];
    }

    public function attributeLabels()
    {
        return [
            'id_camera' => Yii::t('pts', 'Camera ID'),
            'name' => Yii::t('pts', 'Camera Name'),
            'id_location' => Yii::t('pts', 'Location'),
            'camera_type' => Yii::t('pts', 'Camera Type'),
            'status' => Yii::t('pts', 'Status'),
            'id_user' => Yii::t('pts', 'Virtual User'),
            'rtsp_url' => Yii::t('pts', 'RTSP URL'),
        ];
    }

    public function scenarios()
    {
        $scenarios = parent::scenarios();
        $scenarios['create'] = ['name', 'id_location', 'camera_type', 'status'];
        $scenarios['update'] = ['name', 'camera_type', 'status'];
        return $scenarios;
    }

    public function getLocation()
    {
        return $this->hasOne(Location::class, ['id_location' => 'id_location']);
    }

    public function getPlateDetections()
    {
        return $this->hasMany(PlateDetection::class, ['id_camera' => 'id_camera']);
    }

    public function getRecordings()
    {
        return $this->hasMany(Recording::class, ['id_camera' => 'id_camera']);
    }

    public function getUser()
    {
        return $this->hasOne(User::class, ['id_user' => 'id_user']);
    }

    public function getStatusLabel()
    {
        return $this->status == self::STATUS_ACTIVE ? Yii::t('pts', 'Active') : Yii::t('pts', 'Inactive');
    }

    public static function getStatusOptions()
    {
        return [
            self::STATUS_INACTIVE => Yii::t('pts', 'Inactive'),
            self::STATUS_ACTIVE => Yii::t('pts', 'Active'),
        ];
    }
    
    public static function findByAccessToken($token)
    {
        if (empty($token)) {
            return null;
        }

        $user = User::findOne(['access_token' => $token]);
        if ($user === null) {
            return null;
        }

        return self::findOne(['id_user' => $user->id_user]);
    }

    public function afterSave($insert, $changedAttributes){
    parent::afterSave($insert, $changedAttributes);

    if ($insert && empty($this->id_user)) {
        $this->createVirtualUser();
    }

    // Recording sync — start/stop ffmpeg based on rtsp_url + status
    if (Yii::$app->has('recording')) {
        Yii::$app->recording->syncCamera($this);
    }
}
   public function beforeDelete(){
    if (parent::beforeDelete()) {
        if (Yii::$app->has('recording')) {
            Yii::$app->recording->stopRecording($this);
        }
        return true;
    }
    return false;
}



    public function createVirtualUser()
    {
        try {
            $user = new User();
            $user->setScenario('default');
            $user->username = 'camera_' . $this->id_camera . '_' . substr(uniqid(), -4);
            $user->email = 'camera_' . $this->id_camera . '_' . uniqid() . '@pts.local';
            $user->first_name = 'Camera';
            $user->last_name = $this->name ?: ('#' . $this->id_camera);
            $user->auth_key = Yii::$app->security->generateRandomString(32);
            $user->access_token = Yii::$app->security->generateRandomString(64);
            $user->password_hash = Yii::$app->security->generatePasswordHash(Yii::$app->security->generateRandomString(16));
            $user->status = 10; // active
            $user->email_verify = 20;

            if (!$user->save(false)) {
                Yii::error('Virtual user creation failed for camera #' . $this->id_camera . ': ' . json_encode($user->errors), __METHOD__);
                return null;
            }

           
            Yii::$app->db->createCommand()
                ->update(self::tableName(), ['id_user' => $user->id_user], ['id_camera' => $this->id_camera])
                ->execute();
            $this->id_user = $user->id_user;

            return $user->access_token;

        } catch (\Throwable $e) {
            Yii::error('createVirtualUser error: ' . $e->getMessage(), __METHOD__);
            return null;
        }
    }
}