<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../index.php');
    exit;
}

// Must be logged in as admin
if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    header('Location: ../index.php?login=fail#admin');
    exit;
}

$action = $_POST['action'] ?? '';
$file   = __DIR__ . '/../data/parts.json';

// Seed if not exists
if (!file_exists($file)) {
    $default = [
        ['name' => 'Engine Oil',   'price' => 450,  'stock' => 25],
        ['name' => 'Brake Pads',   'price' => 1200, 'stock' => 15],
        ['name' => 'Air Filter',   'price' => 300,  'stock' => 30],
        ['name' => 'Battery',      'price' => 4500, 'stock' => 8],
        ['name' => 'Spark Plugs',  'price' => 250,  'stock' => 40],
        ['name' => 'Clutch Plate', 'price' => 3500, 'stock' => 5],
        ['name' => 'Radiator',     'price' => 5500, 'stock' => 3],
        ['name' => 'Headlight',    'price' => 2200, 'stock' => 12],
    ];
    file_put_contents($file, json_encode($default, JSON_PRETTY_PRINT));
}

$parts = json_decode(file_get_contents($file), true) ?? [];

if ($action === 'add') {
    $name  = trim($_POST['partName'] ?? '');
    $price = floatval($_POST['partPrice'] ?? 0);
    $stock = intval($_POST['partStock'] ?? 0);

    if (!$name || $price < 0 || $stock < 0) {
        header('Location: ../index.php?part=error#admin');
        exit;
    }

    // Check duplicate
    foreach ($parts as $p) {
        if (strtolower($p['name']) === strtolower($name)) {
            header('Location: ../index.php?part=exists#admin');
            exit;
        }
    }

    $parts[] = ['name' => $name, 'price' => $price, 'stock' => $stock];
    file_put_contents($file, json_encode($parts, JSON_PRETTY_PRINT));
    header('Location: ../index.php?part=added#admin');

} elseif ($action === 'remove') {
    $index = intval($_POST['remove_index'] ?? -1);
    if ($index >= 0 && isset($parts[$index])) {
        array_splice($parts, $index, 1);
        file_put_contents($file, json_encode(array_values($parts), JSON_PRETTY_PRINT));
    }
    header('Location: ../index.php?part=removed#admin');

} else {
    header('Location: ../index.php#admin');
}
exit;
