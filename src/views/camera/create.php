<?php

$this->title = Yii::t('pts', 'Create Camera');
$this->params['breadcrumbs'][] = ['label' => Yii::t('pts', 'Cameras'), 'url' => ['index']];
$this->params['breadcrumbs'][] = $this->title;
?>
<?=
$this->render('_form', [
    'model' => $model,
]);