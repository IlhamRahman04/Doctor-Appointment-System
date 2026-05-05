<?php


interface BookingStrategy {
    public function getLabel();
    public function getPriorityTag();   
}

class NormalBooking implements BookingStrategy {
    public function getLabel()       { return "Normal queue"; }
    public function getPriorityTag() { return "[NORMAL]"; }
}

class EmergencyBooking implements BookingStrategy {
    public function getLabel()       { return "Emergency (priority)"; }
    public function getPriorityTag() { return "[EMERGENCY]"; }
}

class SeniorCitizenBooking implements BookingStrategy {
    public function getLabel()       { return "Senior citizen priority"; }
    public function getPriorityTag() { return "[SENIOR]"; }
}

class BookingStrategyFactory {
    public static function fromString($key) {
        switch ($key) {
            case "emergency": return new EmergencyBooking();
            case "senior":    return new SeniorCitizenBooking();
            default:          return new NormalBooking();
        }
    }
}
?>
