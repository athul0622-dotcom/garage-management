<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$name    = trim($_POST['customerName'] ?? '');
$vehicle = strtoupper(trim($_POST['vehicleNumber'] ?? ''));
$service = trim($_POST['serviceType'] ?? '');
$date    = trim($_POST['serviceDate'] ?? '');
$time    = trim($_POST['serviceTime'] ?? '');

if (!$name || !$vehicle || !$service || !$date || !$time) {
    header('Location: ../index.php?booking=error');
    exit;
}

// Save booking to JSON file
$file = __DIR__ . '/../data/bookings.json';
$bookings = file_exists($file) ? json_decode(file_get_contents($file), true) : [];

$bookings[] = [
    'id'        => 'BK-' . strtoupper(substr(md5(uniqid()), 0, 6)),
    'name'      => $name,
    'vehicle'   => $vehicle,
    'service'   => $service,
    'date'      => $date,
    'time'      => $time,
    'created_at' => date('Y-m-d H:i:s'),
];

file_put_contents($file, json_encode($bookings, JSON_PRETTY_PRINT));

header('Location: ../index.php?booking=success');
exit;
