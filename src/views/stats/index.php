<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use portalium\theme\widgets\ActiveForm;
use portalium\theme\widgets\Panel;
use raufcanozen\pts\assets\StatsAsset;

StatsAsset::register($this);

$this->title = Yii::t('pts', 'Statistics');
$this->params['breadcrumbs'][] = $this->title;


$cameras = Yii::$app->camera->getActiveCameras();
$cameraOptions = ArrayHelper::map($cameras, 'id_camera', 'name');
?>

<?php $form = ActiveForm::begin([
    'method' => 'get',
    'action' => Url::to(['stats/index']),
    'id' => 'stats-filter-form',
]); ?>

<?php Panel::begin([
    'title' => Yii::t('pts', 'Filter'),
    'actions' => [
        'header' => [],
        'footer' => [
            Html::submitButton(Yii::t('pts', 'Search'), ['class' => 'btn btn-success float-end']),
        ]
    ]
]) ?>

<div class="form-group">
    <label class="control-label"><?= Yii::t('pts', 'Start Date') ?></label>
    <input type="date" name="dateFrom" value="<?= Html::encode($dateFrom) ?>" class="form-control">
</div>

<div class="form-group">
    <label class="control-label"><?= Yii::t('pts', 'End Date') ?></label>
    <input type="date" name="dateTo" value="<?= Html::encode($dateTo) ?>" class="form-control">
</div>

<div class="form-group">
    <label class="control-label"><?= Yii::t('pts', 'Camera') ?></label>
    <?= Html::dropDownList('id_camera', $idCamera, $cameraOptions, [
        'prompt' => Yii::t('pts', 'All Cameras'),
        'class' => 'form-control',
    ]) ?>
</div>

<?php Panel::end() ?>
<?php ActiveForm::end(); ?>

<?php Panel::begin(['title' => Yii::t('pts', 'Daily Plate Detections')]) ?>
<div id="chart-plates" style="min-height: 320px;"></div>
<?php Panel::end() ?>

<?php Panel::begin(['title' => Yii::t('pts', 'Daily Alerts')]) ?>
<div id="chart-alerts" style="min-height: 320px;"></div>
<?php Panel::end() ?>

<?php
$plateJson = json_encode($plateChartData, JSON_UNESCAPED_UNICODE);
$alertJson = json_encode($alertChartData, JSON_UNESCAPED_UNICODE);

$plateLabel = Yii::t('pts', 'Plate Detections');
$alertLabel = Yii::t('pts', 'Alerts');
$noDataMsg  = Yii::t('pts', 'No data available for the selected range.');

$js = <<<JS
(function () {
    var plateData = $plateJson;
    var alertData = $alertJson;

    function buildOptions(data, color, seriesLabel) {
        return {
            chart: {
                type: 'line',
                height: 300,
                zoom: { enabled: true, type: 'x', autoScaleYaxis: true },
                toolbar: {
                    show: true,
                    autoSelected: 'zoom',
                    tools: {
                        download: true,
                        selection: true,
                        zoom: true,
                        zoomin: true,
                        zoomout: true,
                        pan: true,
                        reset: true
                    }
                },
                animations: { enabled: true, speed: 400 }
            },
            series: [{ name: seriesLabel, data: data }],
            colors: [color],
            stroke: { curve: 'smooth', width: 3 },
            markers: { size: 4, hover: { size: 6 } },
            dataLabels: { enabled: false },
            xaxis: {
                type: 'datetime',
                labels: { format: 'dd MMM' }
            },
            yaxis: {
                min: 0,
                forceNiceScale: true,
                decimalsInFloat: 0,
                labels: {
                    formatter: function (val) { return Math.round(val); }
                }
            },
            tooltip: {
                x: { format: 'dd MMM yyyy' },
                y: { formatter: function (val) { return Math.round(val); } }
            },
            grid: { borderColor: '#e7e7e7', strokeDashArray: 4 },
            noData: { text: '$noDataMsg' }
        };
    }

    if (typeof ApexCharts === 'undefined') {
        console.error('ApexCharts library not loaded');
        return;
    }

    var plateChart = new ApexCharts(
        document.querySelector('#chart-plates'),
        buildOptions(plateData, '#3b82f6', '$plateLabel')
    );
    plateChart.render();

    var alertChart = new ApexCharts(
        document.querySelector('#chart-alerts'),
        buildOptions(alertData, '#ef4444', '$alertLabel')
    );
    alertChart.render();
})();
JS;

$this->registerJs($js);
?>