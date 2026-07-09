<?php

use yii\helpers\Html;
use portalium\theme\widgets\Panel;
use portalium\theme\widgets\ActiveForm;

?>

<div class="location-form">

    <?php $form = ActiveForm::begin(); ?>
    <?php Panel::begin([
        'title' => ($model->isNewRecord) ? Yii::t('pts', 'Create Location') : $model->name,
        'actions' => [
            'header' => [],
            'footer' => [
                ($model->isNewRecord) ? Html::submitButton(Yii::t('pts', 'Save'), ['class' => 'btn btn-success']) :
                Html::submitButton(Yii::t('pts', 'Update'), ['class' => 'btn btn-primary'])
            ]
        ]
    ]) ?>

    <?= $form->field($model, 'name')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'city')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'district')->textInput(['maxlength' => true]) ?>

    <?= $form->field($model, 'latitude')->textInput() ?>

    <?= $form->field($model, 'longitude')->textInput() ?>

    <?php Panel::end() ?>
    <?php ActiveForm::end(); ?>

</div>