<?php
namespace raufcanozen\pts\assets;

use yii\web\AssetBundle;
use yii\web\View;


class StatsAsset extends AssetBundle
{
    public $js = [
        'https://cdn.jsdelivr.net/npm/apexcharts@3.45.0/dist/apexcharts.min.js',
    ];

    public $jsOptions = [
        'position' => View::POS_END,
    ];
}