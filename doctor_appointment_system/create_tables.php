<?php
require_once 'public/includes/db_connect.php';

$conn = getDbConnection();

$sql_users = "
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE,
    role ENUM('user', 'admin', 'doctor') NOT NULL DEFAULT 'user',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);";

if ($conn->query($sql_users) === TRUE) {
    echo "Table 'users' created successfully or already exists.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

$sql_alter_users_role = "
    ALTER TABLE users MODIFY role ENUM('user', 'admin', 'doctor') NOT NULL DEFAULT 'user';
";

if ($conn->query($sql_alter_users_role) === TRUE) {
    echo "Table 'users' role ENUM updated successfully or already is up-to-date.<br>";
} else {
    echo "Error updating 'users' role ENUM: " . $conn->error . "<br>";
}

$sql_add_users_email = "ALTER TABLE users ADD COLUMN email VARCHAR(255) UNIQUE AFTER password;";
if ($conn->query($sql_add_users_email) === TRUE) {
    echo "Column 'email' added to 'users' table.<br>";
} else {
    if ($conn->errno == 1060) {
        echo "Column 'email' already exists in 'users' table.<br>";
    } else {
        echo "Error adding 'email' column to users: " . $conn->error . "<br>";
    }
}

$admin_username = 'admin';
$admin_password_plain = 'admin';
$admin_password_hashed = password_hash($admin_password_plain, PASSWORD_DEFAULT);

$stmt = $conn->prepare("SELECT id FROM users WHERE username = ?");
$stmt->bind_param("s", $admin_username);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 0) {
    $stmt->close();
    $stmt = $conn->prepare("INSERT INTO users (username, password, role) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $admin_username, $admin_password_hashed, $role_admin);
    $role_admin = 'admin';
    if ($stmt->execute() === TRUE) {
        echo "Default admin user created successfully.<br>";
    } else {
        echo "Error creating default admin user: " . $stmt->error . "<br>";
    }
} else {
    echo "Default admin user already exists.<br>";
}

$stmt->close();

$sql_patients = "
CREATE TABLE IF NOT EXISTS patients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    full_name VARCHAR(255) NOT NULL,
    date_of_birth DATE,
    phone_number VARCHAR(20),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);";

if ($conn->query($sql_patients) === TRUE) {
    echo "Table 'patients' created successfully or already exists.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

$sql_doctors = "
CREATE TABLE IF NOT EXISTS doctors (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL UNIQUE,
    full_name VARCHAR(255) NOT NULL,
    specialization VARCHAR(255),
    phone_number VARCHAR(20),
    email VARCHAR(255) UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);";

if ($conn->query($sql_doctors) === TRUE) {
    echo "Table 'doctors' created successfully or already exists.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

$sql_appointments = "
CREATE TABLE IF NOT EXISTS appointments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL,
    doctor_id INT NOT NULL,
    appointment_date DATE NOT NULL,
    appointment_time TIME NOT NULL,
    reason TEXT,
    status ENUM('pending', 'approved', 'declined', 'cancelled') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id),
    FOREIGN KEY (doctor_id) REFERENCES doctors(id)
);";

if ($conn->query($sql_appointments) === TRUE) {
    echo "Table 'appointments' created successfully or already exists.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

$sql_medical_info = "
CREATE TABLE IF NOT EXISTS medical_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    patient_id INT NOT NULL UNIQUE,
    blood_group VARCHAR(10),
    allergies TEXT,
    past_illnesses TEXT,
    current_medications TEXT,
    height DECIMAL(5,2),
    weight DECIMAL(5,2),
    previously_diagnosed_conditions TEXT,
    last_updated TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (patient_id) REFERENCES patients(id)
);";

if ($conn->query($sql_medical_info) === TRUE) {
    echo "Table 'medical_info' created successfully or already exists.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

$sql_add_prev_diag_conditions_column = "ALTER TABLE medical_info ADD COLUMN previously_diagnosed_conditions TEXT AFTER weight;";
if ($conn->query($sql_add_prev_diag_conditions_column) === TRUE) {
    echo "Column 'previously_diagnosed_conditions' added to 'medical_info' table successfully or already exists.<br>";
} else {
    echo "Error adding 'previously_diagnosed_conditions' column: " . $conn->error . "<br>";
}

$sql_complaints = "
CREATE TABLE IF NOT EXISTS complaints (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    subject VARCHAR(255) NOT NULL,
    message TEXT NOT NULL,
    status ENUM('open', 'resolved', 'closed') NOT NULL DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
);";

if ($conn->query($sql_complaints) === TRUE) {
    echo "Table 'complaints' created successfully or already exists.<br>";
} else {
    echo "Error creating table: " . $conn->error . "<br>";
}

$conn->close();
?>
