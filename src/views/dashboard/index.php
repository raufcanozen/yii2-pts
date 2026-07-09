<?php
use raufcanozen\pts\models\PlateDetection;
use raufcanozen\pts\widgets\StatsCard;
use raufcanozen\pts\assets\DashboardAsset;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use portalium\theme\widgets\Panel;
use portalium\theme\widgets\GridView;

DashboardAsset::register($this);

$this->title = Yii::t('pts', 'Dashboard');
$this->params['breadcrumbs'][] = $this->title;

$locations = Yii::$app->location->getAllLocations();
$locationOptions = ArrayHelper::map($locations, 'id_location', 'name');
$cameras = Yii::$app->camera->getActiveCameras();
$cameraOptions = ArrayHelper::map($cameras, 'id_camera', 'name');

$formatDateTime = function ($dbValue) {
    if (empty($dbValue)) {
        return '-';
    }
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})\s(\d{2}:\d{2}:\d{2})$/', $dbValue, $m)) {
        return $m[3] . '.' . $m[2] . '.' . $m[1] . ' ' . $m[4];
    }
    return $dbValue;
};
?>
<?= StatsCard::widget([
    'stats' => $stats,
]) ?>
<?php Panel::begin([
    'title' => Yii::t('pts', 'Vehicle Detection List'),
]) ?>
<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'layout' => '{items}{summary}{pagesizer}{pager}',
    'columns' => [
        [
            'class' => 'portalium\grid\SerialColumn',
        ],
        [
            'attribute' => 'id_location',
            'label' => Yii::t('pts', 'Location'),
            'value' => function ($model) {
                return $model->location->name ?? '-';
            },
            'filter' => $locationOptions,
            'enableSorting' => false,
        ],
        [
            'attribute' => 'id_camera',
            'label' => Yii::t('pts', 'Camera'),
            'value' => function ($model) {
                return $model->camera->name ?? '-';
            },
            'filter' => $cameraOptions,
            'enableSorting' => false,
        ],
        [
            'attribute' => 'plate_number',
            'label' => Yii::t('pts', 'License Plate'),
            'enableSorting' => false,
        ],
        [
            'attribute' => 'vehicle_brand',
            'label' => Yii::t('pts', 'Vehicle Details'),
            'value' => function ($model) {
                $details = [];
                if ($model->vehicle_brand) $details[] = $model->vehicle_brand;
                if ($model->vehicle_type) $details[] = $model->vehicle_type;
                if ($model->vehicle_color) $details[] = '(' . $model->vehicle_color . ')';
                return implode(' ', $details) ?: '-';
            },
            'enableSorting' => false,
        ],
        [
            'attribute' => 'detection_time',
            'label' => Yii::t('pts', 'Time'),
            'value' => function ($model) use ($formatDateTime) {
                return $formatDateTime($model->detection_time);
            },
            'enableSorting' => false,
        ],
    ],
]) ?>
<?php Panel::end() ?>