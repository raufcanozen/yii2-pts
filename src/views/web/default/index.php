<?php

use raufcanozen\pts\models\VehicleDetection;
use yii\helpers\Html;
use yii\helpers\Url;
use yii\grid\ActionColumn;
use yii\grid\GridView;

/** @var yii\web\View $this */
/** @var app\models\VehicleDetection $model */

$this->title = $model->plate_number;
$this->params['breadcrumbs'][] = ['label' => 'Dashboard', 'url' => ['dashboard/index']];
$this->params['breadcrumbs'][] = $this->title;
?>

<div class="vehicle-view container-fluid">

    <h3 class="mb-4"><?= Html::encode($this->title) ?></h3>

    <div class="row">

        <!-- LEFT: VEHICLE INFO -->
        <div class="col-md-8">
            <div class="card mb-4">
                <div class="card-header">
                    <b>Vehicle Information</b>
                </div>

                <div class="card-body">

                    <table class="table table-bordered">
                        <tr>
                            <th>Plate Number</th>
                            <td><?= Html::encode($model->plate_number) ?></td>
                        </tr>

                        <tr>
                            <th>Vehicle Details</th>
                            <td><?= Html::encode($model->vehicle_info) ?></td>
                        </tr>

                        <tr>
                            <th>Detection Time</th>
                            <td><?= date('d.m.Y H:i:s', strtotime($model->created_at)) ?></td>
                        </tr>

                        <tr>
                            <th>Status</th>
                            <td>
                                <?php if ($model->is_alert): ?>
                                    <span class="badge bg-danger">Alert</span>
                                <?php else: ?>
                                    <span class="badge bg-success">Normal</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>

                </div>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="mb-3">
                <?= Html::a('Back to Dashboard', ['dashboard/index'], ['class' => 'btn btn-secondary']) ?>
            </div>
        </div>

        <!-- RIGHT: CAMERA + LOCATION -->
        <div class="col-md-4">

            <div class="card mb-3">
                <div class="card-header">
                    <b>Camera Info</b>
                </div>

                <div class="card-body">
                    <p><b>Name:</b> <?= $model->camera->name ?? '-' ?></p>
                    <p><b>Code:</b> <?= $model->camera->code ?? '-' ?></p>
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <b>Location Info</b>
                </div>

                <div class="card-body">
                    <p><b>Name:</b> <?= $model->location->name ?? '-' ?></p>
                    <p><b>City:</b> <?= $model->location->city ?? '-' ?></p>
                </div>
            </div>

        </div>

    </div>

</div>