<?php

use raufcanozen\pts\models\Alert;
use yii\helpers\Html;
use portalium\theme\widgets\GridView;
use portalium\theme\widgets\ActionColumn;

$formatDateTime = function ($dbValue) {
    if (empty($dbValue)) {
        return '-';
    }
    if (preg_match('/^(\d{4})-(\d{2})-(\d{2})\s(\d{2}:\d{2}:\d{2})$/', $dbValue, $m)) {
        return $m[3] . '.' . $m[2] . '.' . $m[1] . ' ' . $m[4];
    }
    return $dbValue;
};

$formConfig = [
    'plate' => [
        'fields' => [
            ['attribute' => 'plate_number', 'label' => Yii::t('pts', 'Plate Number')],
            ['attribute' => 'dateFrom', 'label' => Yii::t('pts', 'Start Date'), 'type' => 'date'],
            ['attribute' => 'dateTo', 'label' => Yii::t('pts', 'End Date'), 'type' => 'date'],
        ],
    ],
    'alert' => [
        'fields' => [
            ['attribute' => 'alert_type', 'label' => Yii::t('pts', 'Alert Type'), 'type' => 'dropdown', 'options' => Alert::getTypeOptions()],
            ['attribute' => 'dateFrom', 'label' => Yii::t('pts', 'Start Date'), 'type' => 'date'],
            ['attribute' => 'dateTo', 'label' => Yii::t('pts', 'End Date'), 'type' => 'date'],
        ],
    ],
    'vehicle' => [
        'fields' => [
            ['attribute' => 'vehicle_brand', 'label' => Yii::t('pts', 'Brand')],
            ['attribute' => 'vehicle_type', 'label' => Yii::t('pts', 'Vehicle')],
            ['attribute' => 'vehicle_color', 'label' => Yii::t('pts', 'Color')],
            ['attribute' => 'dateFrom', 'label' => Yii::t('pts', 'Date'), 'type' => 'date'],
        ],
    ],
];

$config = $formConfig[$type];

