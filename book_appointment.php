<?php
include 'db.php';

$patient_id = $_POST['patient_id'];
$doctor_id = $_POST['doctor_id'];
$date = $_POST['appointment_date'];
$time = $_POST['appointment_time'];

/* Prevent double booking */
$check = $conn->prepare(
    "SELECT id FROM appointments 
     WHERE doctor_id = ? 
     AND appointment_date = ? 
     AND appointment_time = ?
     AND status != 2"
);
$check->bind_param("iss", $doctor_id, $date, $time);
$check->execute();
$check->store_result();

if ($check->num_rows > 0) {
    die("This time slot is already booked.");
}

/* Insert appointment */
$stmt = $conn->prepare(
    "INSERT INTO appointments 
     (patient_id, doctor_id, appointment_date, appointment_time) 
     VALUES (?, ?, ?, ?)"
);
$stmt->bind_param("iiss", $patient_id, $doctor_id, $date, $time);
$stmt->execute();

echo "Appointment booked successfully!";
