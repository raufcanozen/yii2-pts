<?php
namespace raufcanozen\pts\assets;

use yii\web\AssetBundle;

class VideoAsset extends AssetBundle
{
    public $sourcePath = '@raufcanozen/pts/assets';
    
    public $css = [
        'VideoAsset.css',
    ];
    
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset',
    ];
}