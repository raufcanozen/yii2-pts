<?php
namespace raufcanozen\pts\assets;

use yii\web\AssetBundle;

class DashboardAsset extends AssetBundle
{
    public $sourcePath = '@raufcanozen/pts/assets';
    
    public $css = [
        'DashboardAsset.css',
    ];
    
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset',
    ];
}


