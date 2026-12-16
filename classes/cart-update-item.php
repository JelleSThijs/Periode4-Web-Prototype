<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $orderKey = $_POST['order_key'] ?? '';
    $quantity = isset($_POST['quantity']) ? (int) $_POST['quantity'] : 1;

    if ($orderKey !== '' && isset($_SESSION['orders'][$orderKey])) {
        if ($quantity <= 0) {
            unset($_SESSION['orders'][$orderKey]);
        } else {
            $_SESSION['orders'][$orderKey]['quantity'] = $quantity;
        }
    }
}

header('Location: ../checkout.php');
exit();