<?php
namespace raufcanozen\pts\controllers\api;

use Yii;
use yii\filters\auth\HttpBearerAuth;
use yii\filters\Cors;
use yii\web\UnauthorizedHttpException;
use yii\web\ForbiddenHttpException;
use yii\web\UploadedFile;
use portalium\rest\ActiveController as RestActiveController;
use portalium\storage\models\Storage;
use raufcanozen\pts\models\PlateDetection;
use raufcanozen\pts\models\Camera;

class DetectionController extends RestActiveController
{
    public $modelClass = 'raufcanozen\pts\models\PlateDetection';

    const STORAGE_TAG_PREFIX = 'plate-detection:';

    public function behaviors()
    {
        $behaviors = parent::behaviors();

        $behaviors['corsFilter'] = [
            'class' => Cors::class,
            'cors' => [
                'Origin' => ['*'],
                'Access-Control-Request-Method' => ['GET', 'POST', 'PUT', 'PATCH', 'DELETE', 'OPTIONS', 'HEAD'],
                'Access-Control-Request-Headers' => ['*'],
                'Access-Control-Allow-Credentials' => null,
                'Access-Control-Max-Age' => 3600,
            ],
        ];

        $behaviors['authenticator'] = [
            'class' => HttpBearerAuth::class,
            'except' => ['options'],
        ];

        return $behaviors;
    }

    public function actions()
{
    $actions = parent::actions();
    unset($actions['create']);  // bizim manuel actionCreate kullanılacak
    return $actions;
}

public function actionCreate()
{
    // ----- Auth & Camera -----
    $user = Yii::$app->user->identity;
    if ($user === null) {
        throw new UnauthorizedHttpException('Invalid or missing access token.');
    }

    $camera = Camera::findOne(['id_user' => $user->id_user]);
    if ($camera === null) {
        throw new ForbiddenHttpException('No camera is associated with this user.');
    }

    if ((int)$camera->status !== Camera::STATUS_ACTIVE) {
        throw new ForbiddenHttpException('This camera is inactive.');
    }

    // ----- Manual multipart parse (Apache strips Content-Type) -----
    $parsed = $this->parseMultipartBody();

    $plateNumber = trim($parsed['fields']['plate_number'] ?? '');
    $imageFile   = $parsed['files']['image'] ?? null;

    // ----- Save Detection -----
    $detection = new PlateDetection();
    $detection->plate_number = $plateNumber;
    $detection->id_camera    = $camera->id_camera;
    $detection->id_location  = $camera->id_location;

    if (!$detection->save()) {
        Yii::$app->response->setStatusCode(422);
        return ['errors' => $detection->errors];
    }

    // ----- Image (if uploaded) -----
    if ($imageFile) {
        $this->saveImageToStorage($imageFile, $detection);
    }

    Yii::$app->response->setStatusCode(201);
    return $detection;
}

protected function parseMultipartBody()
{
    $rawBody = Yii::$app->request->getRawBody();
    $fields  = [];
    $files   = [];

    if (empty($rawBody)) {
        return ['fields' => $fields, 'files' => $files];
    }

    // Extract boundary from first line of raw body
    $firstNewline = strpos($rawBody, "\r\n");
    if ($firstNewline === false) {
        return ['fields' => $fields, 'files' => $files];
    }
    $firstLine = substr($rawBody, 0, $firstNewline);
    if (strpos($firstLine, '--') !== 0) {
        return ['fields' => $fields, 'files' => $files];
    }
    $boundary = substr($firstLine, 2);

    // Split into parts
    $parts = explode("--{$boundary}", $rawBody);

    foreach ($parts as $part) {
        $part = trim($part, "\r\n");
        if ($part === '' || $part === '--') {
            continue;
        }

        $sections = explode("\r\n\r\n", $part, 2);
        if (count($sections) < 2) {
            continue;
        }

        [$headerBlock, $body] = $sections;

        if (!preg_match('/name="([^"]+)"/', $headerBlock, $nameMatch)) {
            continue;
        }
        $name = $nameMatch[1];

        if (preg_match('/filename="([^"]+)"/', $headerBlock, $fileMatch)) {
            // File field
            $body = preg_replace('/\r\n$/', '', $body);

            $mime = 'application/octet-stream';
            if (preg_match('/Content-Type:\s*(\S+)/i', $headerBlock, $mimeMatch)) {
                $mime = $mimeMatch[1];
            }

            $tmpFile = tempnam(sys_get_temp_dir(), 'pts_upload_');
            file_put_contents($tmpFile, $body);

            $files[$name] = [
                'name'     => $fileMatch[1],
                'tmp_name' => $tmpFile,
                'type'     => $mime,
                'size'     => strlen($body),
            ];
        } else {
            // Text field
            $fields[$name] = $body;
        }
    }

    return ['fields' => $fields, 'files' => $files];
}
    
protected function saveImageToStorage(array $fileData, $detection)
{
    $allowedMimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($fileData['type'], $allowedMimes, true)) {
        Yii::warning('Invalid image mime: ' . $fileData['type'], __METHOD__);
        return false;
    }

