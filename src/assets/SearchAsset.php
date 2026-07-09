<?php
namespace raufcanozen\pts\assets;

use yii\web\AssetBundle;

class SearchAsset extends AssetBundle
{
    public $sourcePath = '@raufcanozen/pts/assets';
    
    public $css = [
        'SearchAsset.css',
    ];
    
    public $depends = [
        'yii\web\YiiAsset',
        'yii\bootstrap5\BootstrapAsset',
    ];
}