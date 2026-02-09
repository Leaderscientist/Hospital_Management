<?php
include ('databcon.php'); // database connection

$id = $_GET['id'];
$status = $_GET['status'];

$sql = "UPDATE doctor SET Status = ? WHERE id = ?";
$stmt = $connection->prepare($sql);
$stmt->bind_param("ii", $status, $id);
$stmt->execute();

header("Location: Doctor.php"); // go back to listing page