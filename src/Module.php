<?php
namespace raufcanozen\pts;

use Yii;
use portalium\base\Event;
use raufcanozen\pts\components\CameraComponent;
use raufcanozen\pts\components\RecordingComponent;
use raufcanozen\pts\components\LocationComponent;

class Module extends \portalium\base\Module
{
    public static $tablePrefix = 'pts_';
    public static $name = 'pts';
    public static $description = 'pts Module';

    public $controllerNamespace = 'raufcanozen\pts\controllers';


    public $apiRules = [
        [
            'class' => 'yii\rest\UrlRule',

            'controller' => [
                'pts/detection',
            ],

            'pluralize' => false,
                        
            'tokens' => [
                '{id}' => '<id:\\d+>',
            ],
            

        ],
    ];

    public function init()
    {
        parent::init();
        if (Yii::$app instanceof \yii\console\Application) {
            $this->controllerNamespace = 'raufcanozen\pts\controllers\console';
        }

       
    }

    public static function moduleInit()
{
    self::registerTranslation('pts', '@raufcanozen/pts/messages', [
        'pts' => 'pts.php',
    ]);
}

   
}