<?php

class Logger {
    private $logFile;

    public function __construct() {
        // تحديد مسار الملف داخل مجلد logs بالاعتماد على موقع ملف Logger.php
        $this->logFile = __DIR__ . '/../logs/ticket_activity.log';
    }

    public function log($action, $ticketId, $userId) {
       
    }
}
