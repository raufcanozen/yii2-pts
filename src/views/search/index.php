<?php

use yii\helpers\Html;
use yii\helpers\Url;
use raufcanozen\pts\assets\SearchAsset;
use portalium\theme\widgets\ActiveForm;
use portalium\theme\widgets\Panel;

SearchAsset::register($this);

$this->title = Yii::t('pts', 'Advanced Search');
$this->params['breadcrumbs'][] = $this->title;



$searchGroup = [
    'plate' => [
        'label' => Yii::t('pts', 'Plates'),
        'searchModel' => $plateSearchModel,
        'dataProvider' => $plateDataProvider,
    ],
    'alert' => [
        'label' => Yii::t('pts', 'Alerts'),
        'searchModel' => $alertSearchModel,
        'dataProvider' => $alertDataProvider,
    ],
    'vehicle' => [
        'label' => Yii::t('pts', 'Vehicle'),
        'searchModel' => $vehicleSearchModel,
        'dataProvider' => $vehicleDataProvider,
    ],
];
?>
<?php $form = ActiveForm::begin(['action' => Url::to(['search/index']), 'id' => 'search-form', 'method' => 'get']); ?>
<?= Html::hiddenInput('tab', $activeTab, ['id' => 'active-tab']) ?>
<?php Panel::begin([
    'title' => $this->title,
    
]) ?>

<?php
$tabsData = [];
foreach ($searchGroup as $type => $data) {
    $tabsData[] = [
        'label' => $data['label'],
        'content' => $this->render('_search', [
            'type' => $type,
            'searchModel' => $data['searchModel'],
            'dataProvider' => $data['dataProvider'],
            'form' => $form,
        ]),
        'active' => ($activeTab === $type),
        'options' => ['id' => 'tab-pane-' . $type],
        'linkOptions' => ['data-tab' => $type],
    ];
}

echo \portalium\theme\widgets\Tabs::widget([
    'items' => $tabsData,
    'options' => [
        'class' => 'nav-tabs-custom', 'style' => 'margin-bottom: 10px;'
    ],
    'id' => 'search-tabs',
]);
?>
<?php Panel::end() ?>
<?php ActiveForm::end(); ?>

<?php
$js = <<<JS

  
    $('#search-tabs a').on('click', function (e) {
        var tabName = $(this).data('tab');
        if (tabName) {
            $('#active-tab').val(tabName);
        }
    });


    $('#search-form').on('submit', function () {
        $(this).find('input, select, textarea').each(function () {
            var name = $(this).attr('name');
            if (!name) return;

            if (name === 'tab' || name === 'per-page' || name === 'page') return;
            if ($(this).val() === '' || $(this).val() === null) {
                $(this).prop('disabled', true);
            }
        });
    });

    function updatePaginationLinks() {
        var activeTab = $('#active-tab').val();
        if (!activeTab) return;
        $('.tab-pane.active a').each(function() {
            var href = $(this).attr('href');
            if (href && href.indexOf('?') !== -1 && href.indexOf('tab=') === -1) {
                var separator = href.indexOf('?') !== -1 ? '&' : '?';
                $(this).attr('href', href + separator + 'tab=' + activeTab);
            }
        });
    }
    updatePaginationLinks();
    $('#search-tabs a').on('shown.bs.tab', updatePaginationLinks);

JS;
$this->registerJs($js);
?>