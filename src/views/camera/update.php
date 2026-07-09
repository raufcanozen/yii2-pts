<?php
use yii\helpers\Html;

$this->title = Yii::t('pts', 'Update Camera: {name}', [
    'name' => $model->name,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('pts', 'Cameras'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id_camera' => $model->id_camera]];
$this->params['breadcrumbs'][] = Yii::t('pts', 'Update');
?>
<div class="camera-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>