<?php
/*
 * Design Patterns demo index for the Doctor Appointment System.
 * Open this page in a browser to see and run all 6 patterns.
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Design Patterns - Doctor Appointment System</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 30px auto; padding: 20px; background: #f6f8fa; }
        h1 { color: #2c3e50; border-bottom: 2px solid #3498db; padding-bottom: 10px; }
        .pattern { background: #fff; padding: 15px 20px; margin: 12px 0; border-left: 4px solid #3498db; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .pattern h3 { margin: 0 0 8px 0; color: #2980b9; }
        .pattern p { margin: 5px 0; color: #555; font-size: 14px; }
        .category { display: inline-block; padding: 2px 8px; border-radius: 3px; font-size: 11px; color: #fff; margin-right: 8px; }
        .creational { background: #27ae60; }
        .structural { background: #e67e22; }
        .behavioral { background: #8e44ad; }
        a { color: #3498db; text-decoration: none; font-weight: bold; }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <h1>Design Patterns Demo</h1>
    <p>Six classic design patterns implemented in PHP and applied to the Doctor Appointment System. Click any pattern to see it run.</p>

    <div class="pattern">
        <h3><span class="category creational">Creational</span><a href="01_singleton.php">1. Singleton</a></h3>
        <p><b>Purpose:</b> Ensure a class has only one instance with a global access point.</p>
        <p><b>Use case:</b> Database connection — reuse one connection across all pages.</p>
    </div>

    <div class="pattern">
        <h3><span class="category creational">Creational</span><a href="02_factory.php">2. Factory Method</a></h3>
        <p><b>Purpose:</b> Centralise object creation behind a single method.</p>
        <p><b>Use case:</b> Build the right user object (Patient / Doctor / Admin) based on role.</p>
    </div>

    <div class="pattern">
        <h3><span class="category behavioral">Behavioral</span><a href="03_observer.php">3. Observer</a></h3>
        <p><b>Purpose:</b> Notify many objects automatically when one object's state changes.</p>
        <p><b>Use case:</b> When an appointment is booked, send email + SMS + update admin dashboard.</p>
    </div>

    <div class="pattern">
        <h3><span class="category behavioral">Behavioral</span><a href="04_strategy.php">4. Strategy</a></h3>
        <p><b>Purpose:</b> Make algorithms interchangeable at runtime.</p>
        <p><b>Use case:</b> Switch between Normal / Emergency / Senior-Citizen booking rules.</p>
    </div>

    <div class="pattern">
        <h3><span class="category structural">Structural</span><a href="05_decorator.php">5. Decorator</a></h3>
        <p><b>Purpose:</b> Add features to an object dynamically without subclassing.</p>
        <p><b>Use case:</b> Patient adds SMS reminder, follow-up visit, lab tests on top of a basic appointment.</p>
    </div>

    <div class="pattern">
        <h3><span class="category structural">Structural</span><a href="06_adapter.php">6. Adapter</a></h3>
        <p><b>Purpose:</b> Make two incompatible interfaces work together.</p>
        <p><b>Use case:</b> Wrap PHP's built-in mail() function so it fits our NotificationService interface.</p>
    </div>
</body>
</html>
