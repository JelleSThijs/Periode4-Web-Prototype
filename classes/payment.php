<?php
session_start();
require_once '../models/phone.class.php';
require_once './controller.class.php';
require_once '../models/phonePlans.class.php';

function deliveryTitle(string $delivery): string
{
    return $delivery === 'dhl' ? 'DHL afhaalpunt' : 'PostNL thuisbezorging';
}

function deliveryPrice(string $delivery): float
{
    return $delivery === 'dhl' ? 1.00 : 0.00;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: checkout.php');
    exit();
}

if (empty($_SESSION['orders'])) {
    header('Location: checkout.php');
    exit();
}

$controller = new Controller();
$phones = $controller->createPhonesFromJson('../data/phones.json');
$plans = $controller->createPhonePlansFromJson('../data/phone_plans.json');

$delivery = $_POST['delivery_method'] ?? ($_SESSION['selected_delivery'] ?? 'postnl');
if (!in_array($delivery, ['postnl', 'dhl'], true)) {
    $delivery = 'postnl';
}
$_SESSION['selected_delivery'] = $delivery;

$checkoutDetails = [
    'order_type' => $_POST['order_type'] ?? 'particulier',
    'salutation' => $_POST['salutation'] ?? 'meneer',
    'first_name' => trim($_POST['first_name'] ?? ''),
    'infix' => trim($_POST['infix'] ?? ''),
    'last_name' => trim($_POST['last_name'] ?? ''),
    'country' => trim($_POST['country'] ?? 'Nederland'),
    'postal_code' => trim($_POST['postal_code'] ?? ''),
    'house_number' => trim($_POST['house_number'] ?? ''),
    'mobile_number' => trim($_POST['mobile_number'] ?? ''),
    'phone_number' => trim($_POST['phone_number'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
    'newsletter' => isset($_POST['newsletter']) ? 1 : 0,
];

$_SESSION['checkout_details'] = $checkoutDetails;

$items = [];
$totalItems = 0;
foreach ($_SESSION['orders'] as $item) {
    $quantity = (int) ($item['quantity'] ?? 1);
    $price = (float) ($item['price'] ?? 0);
    $itemTotalPrice = $price * $quantity;
    $totalItems += $itemTotalPrice;

    if (($item['type'] ?? '') === 'phone') {
        $product = $phones[$item['phone_id']] ?? null;
        $name = $product ? $product->getBrand() . ' ' . $product->getModel() : 'Telefoon';
        $imagePath = $product ? $product->getImagePath() : '';
        $icon = '';
    } elseif (($item['type'] ?? '') === 'plan') {
        $product = $plans[$item['plan_id']] ?? null;
        $name = $product ? $product->getBrand() . ' abonnement' : 'Abonnement';
        $imagePath = '';
        $icon = 'bi-sim';
    } else {
        $name = 'Product';
        $imagePath = '';
        $icon = '';
    }

    $items[] = [
        'name' => $name,
        'quantity' => $quantity,
        'itemTotalPrice' => $itemTotalPrice,
        'image_path' => $imagePath,
        'icon' => $icon,
    ];
}

$deliveryCost = deliveryPrice($delivery);
$total = $totalItems + $deliveryCost;

if (!isset($_SESSION['paid_for_orders'])) {
    $_SESSION['paid_for_orders'] = [];
}

$_SESSION['paid_for_orders'][] = [
    'order_number' => 'TP' . date('YmdHis') . random_int(100, 999),
    'created_at' => date('d-m-Y H:i'),
    'payment_method' => 'iDEAL',
    'delivery' => $delivery,
    'delivery_label' => deliveryTitle($delivery),
    'delivery_price' => $deliveryCost,
    'checkout_details' => $checkoutDetails,
    'items' => $items,
    'total' => $total,
];

$latestOrder = end($_SESSION['paid_for_orders']);
if (is_array($latestOrder) && isset($latestOrder['order_number'])) {
    $_SESSION['order_success_message'] = 'Je bestelling ' . $latestOrder['order_number'] . ' is toegevoegd aan je profiel.';
}

unset($_SESSION['orders']);

header('Location: ../profile.php');
exit();
