<?php
/*
 * Design Pattern: STRATEGY (Behavioral)
 * Purpose: Define a family of algorithms, make them interchangeable at runtime.
 * Project use case: Different appointment-booking rules (normal queue,
 *                   emergency priority, senior citizen priority) can be swapped
 *                   without changing the AppointmentService class.
 */

interface BookingStrategy {
    public function book($patient, $doctor);
}

class NormalBooking implements BookingStrategy {
    public function book($patient, $doctor) {
        return "Normal queue: $patient booked with $doctor (regular slot).";
    }
}

class EmergencyBooking implements BookingStrategy {
    public function book($patient, $doctor) {
        return "EMERGENCY: $patient booked with $doctor immediately (jumps queue).";
    }
}

class SeniorCitizenBooking implements BookingStrategy {
    public function book($patient, $doctor) {
        return "Senior priority: $patient booked with $doctor in next available slot.";
    }
}

class AppointmentService {
    private $strategy;

    public function setStrategy(BookingStrategy $strategy) {
        $this->strategy = $strategy;
    }

    public function processBooking($patient, $doctor) {
        return $this->strategy->book($patient, $doctor);
    }
}

// ---------- DEMO ----------
echo "<pre>";
echo "=== Strategy Pattern Demo ===\n\n";

$service = new AppointmentService();

$service->setStrategy(new NormalBooking());
echo $service->processBooking("Sadib", "Dr. Khan") . "\n";

$service->setStrategy(new EmergencyBooking());
echo $service->processBooking("Rahim", "Dr. Karim") . "\n";

$service->setStrategy(new SeniorCitizenBooking());
echo $service->processBooking("Mr. Hossain (age 70)", "Dr. Sultana") . "\n";
echo "</pre>";
?>
