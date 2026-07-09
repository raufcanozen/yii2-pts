<?php

use raufcanozen\pts\models\Alert;
use yii\helpers\Html;
use yii\widgets\DetailView;
use portalium\theme\widgets\Panel;

$plateNumber = $model->detection->plate_number ?? '-';

$this->title = Yii::t('pts', '{plate}', ['plate' => $plateNumber]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('pts', 'Advanced Search'), 'url' => ['alert']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="alert-view">

    <?php Panel::begin([
        'title' => Html::encode($this->title),
        'actions' => [
            'header' => [
                Html::a('', ['delete-alert', 'id' => $model->id_alert], [
                    'class' => 'fa fa-trash btn btn-danger',
                    'title' => Yii::t('pts', 'Delete'),
                    'data' => [
                        'confirm' => Yii::t('pts', 'Are you sure you want to delete this alert?'),
                        'method' => 'post',
                    ],
                ]),
            ]
        ]
    ]) ?>
    <?= DetailView::widget([
        'model' => $model,
        'attributes' => [
            [
                'attribute' => 'alert_type',
                'label' => Yii::t('pts', 'Type'),
                'value' => $model->getTypeLabel(),
            ],
            [
                'label' => Yii::t('pts', 'Plate Number'),
                'value' => $plateNumber,
            ],
            [
                'label' => Yii::t('pts', 'Location'),
                'value' => $model->detection->location->name ?? '-',
            ],
            [
                'label' => Yii::t('pts', 'Camera'),
                'value' => $model->detection->camera->name ?? '-',
            ],
            [
                'label' => Yii::t('pts', 'Vehicle'),
                'value' => function () use ($model) {
                    if (!$model->detection) return '-';
                    $details = [];
                    if ($model->detection->vehicle_brand) $details[] = $model->detection->vehicle_brand;
                    if ($model->detection->vehicle_type) $details[] = $model->detection->vehicle_type;
                    if ($model->detection->vehicle_color) $details[] = '(' . $model->detection->vehicle_color . ')';
                    return implode(' ', $details) ?: '-';
                },
            ],
            [
                'attribute' => 'status',
                'label' => Yii::t('pts', 'Status'),
                'value' => $model->getStatusLabel(),
            ],
            [
                'attribute' => 'date_create',
                'label' => Yii::t('pts', 'Date'),
                'format' => ['datetime', 'php:d.m.Y H:i:s'],
            ],
        ],
    ]) ?>
    <?php Panel::end() ?>

</div>