    $extension = pathinfo($fileData['name'], PATHINFO_EXTENSION) ?: 'jpg';
    $name      = md5(uniqid('', true)) . '.' . strtolower($extension);

    $storageDir = Yii::getAlias('@app/../data');
    if (!is_dir($storageDir)) {
        @mkdir($storageDir, 0755, true);
    }
    $absolutePath = $storageDir . '/' . $name;

    if (!@copy($fileData['tmp_name'], $absolutePath)) {
        Yii::warning('Failed to save uploaded image', __METHOD__);
        return false;
    }
    @unlink($fileData['tmp_name']);

    $hashFile = md5_file($absolutePath);
    $title    = 'plate-detection:' . $detection->id_detection;

    try {
        Yii::$app->db->createCommand()->insert('storage_storage', [
            'type'         => 'file',
            'name'         => $name,
            'title'        => $title,
            'id_user'      => 1,
            'mime_type'    => $this->getMimeTypeId($fileData['type']),
            'hash_file'    => $hashFile,
            'thumbnail'    => 'thumb_' . $name,
            'access'       => 0,
            'access_count' => 0,
            'id_workspace' => 1,
            'date_create'  => date('Y-m-d H:i:s'),
            'date_update'  => date('Y-m-d H:i:s'),
        ])->execute();
    } catch (\Throwable $e) {
        Yii::warning('Storage DB insert failed: ' . $e->getMessage(), __METHOD__);
    }

    return true;
}

    protected function resolveWorkspaceId()
{
    $userId = Yii::$app->user->id ?: 1;

    try {
        
        $row = Yii::$app->db->createCommand(
            'SELECT id_workspace FROM {{%workspace_workspace}} WHERE id_user = :uid LIMIT 1',
            [':uid' => $userId]
        )->queryOne();

        if ($row && !empty($row['id_workspace'])) {
            return (int) $row['id_workspace'];
        }
    } catch (\Throwable $e) {
        Yii::warning('Workspace lookup failed: ' . $e->getMessage(), __METHOD__);
    }

    return 1; }

protected function getMimeTypeId($mimeType)
{
    try {
        $row = Yii::$app->db->createCommand(
            'SELECT id_mime FROM {{%storage_mime}} WHERE mime = :mime LIMIT 1',
            [':mime' => $mimeType]
        )->queryOne();
        if ($row && !empty($row['id_mime'])) {
            return (int) $row['id_mime'];
        }
    } catch (\Throwable $e) {
        Yii::warning('Mime lookup failed: ' . $e->getMessage(), __METHOD__);
    }

    
    static $map = [
        'image/jpeg' => 17,
        'image/jpg'  => 17,
        'image/png'  => 1,
        'image/gif'  => 2,
        'image/webp' => 18,
    ];
    return $map[$mimeType] ?? 17;
}

}

