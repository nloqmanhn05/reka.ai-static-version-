<?php
// Prototype: stores an order request only. No payment is processed.
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed.']);
    exit;
}

$catalog = require __DIR__ . '/includes/packages.php';
$packages = $catalog['packages'];
$paymentMethods = $catalog['payment_methods'];

$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$packageKey = strtolower(trim($_POST['package'] ?? ''));
$paymentMethod = trim($_POST['payment_method'] ?? '');

$isCustom = empty($packages[$packageKey]['buyable']);

if ($name === '' || $email === '' || $phone === '' || $packageKey === '' || (!$isCustom && $paymentMethod === '')) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Please complete all required fields.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Enter a valid email address (e.g. name@company.my).']);
    exit;
}

if (preg_match('/^[0-9+\-\s()]{8,25}$/', $phone) !== 1) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Enter a valid phone number (e.g. +60 12-345 6789).']);
    exit;
}

if (!array_key_exists($packageKey, $packages)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Invalid package selected.']);
    exit;
}

if ($isCustom) {
    $paymentMethod = 'Scoped on call';
} elseif (!array_key_exists($paymentMethod, $paymentMethods)) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'message' => 'Invalid payment method selected.']);
    exit;
}

$selectedPackage = $packages[$packageKey];
$reference = 'REKA-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));

require_once __DIR__ . '/includes/db.php';

try {
    $pdo = get_db_connection();
    $stmt = $pdo->prepare(
        'INSERT INTO payments (reference, name, email, phone, package_key, package_name, price_label, payment_method, status)
         VALUES (:reference, :name, :email, :phone, :package_key, :package_name, :price_label, :payment_method, :status)'
    );
    $stmt->execute([
        ':reference'      => $reference,
        ':name'           => $name,
        ':email'          => $email,
        ':phone'          => $phone,
        ':package_key'    => $packageKey,
        ':package_name'   => $selectedPackage['name'],
        ':price_label'    => $selectedPackage['price_label'],
        ':payment_method' => $paymentMethod,
        ':status'         => 'pending',
    ]);

    echo json_encode([
        'ok'        => true,
        'reference' => $reference,
        'redirect'  => 'order-confirmation.php?ref=' . rawurlencode($reference),
        'message'   => "Order request {$reference} received for {$selectedPackage['name']} ({$paymentMethod}).",
    ]);
} catch (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    echo json_encode([
        'ok'      => false,
        'message' => 'Could not process your order right now. Please try again later.',
    ]);
}
