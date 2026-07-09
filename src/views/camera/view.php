<?php
use yii\helpers\Html;
use yii\widgets\DetailView;
use portalium\theme\widgets\Panel;



$this->title = $model->name;
$this->params['breadcrumbs'][] = ['label' => Yii::t('pts', 'Cameras'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
\yii\web\YiiAsset::register($this);
?>
<div class="camera-view">

    <p>
        <?php Panel::begin([
            'title' => Html::encode($this->title),
            'actions' => [
                'header' => [
                    Html::a('', ['update', 'id_camera' => $model->id_camera], [
                        'class' => 'fa fa-pencil btn btn-primary',
                        'title' => Yii::t('pts', 'Update')
                    ]),
                    Html::a('', ['delete', 'id_camera' => $model->id_camera], [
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
                [
                    'attribute' => 'id_location',
                    'label' => Yii::t('pts', 'Location'),
                    'value' => $model->location->name ?? '-',
                ],
                'camera_type',
                [
                    'attribute' => 'status',
                    'value' => $model->getStatusLabel(),
                ],
            ],
        ]) ?>
        <?php Panel::end() ?>
    </p>

</div>