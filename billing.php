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

$vehicle  = strtoupper(trim($_POST['billVehicle']   ?? ''));
$customer = trim($_POST['billCustomer']  ?? '');
$service  = trim($_POST['billService']   ?? '');
$amount   = floatval($_POST['billAmount']   ?? 0);
$parts    = floatval($_POST['billParts']    ?? 0);
$discount = floatval($_POST['billDiscount'] ?? 0);

if (!$vehicle || !$customer || !$service || $amount <= 0) {
    header('Location: ../index.php?billing=error#admin');
    exit;
}

$subtotal        = $amount + $parts;
$discount_amount = ($subtotal * $discount) / 100;
$tax             = (($subtotal - $discount_amount) * 18) / 100;
$total           = $subtotal - $discount_amount + $tax;
$bill_number     = 'INV-' . strtoupper(substr(md5(uniqid()), 0, 6));
$bill_date       = date('d/m/Y');

// Store in session to render on page
$_SESSION['last_bill'] = [
    'number'          => $bill_number,
    'date'            => $bill_date,
    'vehicle'         => $vehicle,
    'customer'        => $customer,
    'service'         => $service,
    'amount'          => $amount,
    'parts'           => $parts,
    'subtotal'        => $subtotal,
    'discount'        => $discount,
    'discount_amount' => $discount_amount,
    'tax'             => $tax,
    'total'           => $total,
];

// Also persist bills to file
$file  = __DIR__ . '/../data/bills.json';
$bills = file_exists($file) ? json_decode(file_get_contents($file), true) : [];
$bills[] = $_SESSION['last_bill'];
file_put_contents($file, json_encode($bills, JSON_PRETTY_PRINT));

header('Location: ../index.php?billing=generated#admin');
exit;
