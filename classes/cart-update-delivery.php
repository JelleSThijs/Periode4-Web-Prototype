<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deliveryMethod = $_POST['delivery_method'] ?? 'postnl';
    $allowedMethods = ['postnl', 'dhl'];

    if (!in_array($deliveryMethod, $allowedMethods, true)) {
        $deliveryMethod = 'postnl';
    }

    $_SESSION['selected_delivery'] = $deliveryMethod;
}

$returnTo = $_POST['return_to'] ?? 'checkout.php';
header('Location: ../' . $returnTo);
exit();