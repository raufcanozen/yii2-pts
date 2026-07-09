<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use portalium\theme\widgets\Panel;


$this->title = Yii::t('pts', '{plate}', ['plate' => $model->plate_number]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('pts', 'Advanced Search'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;

\yii\web\YiiAsset::register($this);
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
<div class="plate-detection-view">
    <?php Panel::begin([
        'title' => Html::encode($this->title),
        'actions' => [
            'header' => [],
            'footer' => [
                Html::a(Yii::t('pts', 'Edit Vehicle Details'), ['edit-plate', 'id' => $model->id_detection], ['class' => 'btn btn-primary float-end']),
            ]
        ]
    ]) ?>
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            'plate_number',
            [
                'attribute' => 'id_location',
                'label' => Yii::t('pts', 'Location'),
                'value' => $model->location->name ?? '-',
            ],
            [
                'attribute' => 'id_camera',
                'label' => Yii::t('pts', 'Camera'),
                'value' => $model->camera->name ?? '-',
            ],
            [
                'attribute' => 'vehicle_brand',
                'label' => Yii::t('pts', 'Brand'),
                'value' => $model->vehicle_brand ?: '-',
            ],
            [
                'attribute' => 'vehicle_type',
                'label' => Yii::t('pts', 'Vehicle Type'),
                'value' => $model->vehicle_type ?: '-',
            ],
            [
                'attribute' => 'vehicle_color',
                'label' => Yii::t('pts', 'Color'),
                'value' => $model->vehicle_color ?: '-',
            ],
            [
                'attribute' => 'detection_time',
                'label' => Yii::t('pts', 'Detection Time'),
                'value' => $formatDateTime($model->detection_time),
            ],
        ],
    ]) ?>
    <?php Panel::end() ?>
</div>