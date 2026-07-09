<?php
namespace raufcanozen\pts\components;

use Yii;
use yii\base\Component;
use raufcanozen\pts\models\Camera;

class RecordingComponent extends Component
{
    public $ffmpegBinary = 'ffmpeg';
    public $recordingsPath;
    public $segmentDuration = 60;
    public $retentionDays = 7;

    public function init()
    {
        parent::init();
        if ($this->recordingsPath === null) {
            $this->recordingsPath = Yii::getAlias('@app/../data/recordings');
        }
        if (!is_dir($this->recordingsPath)) {
            @mkdir($this->recordingsPath, 0755, true);
        }
    }

    public function shouldRecord(Camera $camera): bool
    {
        return (int) $camera->status === Camera::STATUS_ACTIVE
            && !empty($camera->rtsp_url);
    }

    public function isRecording(Camera $camera): bool
    {
        $pidFile = $this->getPidFile($camera);
        if (!file_exists($pidFile)) {
            return false;
        }
        $pid = (int) trim(file_get_contents($pidFile));
        if ($pid <= 0) {
            return false;
        }
        return $this->isProcessRunning($pid);
    }

    public function isFfmpegAvailable(): bool
    {
        $output = @shell_exec($this->ffmpegBinary . ' -version 2>&1');
        return $output !== null && stripos($output, 'ffmpeg version') !== false;
    }

    public function startRecording(Camera $camera): bool
    {
        if ($this->isRecording($camera)) {
            return true; // already running
        }

        if (!$this->isFfmpegAvailable()) {
            Yii::error('ffmpeg binary not available', 'pts.recording');
            return false;
        }

        if (empty($camera->rtsp_url)) {
            Yii::warning("Camera #{$camera->id_camera} has no rtsp_url", 'pts.recording');
            return false;
        }


        $cameraDir = $this->getCameraDir($camera);
        if (!is_dir($cameraDir) && !@mkdir($cameraDir, 0755, true)) {
            Yii::error("Failed to create $cameraDir", 'pts.recording');
            return false;
        }

        $segmentPattern = $cameraDir . '/%Y-%m-%d_%H-%M-%S.mp4';
        $logFile = $this->getLogFile($camera);
        $pidFile = $this->getPidFile($camera);

        $ffmpegCmd = sprintf(
            '%s -rtsp_transport tcp -i %s -c copy -map 0 -f segment'
            . ' -segment_time %d -segment_format mp4 -reset_timestamps 1'
            . ' -strftime 1 %s',
            $this->ffmpegBinary,
            escapeshellarg($camera->rtsp_url),
            $this->segmentDuration,
            escapeshellarg($segmentPattern)
        );

        $fullCmd = sprintf(
            'nohup %s > %s 2>&1 & echo $! > %s',
            $ffmpegCmd,
            escapeshellarg($logFile),
            escapeshellarg($pidFile)
        );

        @shell_exec($fullCmd);
        usleep(200000); 
        if ($this->isRecording($camera)) {
            Yii::info("Started recording cam_{$camera->id_camera}", 'pts.recording');
            return true;
        }

        Yii::error("Failed to start ffmpeg for cam_{$camera->id_camera}", 'pts.recording');
        @unlink($pidFile);
        return false;
    }

    public function stopRecording(Camera $camera): bool
    {
        $pidFile = $this->getPidFile($camera);
        if (!file_exists($pidFile)) {
            return true; // already stopped
        }

        $pid = (int) trim(file_get_contents($pidFile));

        if ($pid > 0 && $this->isProcessRunning($pid)) {
      
            $this->killProcess($pid, 15);
            usleep(500000); 

            if ($this->isProcessRunning($pid)) {
                $this->killProcess($pid, 9);
            }
        }

        @unlink($pidFile);
        Yii::info("Stopped recording cam_{$camera->id_camera}", 'pts.recording');
        return true;
    }

    public function syncCamera(Camera $camera): string
    {
        $should = $this->shouldRecord($camera);
        $isNow = $this->isRecording($camera);

        if ($should && !$isNow) {
            return $this->startRecording($camera) ? 'started' : 'failed';
        }
        if (!$should && $isNow) {
            return $this->stopRecording($camera) ? 'stopped' : 'failed';
        }
        return 'unchanged';
    }

    public function syncAll(): array
    {
        $stats = ['started' => 0, 'stopped' => 0, 'unchanged' => 0, 'failed' => 0];
        $cameras = Camera::find()->all();

        foreach ($cameras as $camera) {
            $result = $this->syncCamera($camera);
            $stats[$result]++;
        }

        return $stats;
    }
    /**
     * Delete recording segments older than retentionDays.
     * Returns number of files removed.
     */
    public function cleanOldRecordings(): int
    {
        if (!is_dir($this->recordingsPath)) {
            return 0;
        }

        $deleted = 0;
        $cutoff = time() - ($this->retentionDays * 86400);

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator(
                $this->recordingsPath,
                \RecursiveDirectoryIterator::SKIP_DOTS
            )
        );

        foreach ($iterator as $file) {
            if ($file->isFile()
                && in_array(strtolower($file->getExtension()), ['mp4', 'ts'])
                && $file->getMTime() < $cutoff
            ) {
                if (@unlink($file->getPathname())) {
                    $deleted++;
                }
            }
        }

        return $deleted;
    }

    public function getCameraDir(Camera $camera): string
    {
        return $this->recordingsPath . '/cam_' . $camera->id_camera;
    }

    public function getPidFile(Camera $camera): string
    {
        return $this->recordingsPath . '/cam_' . $camera->id_camera . '.pid';
    }

    public function getLogFile(Camera $camera): string
    {
        return $this->recordingsPath . '/cam_' . $camera->id_camera . '.log';
    }

    protected function isProcessRunning(int $pid): bool
    {
        if ($pid <= 0) return false;
        if (function_exists('posix_kill')) {
            return @posix_kill($pid, 0);
        }
        // Fallback for systems without POSIX extension
        return file_exists("/proc/$pid");
    }

    protected function killProcess(int $pid, int $signal): bool
    {
        if (function_exists('posix_kill')) {
            return @posix_kill($pid, $signal);
        }
        @exec("kill -$signal $pid 2>/dev/null");
        return true;
    }
}