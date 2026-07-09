<?php

use yii\db\Schema;
use yii\db\Migration;
use portalium\user\Module as UserModule;


class m260423_130747_pts extends Migration
{
    public function safeUp()
    {
        $tableOptions = null;

        if ($this->db->driverName === 'mysql') {
            $tableOptions = 'CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci ENGINE=InnoDB';
        }

        /** --------------------
         * LOCATION
         * --------------------*/
        if ($this->db->schema->getTableSchema('{{%location}}', true) !== null) {
            echo "Table 'location' already exists — skipping creation.\n";
        } else {
            $this->createTable('{{%location}}', [
                'id_location' => $this->primaryKey(),
                'name' => $this->string(),
                'city' => $this->string(),
                'district' => $this->string(),
                'latitude' => $this->decimal(10, 6),
                'longitude' => $this->decimal(10, 6),
                'id_workspace' => $this->integer()->notNull(),
            ], $tableOptions);

            $this->createIndex('idx-location-id_workspace', '{{%location}}', 'id_workspace');

            $this->addForeignKey(
                'fk-location-id_workspace',
                '{{%location}}',
                'id_workspace',
                '{{%workspace}}',
                'id_workspace',
                'CASCADE'
            );
        }

        /** --------------------
         * CAMERA
         * --------------------*/
        if ($this->db->schema->getTableSchema('{{%camera}}', true) !== null) {
            echo "Table 'camera' already exists — skipping creation.\n";
        } else {
            $this->createTable('{{%camera}}', [
                'id_camera' => $this->primaryKey(),
                'name' => $this->string(),
                'id_location' => $this->integer()->notNull(),
                'camera_type' => $this->string(),
                'status' => $this->integer(),
            ], $tableOptions);

            $this->createIndex('idx-camera-id_location', '{{%camera}}', 'id_location');

            $this->addForeignKey(
                'fk-camera-id_location',
                '{{%camera}}',
                'id_location',
                '{{%location}}',
                'id_location',
                'CASCADE'
            );
        }

        /** --------------------
         * RECORDING
         * --------------------*/
        if ($this->db->schema->getTableSchema('{{%recording}}', true) !== null) {
            echo "Table 'recording' already exists — skipping creation.\n";
        } else {
            $this->createTable('{{%recording}}', [
                'id_video' => $this->primaryKey(),
                'id_camera' => $this->integer()->notNull(),
                'id_storage' => $this->integer()->notNull(),
                'start_time' => $this->dateTime(),
                'end_time' => $this->dateTime(),
                'resolution' => $this->string(),
                'status' => $this->string(),
            ], $tableOptions);

            $this->createIndex('idx-recording-id_camera', '{{%recording}}', 'id_camera');
            $this->createIndex('idx-recording-id_storage', '{{%recording}}', 'id_storage');

            $this->addForeignKey(
                'fk-recording-id_camera',
                '{{%recording}}',
                'id_camera',
                '{{%camera}}',
                'id_camera',
                'CASCADE'
            );

            $this->addForeignKey(
                'fk-recording-id_storage',
                '{{%recording}}',
                'id_storage',
                '{{%storage}}',
                'id_storage',
                'CASCADE'
            );
        }

        /** --------------------
         * PLATE DETECTION
         * --------------------*/
        if ($this->db->schema->getTableSchema('{{%plate_detection}}', true) !== null) {
            echo "Table 'plate_detection' already exists — skipping creation.\n";
        } else {
            $this->createTable('{{%plate_detection}}', [
                'id_detection' => $this->bigPrimaryKey(),
                'plate_number' => $this->string(),
                'id_camera' => $this->integer()->notNull(),
                'id_location' => $this->integer()->notNull(),
                'detection_time' => $this->dateTime(),
                'vehicle_brand' => $this->string(),
                'vehicle_type' => $this->string(),
                'vehicle_color' => $this->string(),
                'date_create' => $this->dateTime(),
            ], $tableOptions);

            $this->createIndex('idx-plate_detection-id_camera', '{{%plate_detection}}', 'id_camera');
            $this->createIndex('idx-plate_detection-id_location', '{{%plate_detection}}', 'id_location');

            $this->addForeignKey(
                'fk-plate_detection-id_camera',
                '{{%plate_detection}}',
                'id_camera',
                '{{%camera}}',
                'id_camera',
                'CASCADE'
            );

            $this->addForeignKey(
                'fk-plate_detection-id_location',
                '{{%plate_detection}}',
                'id_location',
                '{{%location}}',
                'id_location',
                'CASCADE'
            );
        }

        /** --------------------
         * ALERT
         * --------------------*/
        if ($this->db->schema->getTableSchema('{{%alert}}', true) !== null) {
            echo "Table 'alert' already exists — skipping creation.\n";
        } else {
            $this->createTable('{{%alert}}', [
                'id_alert' => $this->primaryKey(),
                'id_detection' => $this->bigInteger()->notNull(),
                'alert_type' => $this->string(),
                'status' => $this->smallInteger(),
                'id_user' => $this->integer(),
                'date_create' => $this->dateTime(),
            ], $tableOptions);

            $this->createIndex('idx-alert-id_detection', '{{%alert}}', 'id_detection');
            $this->createIndex('idx-alert-id_user', '{{%alert}}', 'id_user');

            $this->addForeignKey(
                'fk-alert-id_detection',
                '{{%alert}}',
                'id_detection',
                '{{%plate_detection}}',
                'id_detection',
                'CASCADE'
            );

            $this->addForeignKey(
                'fk-alert-id_user',
                '{{%alert}}',
                'id_user',
                '{{%user}}',
                'id_user',
                'CASCADE'
            );
        }

        /** --------------------
         * REPORT
         * --------------------*/
        if ($this->db->schema->getTableSchema('{{%report}}', true) !== null) {
            echo "Table 'report' already exists — skipping creation.\n";
        } else {
            $this->createTable('{{%report}}', [
                'id_report' => $this->primaryKey(),
                'title' => $this->string(),
                'report_type' => $this->string(),
                'parameters' => $this->text(),
                'id_user' => $this->integer(),
                'id_workspace' => $this->integer(),
                'id_storage' => $this->integer(),
                'date_create' => $this->dateTime(),
            ], $tableOptions);

            $this->createIndex('idx-report-id_user', '{{%report}}', 'id_user');
            $this->createIndex('idx-report-id_workspace', '{{%report}}', 'id_workspace');
            $this->createIndex('idx-report-id_storage', '{{%report}}', 'id_storage');

            $this->addForeignKey(
                'fk-report-id_user',
                '{{%report}}',
                'id_user',
                '{{%user}}',
                'id_user',
                'CASCADE'
            );

            $this->addForeignKey(
                'fk-report-id_workspace',
                '{{%report}}',
                'id_workspace',
                '{{%workspace}}',
                'id_workspace',
                'CASCADE'
            );

            $this->addForeignKey(
                'fk-report-id_storage',
                '{{%report}}',
                'id_storage',
                '{{%storage}}',
                'id_storage',
                'CASCADE'
            );
        }

        /** --------------------
         * WATCHLIST
         * --------------------*/
        if ($this->db->schema->getTableSchema('{{%watchlist}}', true) !== null) {
            echo "Table 'watchlist' already exists — skipping creation.\n";
        } else {
            $this->createTable('{{%watchlist}}', [
                'id_watchlist' => $this->primaryKey(),
                'plate_number' => $this->string(),
                'reason' => $this->string(),
                'id_workspace' => $this->integer(),
            ], $tableOptions);

            $this->createIndex('idx-watchlist-id_workspace', '{{%watchlist}}', 'id_workspace');

            $this->addForeignKey(
                'fk-watchlist-id_workspace',
                '{{%watchlist}}',
                'id_workspace',
                '{{%workspace}}',
                'id_workspace',
                'CASCADE'
            );
        }
    }

