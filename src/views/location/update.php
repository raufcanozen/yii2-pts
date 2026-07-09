<?php
use yii\helpers\Html;


$this->title = Yii::t('pts', 'Update Location: {name}', [
    'name' => $model->name,
]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('pts', 'Locations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->name, 'url' => ['view', 'id_location' => $model->id_location]];
$this->params['breadcrumbs'][] = Yii::t('pts', 'Update');
?>
<div class="location-update">

    <?= $this->render('_form', [
        'model' => $model,
    ]) ?>

</div>