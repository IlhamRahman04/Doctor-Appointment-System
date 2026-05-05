<?php
/*
 * Design Pattern: DECORATOR (Structural)
 * Purpose: Add responsibilities to an object dynamically without modifying its class.
 * Project use case: Patient picks add-ons (SMS reminder, follow-up visit, lab tests)
 *                   on top of a basic appointment. Each add-on changes cost and description.
 */

interface Appointment {
    public function getCost();
    public function getDescription();
}

class BasicAppointment implements Appointment {
    public function getCost()        { return 500; }
    public function getDescription() { return "Basic appointment"; }
}

// Each decorator wraps another Appointment and adds its own behaviour.
class SMSReminder implements Appointment {
    private $appointment;
    public function __construct(Appointment $a) { $this->appointment = $a; }
    public function getCost()        { return $this->appointment->getCost() + 50; }
    public function getDescription() { return $this->appointment->getDescription() . " + SMS reminder"; }
}

class FollowUpVisit implements Appointment {
    private $appointment;
    public function __construct(Appointment $a) { $this->appointment = $a; }
    public function getCost()        { return $this->appointment->getCost() + 200; }
    public function getDescription() { return $this->appointment->getDescription() . " + follow-up visit"; }
}

class LabTests implements Appointment {
    private $appointment;
    public function __construct(Appointment $a) { $this->appointment = $a; }
    public function getCost()        { return $this->appointment->getCost() + 800; }
    public function getDescription() { return $this->appointment->getDescription() . " + lab tests"; }
}

// ---------- DEMO ----------
echo "<pre>";
echo "=== Decorator Pattern Demo ===\n\n";

$appt = new BasicAppointment();
echo "1) " . $appt->getDescription() . " | Cost: " . $appt->getCost() . " BDT\n";

$appt = new SMSReminder($appt);
echo "2) " . $appt->getDescription() . " | Cost: " . $appt->getCost() . " BDT\n";

$appt = new FollowUpVisit($appt);
echo "3) " . $appt->getDescription() . " | Cost: " . $appt->getCost() . " BDT\n";

$appt = new LabTests($appt);
echo "4) " . $appt->getDescription() . " | Cost: " . $appt->getCost() . " BDT\n";
echo "</pre>";
?>
