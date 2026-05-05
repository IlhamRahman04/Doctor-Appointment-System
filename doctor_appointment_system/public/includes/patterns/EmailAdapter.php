<?php


interface NotificationService {
    public function notify($message);
}

class EmailAdapter implements NotificationService {
    private $to;
    private $subject;

    public function __construct($to, $subject) {
        $this->to = $to;
        $this->subject = $subject;
    }

    public function notify($message) {
       
        $logLine = "[" . date("Y-m-d H:i:s") . "] Email -> {$this->to} | {$this->subject} | $message" . PHP_EOL;
        file_put_contents(__DIR__ . "/../../notifications.log", $logLine, FILE_APPEND);
    }
}
?>
