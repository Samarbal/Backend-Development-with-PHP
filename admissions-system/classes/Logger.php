<?php

class Logger {
    private $logFile;

    public function __construct() {
        // Specify the location of the log file 
        $this->logFile = __DIR__ . '/../logs/ticket_activity.log';
    }

    public function log($action, $ticketId, $userId) {
    //    time stamp 
    $timestamp =  date( 'Y-m-d H:i');

    // convert the action into capital latters 
    $cleanAction = strtoupper(trim($action));

    // create the log entry 
    $logEntry = "[$timestamp] Action: $cleanAction, Ticket ID: $ticketId, User ID: $userId" . PHP_EOL;
    // append the log entry to the log file
    file_put_contents($this->logFile, $logEntry, FILE_APPEND);
    }
}

// PHP_EOL (End Of Line): Makes the code more readable and ensures that the log entries are properly separated by new lines, regardless of the operating system.
// file_put_contents(..., FILE_APPEND): Appends the log entry to the log file instead of overwriting it, allowing multiple log entries to be stored in the same file.
