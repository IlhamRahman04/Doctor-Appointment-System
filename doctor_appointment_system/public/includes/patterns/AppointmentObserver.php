<?php


require_once __DIR__ . "/EmailAdapter.php";

interface AppointmentObserver {
    public function update($details);
}

class AppointmentSubject {
    private $observers = [];

    public function attach(AppointmentObserver $o) {
        $this->observers[] = $o;
    }

    public function bookingCompleted($details) {
        foreach ($this->observers as $o) {
            $o->update($details);
        }
    }
}

class EmailObserver implements AppointmentObserver {
    private $patientEmail;
    public function __construct($patientEmail) { $this->patientEmail = $patientEmail; }

    public function update($details) {
        $adapter = new EmailAdapter($this->patientEmail, "Appointment Confirmation");
        $adapter->notify($details);
    }
}

class SMSObserver implements AppointmentObserver {
    public function update($details) {
        $logLine = "[" . date("Y-m-d H:i:s") . "] SMS  -> $details" . PHP_EOL;
        file_put_contents(__DIR__ . "/../../notifications.log", $logLine, FILE_APPEND);
    }
}

class AdminLogObserver implements AppointmentObserver {
    public function update($details) {
        $logLine = "[" . date("Y-m-d H:i:s") . "] Admin counter incremented for: $details" . PHP_EOL;
        file_put_contents(__DIR__ . "/../../notifications.log", $logLine, FILE_APPEND);
    }
}
?>
