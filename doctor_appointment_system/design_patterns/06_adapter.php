<?php
/*
 * Design Pattern: ADAPTER (Structural)
 * Purpose: Convert one interface into another that the client expects.
 * Project use case: Our system speaks NotificationService->notify($msg).
 *                   PHP's built-in mail() function uses mail($to, $subject, $message).
 *                   Adapter sits in between so the two work together.
 */

// What our system expects — a clean, simple interface
interface NotificationService {
    public function notify($message);
}

// PHP's built-in mail() has a different signature: mail($to, $subject, $message).
// We can't change PHP itself, so we adapt it.
class EmailAdapter implements NotificationService {
    private $to;
    private $subject;

    public function __construct($to, $subject) {
        $this->to = $to;
        $this->subject = $subject;
    }

    public function notify($message) {
        // Translate notify() into mail()'s 3-argument format.
        // For demo we just print; in production this would actually send mail.
        // mail($this->to, $this->subject, $message);
        echo "  [mail() called]\n";
        echo "    To:      {$this->to}\n";
        echo "    Subject: {$this->subject}\n";
        echo "    Body:    $message\n";
    }
}

// Client code — only knows about NotificationService, not mail()
function sendAppointmentConfirmation(NotificationService $service, $msg) {
    echo "Sending notification through our standard interface...\n";
    $service->notify($msg);
}

// ---------- DEMO ----------
echo "<pre>";
echo "=== Adapter Pattern Demo ===\n\n";

$emailService = new EmailAdapter("patient@gmail.com", "Appointment Confirmation");
sendAppointmentConfirmation(
    $emailService,
    "Your appointment with Dr. Khan is confirmed for 2026-05-10 at 10:00 AM."
);
echo "</pre>";
?>
