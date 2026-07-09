<?php
use yii\helpers\Html;
use yii\helpers\Url;
use portalium\theme\widgets\ActiveForm;
use portalium\theme\widgets\Panel;

/* @var $this yii\web\View */
/* @var $model raufcanozen\pts\models\PlateDetection */

$this->title = Yii::t('pts', 'Edit Vehicle Details: {plate}', ['plate' => $model->plate_number]);
$this->params['breadcrumbs'][] = ['label' => Yii::t('pts', 'Advanced Search'), 'url' => ['index']];
$this->params['breadcrumbs'][] = ['label' => $model->plate_number, 'url' => ['view-plate', 'id' => $model->id_detection]];
$this->params['breadcrumbs'][] = Yii::t('pts', 'Edit');

$formatDateTime = function ($dbValue) {
    if (empty($dbValue)) {
        return '-';
    }
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})\s(\d{2}:\d{2}:\d{2})$/', $dbValue, $m)) {
        return $m[3] . '.' . $m[2] . '.' . $m[1] . ' ' . $m[4];
    }
    return $dbValue;
};
?>

<div class="plate-detection-edit">
    <?php $form = ActiveForm::begin([
        'id' => 'edit-plate-form',
        'method' => 'post',
    ]); ?>

    <?php Panel::begin([
        'title' => Html::encode($this->title),
        'actions' => [
            'header' => [],
            'footer' => [
                Html::submitButton(Yii::t('pts', 'Save Changes'), ['class' => 'btn btn-success float-end']),
            ]
        ]
    ]) ?>

    <h6 class="text-muted mb-3"><?= Yii::t('pts', 'Read-only Information') ?></h6>

    <div class="row mb-3">
        <div class="col-md-6">
            <label class="form-label"><?= Yii::t('pts', 'Plate Number') ?></label>
            <input type="text" class="form-control" value="<?= Html::encode($model->plate_number) ?>" disabled>
        </div>
        <div class="col-md-6">
            <label class="form-label"><?= Yii::t('pts', 'Detection Time') ?></label>
            <input type="text" class="form-control" value="<?= Html::encode($formatDateTime($model->detection_time)) ?>" disabled>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-md-6">
            <label class="form-label"><?= Yii::t('pts', 'Location') ?></label>
            <input type="text" class="form-control" value="<?= Html::encode($model->location->name ?? '-') ?>" disabled>
        </div>
        <div class="col-md-6">
            <label class="form-label"><?= Yii::t('pts', 'Camera') ?></label>
            <input type="text" class="form-control" value="<?= Html::encode($model->camera->name ?? '-') ?>" disabled>
        </div>
    </div>

    <hr>

    <h6 class="text-muted mb-3"><?= Yii::t('pts', 'Editable Vehicle Details') ?></h6>

    <?= $form->field($model, 'vehicle_brand')
        ->textInput(['maxlength' => true, 'placeholder' => Yii::t('pts', 'e.g. BMW, Mercedes, Renault')])
        ->label(Yii::t('pts', 'Vehicle Brand')) ?>

    <?= $form->field($model, 'vehicle_type')
        ->textInput(['maxlength' => true, 'placeholder' => Yii::t('pts', 'e.g. Sedan, SUV, Van')])
        ->label(Yii::t('pts', 'Vehicle Type')) ?>

    <?= $form->field($model, 'vehicle_color')
        ->textInput(['maxlength' => true, 'placeholder' => Yii::t('pts', 'e.g. Mavi, Siyah, Beyaz')])
        ->label(Yii::t('pts', 'Vehicle Color')) ?>

    <?php Panel::end() ?>

    <?php ActiveForm::end(); ?>
</div>