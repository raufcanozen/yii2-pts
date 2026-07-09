<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\widgets\DetailView;
use portalium\theme\widgets\Panel;


$this->title = $detection->plate_number;
$this->params['breadcrumbs'][] = [
    'label' => Yii::t('pts', 'Video Records'),
    'url' => ['index'],
];
$this->params['breadcrumbs'][] = $this->title;

$formatDateTime = function ($dbValue) {
    if (empty($dbValue)) return '-';
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})\s(\d{2}:\d{2}:\d{2})$/', $dbValue, $m)) {
        return $m[3] . '.' . $m[2] . '.' . $m[1] . ' ' . $m[4];
    }
    return $dbValue;
};

$streamUrl = Url::to(['stream', 'id' => $detection->id_detection]);
$offset = $segmentInfo['offset'] ?? 0;

$videoTag = $segmentInfo
    ? Html::tag('video', '', [
        'controls' => true,
        'autoplay' => true,
        'preload' => 'metadata',
        'src' => $streamUrl . '#t=' . $offset,
        'style' => 'width:100%;max-height:500px;background:#000;',
    ])
    : '-';
?>

<?php Panel::begin([
    'title' => Html::encode($this->title),
]) ?>

<?= DetailView::widget([
    'model' => $detection,
    'attributes' => [
        [
            'attribute' => 'plate_number',
            'label' => Yii::t('pts', 'Plate Number'),
        ],
        [
            'label' => Yii::t('pts', 'Camera'),
            'value' => $detection->camera->name ?? '-',
        ],
        [
            'label' => Yii::t('pts', 'Location'),
            'value' => $detection->location->name ?? '-',
        ],
        [
            'label' => Yii::t('pts', 'Detection Time'),
            'value' => $formatDateTime($detection->detection_time),
        ],
        [
            'label' => Yii::t('pts', 'Stream'),
            'format' => 'raw',
            'value' => $videoTag,
        ],
    ],
]) ?>

<?php Panel::end() ?>