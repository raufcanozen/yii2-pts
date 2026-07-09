<?php
namespace raufcanozen\pts\widgets;

use Yii;
use yii\base\Widget;
use yii\helpers\Html;
use raufcanozen\pts\assets\VideoAsset;


class VideoPlayer extends Widget
{
    public $recording = null;

    public function init()
    {
        parent::init();
        VideoAsset::register($this->view);
    }

    public function run()
    {
        if ($this->recording === null) {
            return $this->renderEmpty();
        }

        return $this->renderPlayer();
    }

    /**
     * Render empty state when no recording is selected
     */
    protected function renderEmpty()
    {
        $html = '<div class="card pts-video-player">';
        $html .= '  <div class="card-body text-center py-5">';
        $html .= '    <i class="fa fa-video-camera fa-3x text-muted mb-3"></i>';
        $html .= '    <h5 class="text-muted">' . Yii::t('pts', 'Video kaydı bulunamadı') . '</h5>';
        $html .= '    <p class="text-muted">' . Yii::t('pts', 'Lütfen filtreleme alanından kayıt seçiniz.') . '</p>';
        $html .= '  </div>';
        $html .= '</div>';

        return $html;
    }

    /**
     * Render video player with recording info
     */
    protected function renderPlayer()
    {
        $cameraName = $this->recording->camera->name ?? 'Unknown';
        $startTime = Yii::$app->formatter->asDatetime($this->recording->start_time, 'php:d.m.Y H:i:s');
        $resolution = $this->recording->resolution ?? '-';
        $status = $this->recording->status;

        $html = '<div class="card pts-video-player">';
        
        // Header with camera info
        $html .= '  <div class="card-header d-flex justify-content-between align-items-center">';
        $html .= '    <div>';
        $html .= '      <span class="status-dot ' . ($status == 'recording' ? 'live' : '') . '"></span>';
        $html .= '      <strong>' . Html::encode(strtoupper($cameraName)) . '</strong>';
        $html .= '      <span class="text-muted ms-2">' . ($status == 'recording' ? Yii::t('pts', 'CANLI KAYIT') : Yii::t('pts', 'KAYIT')) . '</span>';
        $html .= '    </div>';
        $html .= '    <div>';
        $html .= '      <i class="fa fa-expand text-muted me-2"></i>';
        $html .= '      <i class="fa fa-download text-muted"></i>';
        $html .= '    </div>';
        $html .= '  </div>';

        // Video placeholder area
        $html .= '  <div class="video-placeholder">';
        $html .= '    <div class="video-overlay-info">';
        $html .= '      <span class="datetime-badge">' . Html::encode($startTime) . '</span>';
        $html .= '    </div>';
        $html .= '    <div class="video-content">';
        $html .= '      <i class="fa fa-play-circle fa-5x text-white"></i>';
        $html .= '      <p class="text-white mt-3">' . Yii::t('pts', 'Video önizleme alanı') . '</p>';
        $html .= '    </div>';
        $html .= '    <div class="video-overlay-bottom">';
        $html .= '      <span class="badge bg-warning">' . Yii::t('pts', '45 FPS') . '</span>';
        $html .= '      <span class="badge bg-primary">' . Html::encode($resolution) . '</span>';
        $html .= '    </div>';
        $html .= '  </div>';

        // Player controls
        $html .= '  <div class="card-body player-controls">';
        $html .= '    <div class="progress-bar-custom mb-3">';
        $html .= '      <div class="progress-fill" style="width: 50%"></div>';
        $html .= '    </div>';
        $html .= '    <div class="d-flex justify-content-between align-items-center">';
        $html .= '      <div class="control-buttons">';
        $html .= '        <button type="button" class="btn btn-link"><i class="fa fa-step-backward"></i></button>';
        $html .= '        <button type="button" class="btn btn-link"><i class="fa fa-backward"></i></button>';
        $html .= '        <button type="button" class="btn btn-link play-btn"><i class="fa fa-pause"></i></button>';
        $html .= '        <button type="button" class="btn btn-link"><i class="fa fa-forward"></i></button>';
        $html .= '        <button type="button" class="btn btn-link"><i class="fa fa-step-forward"></i></button>';
        $html .= '      </div>';
        $html .= '      <div class="time-display text-muted">';
        $html .= '        <small>00:00:00 / 01:30:00</small>';
        $html .= '      </div>';
        $html .= '    </div>';
        $html .= '  </div>';

        $html .= '</div>';

        return $html;
    }
}