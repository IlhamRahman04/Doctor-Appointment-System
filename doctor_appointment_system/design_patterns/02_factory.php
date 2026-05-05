<?php
/*
 * Design Pattern: FACTORY METHOD (Creational)
 * Purpose: Centralise object creation. Caller asks for a type; factory builds the right object.
 * Project use case: Three roles in our system — patient, doctor, admin. Each has a different dashboard.
 */

interface User {
    public function getDashboard();
    public function getRole();
}

class Patient implements User {
    public function getDashboard() { return "patient_dashboard.php"; }
    public function getRole()      { return "Patient"; }
}

class Doctor implements User {
    public function getDashboard() { return "doctor_dashboard.php"; }
    public function getRole()      { return "Doctor"; }
}

class Admin implements User {
    public function getDashboard() { return "admin_dashboard.php"; }
    public function getRole()      { return "Admin"; }
}

class UserFactory {
    public static function create($role) {
        switch ($role) {
            case "user":   return new Patient();
            case "doctor": return new Doctor();
            case "admin":  return new Admin();
            default:
                throw new Exception("Unknown role: $role");
        }
    }
}

// ---------- DEMO ----------
echo "<pre>";
echo "=== Factory Method Pattern Demo ===\n\n";

$roles = ["user", "doctor", "admin"];

foreach ($roles as $role) {
    $user = UserFactory::create($role);
    echo "Role '$role' -> created " . $user->getRole()
       . " -> redirect to " . $user->getDashboard() . "\n";
}
echo "</pre>";
?>
