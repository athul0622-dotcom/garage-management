<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: ../index.php?login=fail#admin');
    exit;
}

$file = __DIR__ . '/../data/jobs.json';

// Seed default jobs if not exists
if (!file_exists($file)) {
    $default = [
        ['vehicle' => 'MH-01-AB-1234', 'workType' => 'General Service', 'mechanic' => 'Raju Kumar',   'status' => 'In Progress', 'created_at' => date('Y-m-d H:i:s')],
        ['vehicle' => 'DL-02-CD-5678', 'workType' => 'Engine Repair',   'mechanic' => 'Suresh Yadav', 'status' => 'Completed',   'created_at' => date('Y-m-d H:i:s')],
    ];
    file_put_contents($file, json_encode($default, JSON_PRETTY_PRINT));
}

$jobs = json_decode(file_get_contents($file), true) ?? [];

// Mark job as completed
if (isset($_POST['complete_index'])) {
    $idx = intval($_POST['complete_index']);
    if (isset($jobs[$idx])) {
        $jobs[$idx]['status']       = 'Completed';
        $jobs[$idx]['completed_at'] = date('Y-m-d H:i:s');
        file_put_contents($file, json_encode($jobs, JSON_PRETTY_PRINT));
    }
    header('Location: ../index.php?work=updated#admin');
    exit;
}

// Assign new job
$vehicle  = strtoupper(trim($_POST['vehicle'] ?? ''));
$workType = trim($_POST['workType'] ?? '');
$mechanic = trim($_POST['mechanic'] ?? '');

if (!$vehicle || !$workType || !$mechanic) {
    header('Location: ../index.php?work=error#admin');
    exit;
}

$jobs[] = [
    'vehicle'    => $vehicle,
    'workType'   => $workType,
    'mechanic'   => $mechanic,
    'status'     => 'In Progress',
    'created_at' => date('Y-m-d H:i:s'),
];

file_put_contents($file, json_encode($jobs, JSON_PRETTY_PRINT));
header('Location: ../index.php?work=assigned#admin');
exit;