$gridColumns = [
    'plate' => [
        ['class' => 'portalium\grid\SerialColumn'],
        ['attribute' => 'plate_number', 'label' => Yii::t('pts', 'Plate No'), 'enableSorting' => false],
        [
            'label' => Yii::t('pts', 'Location'),
            'value' => function ($model) { return $model->location->name ?? '-'; },
            'enableSorting' => false,
        ],
        [
            'label' => Yii::t('pts', 'Camera'),
            'value' => function ($model) { return $model->camera->name ?? '-'; },
            'enableSorting' => false,
        ],
        [
            'label' => Yii::t('pts', 'Vehicle'),
            'value' => function ($model) {
                $details = [];
                if ($model->vehicle_brand) $details[] = $model->vehicle_brand;
                if ($model->vehicle_type) $details[] = $model->vehicle_type;
                if ($model->vehicle_color) $details[] = '(' . $model->vehicle_color . ')';
                return implode(' ', $details) ?: '-';
            },
            'enableSorting' => false,
        ],
        [
            'attribute' => 'detection_time',
            'label' => Yii::t('pts', 'Time'),
            'value' => function ($model) use ($formatDateTime) {
                return $formatDateTime($model->detection_time);
            },
            'enableSorting' => false,
        ],
        [
            'class' => ActionColumn::class,
            'header' => Yii::t('pts', 'Actions'),
            'template' => '{view} {edit}',
            'buttons' => [
                'view' => function ($url, $model) {
                    return Html::a('<i class="fa fa-eye"></i>', ['view-plate', 'id' => $model->id_detection], [
                        'class' => 'btn btn-primary btn-sm',
                        'title' => Yii::t('pts', 'View'),
                    ]);
                },
                'edit' => function ($url, $model) {
                    return Html::a('<i class="fa fa-edit"></i>', ['edit-plate', 'id' => $model->id_detection], [
                        'class' => 'btn btn-warning btn-sm',
                        'title' => Yii::t('pts', 'Edit Vehicle Details'),
                    ]);
                },
            ],
        ],
    ],
    'alert' => [
        ['class' => 'portalium\grid\SerialColumn'],
        [
            'attribute' => 'alert_type',
            'label' => Yii::t('pts', 'Type'),
            'value' => function ($model) { return $model->getTypeLabel(); },
            'enableSorting' => false,
        ],
        [
            'label' => Yii::t('pts', 'Plate No'),
            'value' => function ($model) { return $model->detection->plate_number ?? '-'; },
            'enableSorting' => false,
        ],
        [
            'label' => Yii::t('pts', 'Location'),
            'value' => function ($model) { return $model->detection->location->name ?? '-'; },
            'enableSorting' => false,
        ],
        [
            'attribute' => 'status',
            'label' => Yii::t('pts', 'Status'),
            'value' => function ($model) { return $model->getStatusLabel(); },
            'enableSorting' => false,
        ],
        [
            'attribute' => 'date_create',
            'label' => Yii::t('pts', 'Date'),
            'value' => function ($model) use ($formatDateTime) {
                return $formatDateTime($model->date_create);
            },
            'enableSorting' => false,
        ],
        [
            'class' => ActionColumn::class,
            'header' => Yii::t('pts', 'Actions'),
            'template' => '{view} {delete}',
            'buttons' => [
                'view' => function ($url, $model) {
                    return Html::a('<i class="fa fa-eye"></i>', ['view-alert', 'id' => $model->id_alert], [
                        'class' => 'btn btn-primary btn-sm',
                        'title' => Yii::t('pts', 'View'),
                    ]);
                },
                'delete' => function ($url, $model) {
                    return Html::a('<i class="fa fa-trash"></i>', ['delete-alert', 'id' => $model->id_alert], [
                        'class' => 'btn btn-danger btn-sm',
                        'title' => Yii::t('pts', 'Delete'),
                        'data' => [
                            'confirm' => Yii::t('pts', 'Are you sure you want to delete this alert?'),
                            'method' => 'post',
                        ],
                    ]);
                },
            ],
        ],
    ],
    'vehicle' => [
        ['class' => 'portalium\grid\SerialColumn'],
        ['attribute' => 'plate_number', 'label' => Yii::t('pts', 'Plate No'), 'enableSorting' => false],
        ['attribute' => 'vehicle_brand', 'label' => Yii::t('pts', 'Brand'), 'enableSorting' => false],
        ['attribute' => 'vehicle_type', 'label' => Yii::t('pts', 'Vehicle'), 'enableSorting' => false],
        ['attribute' => 'vehicle_color', 'label' => Yii::t('pts', 'Color'), 'enableSorting' => false],
        [
            'label' => Yii::t('pts', 'Location'),
            'value' => function ($model) { return $model->location->name ?? '-'; },
            'enableSorting' => false,
        ],
        [
            'attribute' => 'detection_time',
            'label' => Yii::t('pts', 'Time'),
            'value' => function ($model) use ($formatDateTime) {
                return $formatDateTime($model->detection_time);
            },
            'enableSorting' => false,
        ],
        [
            'class' => ActionColumn::class,
            'header' => Yii::t('pts', 'Actions'),
            'template' => '{view} {edit}',
            'buttons' => [
                'view' => function ($url, $model) {
                    return Html::a('<i class="fa fa-eye"></i>', ['view-plate', 'id' => $model->id_detection], [
                        'class' => 'btn btn-primary btn-sm',
                        'title' => Yii::t('pts', 'View'),
                    ]);
                },
                'edit' => function ($url, $model) {
                    return Html::a('<i class="fa fa-edit"></i>', ['edit-plate', 'id' => $model->id_detection], [
                        'class' => 'btn btn-warning btn-sm',
                        'title' => Yii::t('pts', 'Edit Vehicle Details'),
                    ]);
                },
            ],
        ],
    ],
];
?>

<?php foreach ($config['fields'] as $field): ?>
    <?php if (($field['type'] ?? 'text') === 'dropdown'): ?>
        <?= $form->field($searchModel, $field['attribute'])->dropDownList(
            $field['options'],
            ['prompt' => Yii::t('pts', 'Select...')]
        )->label($field['label']) ?>
    <?php elseif (($field['type'] ?? 'text') === 'date'): ?>
        <?= $form->field($searchModel, $field['attribute'])->textInput([
            'type' => 'date',
        ])->label($field['label']) ?>
    <?php else: ?>
        <?= $form->field($searchModel, $field['attribute'])->textInput()
            ->label($field['label']) ?>
    <?php endif; ?>
<?php endforeach; ?>

<div class="form-group text-end">
    <?= Html::submitButton(Yii::t('pts', 'Search'), ['class' => 'btn btn-success']) ?>
</div>

<hr>

<h5><?= Yii::t('pts', 'Search Results') ?></h5>

<?= GridView::widget([
    'dataProvider' => $dataProvider,
    'layout' => '{items}{summary}{pagesizer}{pager}',
    'columns' => $gridColumns[$type],
]) ?>