<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\helpers\ArrayHelper;
use portalium\theme\widgets\Panel;
use portalium\theme\widgets\GridView;
use portalium\theme\widgets\ActiveForm;
use portalium\theme\widgets\ActionColumn;

/* @var $this yii\web\View */
/* @var $searchModel raufcanozen\pts\models\PlateDetectionSearch */
/* @var $dataProvider yii\data\ActiveDataProvider */

$this->title = Yii::t('pts', 'Video Records');
$this->params['breadcrumbs'][] = $this->title;

$formatDateTime = function ($dbValue) {
    if (empty($dbValue)) return '-';
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})\s(\d{2}:\d{2}:\d{2})$/', $dbValue, $m)) {
        return $m[3] . '.' . $m[2] . '.' . $m[1] . ' ' . $m[4];
    }
    return $dbValue;
};

$cameras = Yii::$app->camera->getActiveCameras();
$cameraOptions = ArrayHelper::map($cameras, 'id_camera', 'name');
?>

<?php $form = ActiveForm::begin([
    'id' => 'video-search-form',
    'method' => 'get',
    'action' => Url::to(['video/index']),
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

<?= $form->field($searchModel, 'plate_number')
    ->textInput()
    ->label(Yii::t('pts', 'Plate Number')) ?>

<?= $form->field($searchModel, 'id_camera')
    ->dropDownList($cameraOptions, ['prompt' => Yii::t('pts', 'All Cameras')])
    ->label(Yii::t('pts', 'Camera')) ?>

<?= $form->field($searchModel, 'dateFrom')
    ->textInput(['type' => 'date'])
    ->label(Yii::t('pts', 'Start Date')) ?>

<?= $form->field($searchModel, 'dateTo')
    ->textInput(['type' => 'date'])
    ->label(Yii::t('pts', 'End Date')) ?>

<?php Panel::end() ?>

<?php ActiveForm::end(); ?>

<?php Panel::begin([
    'title' => Yii::t('pts', 'Detections'),
]) ?>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'layout' => '{items}{summary}{pagesizer}{pager}',
    'columns' => [
        ['class' => 'portalium\grid\SerialColumn'],
        [
            'attribute' => 'plate_number',
            'label' => Yii::t('pts', 'Plate No'),
            'enableSorting' => false,
        ],
        [
            'label' => Yii::t('pts', 'Camera'),
            'value' => function ($model) {
                return $model->camera->name ?? '-';
            },
            'enableSorting' => false,
        ],
        [
            'label' => Yii::t('pts', 'Location'),
            'value' => function ($model) {
                return $model->location->name ?? '-';
            },
            'enableSorting' => false,
        ],
        [
            'attribute' => 'detection_time',
            'label' => Yii::t('pts', 'Date Time'),
            'value' => function ($model) use ($formatDateTime) {
                return $formatDateTime($model->detection_time);
            },
            'enableSorting' => false,
        ],
        [
            'class' => ActionColumn::class,
            'header' => Yii::t('pts', 'Actions'),
            'template' => '{play}',
            'buttons' => [
                'play' => function ($url, $model) {
                    return Html::a(
                        '<i class="fa fa-play"></i>',
                        ['play', 'id' => $model->id_detection],
                        [
                            'class' => 'btn btn-primary btn-sm',
                            'title' => Yii::t('pts', 'Play Video'),
                        ]
                    );
                },
            ],
        ],
    ],
]) ?>

<?php Panel::end() ?>