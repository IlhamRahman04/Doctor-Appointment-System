<?php


interface User {
    public function getDashboard();
    public function getRole();
}

class Patient implements User {
    public function getDashboard() { return "dashboard.php"; }
    public function getRole()      { return "Patient"; }
}

class DoctorUser implements User {
    public function getDashboard() { return "doctor_dashboard.php"; }
    public function getRole()      { return "Doctor"; }
}

class AdminUser implements User {
    public function getDashboard() { return "admin_dashboard.php"; }
    public function getRole()      { return "Admin"; }
}

class UserFactory {
    public static function create($role) {
        switch ($role) {
            case "user":   return new Patient();
            case "doctor": return new DoctorUser();
            case "admin":  return new AdminUser();
            default:
                throw new Exception("Unknown role: $role");
        }
    }
}
?>
