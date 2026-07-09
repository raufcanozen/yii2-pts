<?php

use raufcanozen\pts\models\Camera;
use yii\helpers\Url;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use portalium\theme\widgets\Panel;
use portalium\theme\widgets\GridView;
use portalium\theme\widgets\ActionColumn;


$this->title = Yii::t('pts', 'Cameras');
$this->params['breadcrumbs'][] = $this->title;

$locations = Yii::$app->location->getAllLocations();
$locationOptions = ArrayHelper::map($locations, 'id_location', 'name');
?>
<?php Panel::begin([
    'title' => Html::encode($this->title),
    'actions' => [
        'header' => [
            Html::a(
                '',
                ['create'],
                ['class' => 'fa fa-plus btn btn-success']
            ),
        ],
    ],
])?>
<?=
GridView::widget([
    'dataProvider' => $dataProvider,
    'filterModel' => $searchModel,
    'layout' => '{items}{summary}{pagesizer}{pager}',
    'columns' => [
        [
            'class' => 'portalium\grid\SerialColumn',
        ],
        [
            'attribute' => 'name',
            'label' => Yii::t('pts', 'Name'),
            'enableSorting' => false,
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
            'attribute' => 'camera_type',
            'label' => Yii::t('pts', 'Camera Type'),
            'enableSorting' => false,
        ],
        [
            'attribute' => 'status',
            'label' => Yii::t('pts', 'Status'),
            'value' => function ($model) {
                return $model->getStatusLabel();
            },
            'filter' => Camera::getStatusOptions(),
            'enableSorting' => false,
        ],
        [
            'class' => ActionColumn::class,
            'header' => Yii::t('pts', 'Actions'),
            'urlCreator' => function ($action, Camera $model, $key, $index, $column) {
                return Url::toRoute([$action, 'id_camera' => $model->id_camera]);
            }
        ],
    ],
])
?>
<?php Panel::end()?>