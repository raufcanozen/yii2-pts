<?php

$this->title = Yii::t('pts', 'Create Location');
$this->params['breadcrumbs'][] = ['label' => Yii::t('pts', 'Locations'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?=
$this->render('_form', [
    'model' => $model,
]);