<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

$vehicleNumber = strtoupper(trim($_POST['vehicleNumber'] ?? ''));

if (!$vehicleNumber) {
    header('Location: ../index.php#tracking');
    exit;
}

// Load bookings from file + seed data
$bookings_file = __DIR__ . '/../data/bookings.json';
$bookings = file_exists($bookings_file) ? json_decode(file_get_contents($bookings_file), true) : [];

// Seed data for demo vehicles
$seed = [
    'MH-01-AB-1234' => ['status' => 'In Progress',  'stage' => 2, 'customer' => 'Rajesh Kumar', 'service' => 'General Service'],
    'DL-02-CD-5678' => ['status' => 'Completed',    'stage' => 3, 'customer' => 'Amit Sharma',  'service' => 'Engine Repair'],
    'MH-03-XY-9999' => ['status' => 'Received',     'stage' => 1, 'customer' => 'Priya Patel',  'service' => 'Oil Change'],
    'KA-05-ZZ-7777' => ['status' => 'In Progress',  'stage' => 2, 'customer' => 'Sunil Gupta',  'service' => 'Brake Service'],
];

// Check bookings first, then seed
$found = null;
foreach ($bookings as $b) {
    if ($b['vehicle'] === $vehicleNumber) {
        $found = [
            'status'   => 'Booked',
            'stage'    => 1,
            'customer' => $b['name'],
            'service'  => $b['service'],
        ];
        break;
    }
}
if (!$found && isset($seed[$vehicleNumber])) {
    $found = $seed[$vehicleNumber];
}

// Store result in session for display back in index.php
$_SESSION['track_result'] = [
    'vehicle' => $vehicleNumber,
    'data'    => $found,
];

header('Location: ../index.php?tracking=result#tracking');
exit;
