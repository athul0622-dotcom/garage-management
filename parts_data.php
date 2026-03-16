<?php
header('Content-Type: application/json');

$file = __DIR__ . '/../data/parts.json';

if (!file_exists($file)) {
    // Seed default parts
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

// Add computed status field
foreach ($parts as &$p) {
    $p['status'] = $p['stock'] > 5 ? 'Available' : 'Low Stock';
}

echo json_encode($parts);
