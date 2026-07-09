<?php
namespace raufcanozen\pts\widgets;

use Yii;
use yii\base\Widget;
use yii\helpers\Html;
use raufcanozen\pts\assets\DashboardAsset;

/**
 * StatsCard Widget
 * DigiNova style stat cards: icon on left, title (top-right) + number (bottom-right)
 */
class StatsCard extends Widget
{
    public $stats = [];
    
    public $showCards = ['cameras', 'locations', 'plates', 'alerts'];
    
    public $cardColors = [
        'cameras' => 'card-blue',
        'locations' => 'card-green',
        'plates' => 'card-dark',
        'alerts' => 'card-red',
    ];
    
    public $cardTitles = [];
    
    public $cardIcons = [
        'cameras' => 'fa fa-video-camera',
        'locations' => 'fa fa-map-marker',
        'plates' => 'fa fa-car',
        'alerts' => 'fa fa-exclamation-triangle',
    ];

    public function init()
    {
        parent::init();
        
        DashboardAsset::register($this->view);
        
        if (empty($this->cardTitles)) {
            $this->cardTitles = [
                'cameras' => Yii::t('pts', 'Cameras Active'),
                'locations' => Yii::t('pts', 'Locations'),
                'plates' => Yii::t('pts', 'Weekly Plates'),
                'alerts' => Yii::t('pts', 'Recent Alerts'),
            ];
        }
    }

    public function run()
    {
        return $this->renderCards();
    }

    protected function renderCards()
    {
        $html = '<div class="row pts-stats-widget">';

        foreach ($this->showCards as $cardType) {
            $count = $this->stats[$cardType] ?? 0;
            $html .= $this->renderCard($cardType, $count);
        }

        $html .= '</div>';

        return $html;
    }

    protected function renderCard($type, $count)
    {
        $cardColor = $this->cardColors[$type] ?? 'card-gray';
        $title = $this->cardTitles[$type] ?? ucfirst($type);
        $icon = $this->cardIcons[$type] ?? 'fa fa-circle';

        $html = '<div class="col-md-3">';
        $html .= '  <div class="pts-stat-card ' . $cardColor . '">';
        $html .= '    <div class="stat-icon">';
        $html .= '      <i class="' . $icon . '"></i>';
        $html .= '    </div>';
        $html .= '    <div class="stat-content">';
        $html .= '      <div class="stat-title">' . Html::encode($title) . '</div>';
        $html .= '      <div class="stat-number">' . Html::encode(number_format($count)) . '</div>';
        $html .= '    </div>';
        $html .= '  </div>';
        $html .= '</div>';

        return $html;
    }
}