    public function safeDown()
    {
        // Foreign key ve index'leri sondan başa doğru kaldırmak iyi pratik
        $this->dropForeignKey('fk-watchlist-id_workspace', '{{%watchlist}}');
        $this->dropIndex('idx-watchlist-id_workspace', '{{%watchlist}}');
        $this->dropTable('{{%watchlist}}');

        $this->dropForeignKey('fk-report-id_storage', '{{%report}}');
        $this->dropForeignKey('fk-report-id_workspace', '{{%report}}');
        $this->dropForeignKey('fk-report-id_user', '{{%report}}');
        $this->dropIndex('idx-report-id_storage', '{{%report}}');
        $this->dropIndex('idx-report-id_workspace', '{{%report}}');
        $this->dropIndex('idx-report-id_user', '{{%report}}');
        $this->dropTable('{{%report}}');

        $this->dropForeignKey('fk-alert-id_user', '{{%alert}}');
        $this->dropForeignKey('fk-alert-id_detection', '{{%alert}}');
        $this->dropIndex('idx-alert-id_user', '{{%alert}}');
        $this->dropIndex('idx-alert-id_detection', '{{%alert}}');
        $this->dropTable('{{%alert}}');

        $this->dropForeignKey('fk-plate_detection-id_location', '{{%plate_detection}}');
        $this->dropForeignKey('fk-plate_detection-id_camera', '{{%plate_detection}}');
        $this->dropIndex('idx-plate_detection-id_location', '{{%plate_detection}}');
        $this->dropIndex('idx-plate_detection-id_camera', '{{%plate_detection}}');
        $this->dropTable('{{%plate_detection}}');

        $this->dropForeignKey('fk-recording-id_storage', '{{%recording}}');
        $this->dropForeignKey('fk-recording-id_camera', '{{%recording}}');
        $this->dropIndex('idx-recording-id_storage', '{{%recording}}');
        $this->dropIndex('idx-recording-id_camera', '{{%recording}}');
        $this->dropTable('{{%recording}}');

        $this->dropForeignKey('fk-camera-id_location', '{{%camera}}');
        $this->dropIndex('idx-camera-id_location', '{{%camera}}');
        $this->dropTable('{{%camera}}');

        $this->dropForeignKey('fk-location-id_workspace', '{{%location}}');
        $this->dropIndex('idx-location-id_workspace', '{{%location}}');
        $this->dropTable('{{%location}}');
    }
}