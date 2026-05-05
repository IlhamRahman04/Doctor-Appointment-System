<?php
/*
 * Design Pattern: OBSERVER (Behavioral)
 * Purpose: When one object changes state, all dependents are notified automatically.
 * Project use case: When an appointment is booked, the doctor, the patient (email),
 *                   and the admin dashboard should all be informed.
 */

interface Observer {
    public function update($appointmentDetails);
}

class Appointment {
    private $observers = [];

    public function attach(Observer $o) {
        $this->observers[] = $o;
    }

    public function book($details) {
        echo "Appointment booked: $details\n";
        echo "Notifying all observers...\n";
        foreach ($this->observers as $o) {
            $o->update($details);
        }
    }
}

class EmailNotifier implements Observer {
    public function update($appointmentDetails) {
        echo "  -> EmailNotifier: confirmation email sent for [$appointmentDetails]\n";
    }
}

class SMSNotifier implements Observer {
    public function update($appointmentDetails) {
        echo "  -> SMSNotifier: SMS sent for [$appointmentDetails]\n";
    }
}

class AdminDashboard implements Observer {
    public function update($appointmentDetails) {
        echo "  -> AdminDashboard: appointment counter incremented for [$appointmentDetails]\n";
    }
}

// ---------- DEMO ----------
echo "<pre>";
echo "=== Observer Pattern Demo ===\n\n";

$appointment = new Appointment();
$appointment->attach(new EmailNotifier());
$appointment->attach(new SMSNotifier());
$appointment->attach(new AdminDashboard());

$appointment->book("Patient Sadib with Dr. Khan, 2026-05-10 at 10:00 AM");
echo "</pre>";
?>
