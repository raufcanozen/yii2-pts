<?php
use raufcanozen\pts\models\Camera;
use yii\helpers\Html;
use yii\helpers\ArrayHelper;
use portalium\theme\widgets\Panel;
use portalium\theme\widgets\ActiveForm;


$locations = Yii::$app->location->getAllLocations();
$locationOptions = ArrayHelper::map($locations, 'id_location', 'name');
?>

<div class="camera-form">

    <?php $form = ActiveForm::begin(); ?>
    <?php Panel::begin([
        'title' => ($model->isNewRecord) ? Yii::t('pts', 'Create Camera') : $model->name,
        'actions' => [
            'header' => [],
            'footer' => [
                ($model->isNewRecord) ? Html::submitButton(Yii::t('pts', 'Save'), ['class' => 'btn btn-success']) :
                Html::submitButton(Yii::t('pts', 'Update'), ['class' => 'btn btn-primary'])
            ]
        ]
    ]) ?>

   <?= $form->field($model, 'rtsp_url')->textInput([
    'maxlength' => true,
    'placeholder' => 'rtsp://kullanici:sifre@192.168.x.x/stream',])?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'id_location')->dropDownList($locationOptions, [
        'prompt' => Yii::t('pts', 'Select location...'),
    ]) ?>

    <?= $form->field($model, 'camera_type')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'status')->dropDownList(Camera::getStatusOptions()) ?>

    <?php Panel::end() ?>
    <?php ActiveForm::end(); ?>

</div>