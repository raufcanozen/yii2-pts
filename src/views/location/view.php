<?php

use yii\helpers\Html;
use yii\widgets\DetailView;
use portalium\theme\widgets\Panel;



$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('pts', 'Locations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="location-view">

    <p>
        <?php Panel::begin([
            'title' => Html::encode($this->title),
            'actions' => [
                'header' => [
                    Html::a('', ['update', 'id_location' => $model->id_location], [
                        'class' => 'fa fa-pencil btn btn-primary',
                        'title' => Yii::t('pts', 'Update')
                    ]),
                    Html::a('', ['delete', 'id_location' => $model->id_location], [
                        'class' => 'fa fa-trash btn btn-danger',
                        'title' => Yii::t('pts', 'Delete'),
                        'data' => [
                            'confirm' => Yii::t('pts', 'Are you sure you want to delete this item?'),
                            'method' => 'post',
                        ],
                    ]),
                ]
            ]
        ]) ?>
        <?= DetailView::widget([
            'model' => $model,
            'attributes' => [
                'name',
                'city',
                'district',
                'latitude',
                'longitude',
            ],
        ]) ?>
        <?php Panel::end() ?>
    </p>

</div>