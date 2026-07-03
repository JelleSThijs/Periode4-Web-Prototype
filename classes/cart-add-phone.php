<?php
session_start();
require_once '../classes/controller.class.php';
require_once '../models/phone.class.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect phone-specific data from the form
    $phoneId  = isset($_POST['phone_id']) ? (int) $_POST['phone_id'] : null;
    $color    = $_POST['color'] ?? 'N.v.t.';
    $plan     = $_POST['plan'] ?? 'los_toestel';
    $delivery = $_POST['delivery'] ?? 'postnl';

    $controller = new Controller();
    $phones = $controller->createPhonesFromJson('../data/phones.json');
    $phone = ($phoneId !== null && isset($phones[$phoneId])) ? $phones[$phoneId] : null;
    $basePrice = $phone ? $phone->getPrice() : 0;
    $planSurcharge = $plan === 'kpn_abonnement' ? 20 : 0;
    $price = $basePrice + $planSurcharge;

    $_SESSION['selected_delivery'] = $delivery;

    // Validate that we have a phone ID
    if ($phoneId !== null) {
        if (!isset($_SESSION['orders'])) {
            $_SESSION['orders'] = [];
        }

        // Create a unique key for this phone configuration.
        $orderKey = 'phone_' . $phoneId . '_' . md5($color . $plan);

        if (isset($_SESSION['orders'][$orderKey])) {
            $_SESSION['orders'][$orderKey]['quantity'] += 1;
        } else {
            $_SESSION['orders'][$orderKey] = [
                'type'     => 'phone',
                'key'      => $orderKey,
                'phone_id' => $phoneId,
                'color'    => $color,
                'plan'     => $plan,
                'base_price' => $basePrice,
                'plan_surcharge' => $planSurcharge,
                'price'    => $price,
                'quantity' => 1
            ];
        }
    }
}

header("Location: ../checkout.php?status=success");
exit();