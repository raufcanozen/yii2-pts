<?php

use raufcanozen\pts\models\Location;
use yii\helpers\Url;
use yii\helpers\Html;
use portalium\theme\widgets\Panel;
use portalium\theme\widgets\GridView;
use portalium\theme\widgets\ActionColumn;

$this->title = Yii::t('pts', 'Locations');
$this->params['breadcrumbs'][] = $this->title;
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
            'attribute' => 'city',
            'label' => Yii::t('pts', 'City'),
            'enableSorting' => false,
        ],
        [
            'attribute' => 'district',
            'label' => Yii::t('pts', 'District'),
            'enableSorting' => false,
        ],
        [
            'class' => ActionColumn::class,
            'header' => Yii::t('pts', 'Actions'),
            'urlCreator' => function ($action, Location $model, $key, $index, $column) {
                return Url::toRoute([$action, 'id_location' => $model->id_location]);
            }
        ],
    ],
])
?>
<?php Panel::end()?>