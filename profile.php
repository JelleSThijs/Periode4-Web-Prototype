<?php
session_start();

$paidOrders = $_SESSION['paid_for_orders'] ?? [];
$orderSuccessMessage = $_SESSION['order_success_message'] ?? '';
unset($_SESSION['order_success_message']);

function deliveryLabel(string $delivery): string
{
    return $delivery === 'dhl' ? 'DHL afhaalpunt' : 'PostNL thuisbezorging';
}
?>
<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mijn profiel - TellYourPhone</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">
    <header>
        <?php include 'elements/navbar.php'; ?>
    </header>

    <main class="container-fluid px-3 px-lg-5 py-4">
        <div class="bg-white rounded-4 shadow-sm p-4 p-lg-5 mx-auto" style="max-width: 1100px;">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
                <div>
                    <h1 class="h2 fw-bold text-dark mb-1">Mijn profiel</h1>
                    <p class="text-muted mb-0">Hier staan je betaalde bestellingen.</p>
                </div>
                <a href="index.php" class="btn btn-outline-primary">Terug naar home</a>
            </div>

            <?php if ($orderSuccessMessage !== ''): ?>
                <div class="alert alert-success border-0 shadow-sm rounded-4 mb-4" role="alert">
                    <?= htmlspecialchars($orderSuccessMessage) ?>
                </div>
            <?php endif; ?>

            <?php if (empty($paidOrders)): ?>
                <div class="text-center py-5 card border-0 shadow-sm rounded-4 bg-light bg-opacity-50 mx-auto" style="max-width: 760px;">
                    <i class="bi bi-bag text-muted display-1 mb-3"></i>
                    <h3 class="fw-bold text-dark">Nog geen bestellingen</h3>
                    <p class="text-muted mb-4">Zodra je met iDEAL betaalt, verschijnen je orders hier.</p>
                    <a href="checkout.php" class="btn btn-primary px-4 fw-semibold align-self-center">Ga naar checkout</a>
                </div>
            <?php else: ?>
                <div class="d-grid gap-3">
                    <?php foreach (array_reverse($paidOrders) as $order): ?>
                        <div class="card border-0 shadow-sm rounded-4 bg-light bg-opacity-50 border-primary-subtle">
                            <div class="card-body p-0">
                                <div class="d-flex align-items-stretch flex-column flex-lg-row overflow-hidden">
                                    <?php $primaryItem = $order['items'][0] ?? []; ?>
                                    <div class="bg-white border-end border-primary-subtle d-flex align-items-center justify-content-center flex-shrink-0 px-4 py-4" style="width: 100%; min-height: 180px; max-width: 220px;">
                                        <?php if (!empty($primaryItem['image_path'])): ?>
                                            <img src="<?= htmlspecialchars($primaryItem['image_path']) ?>" class="img-fluid" style="max-height: 120px; object-fit: contain;" alt="<?= htmlspecialchars($primaryItem['name'] ?? 'Bestelling') ?>">
                                        <?php else: ?>
                                            <i class="bi <?= htmlspecialchars($primaryItem['icon'] ?? 'bi-bag') ?> display-1 text-primary"></i>
                                        <?php endif; ?>
                                    </div>

                                    <div class="p-4 flex-grow-1">
                                        <div class="d-flex justify-content-between align-items-start gap-3 flex-wrap">
                                            <div>
                                                <div class="small text-muted">Bestelnr. <?= htmlspecialchars($order['order_number']) ?></div>
                                                <h5 class="fw-bold text-dark mb-1"><?= htmlspecialchars($order['checkout_details']['first_name'] ?? 'Klant') ?> <?= htmlspecialchars($order['checkout_details']['last_name'] ?? '') ?></h5>
                                                <div class="text-muted small"><?= htmlspecialchars($order['created_at']) ?></div>
                                            </div>
                                            <div class="text-end">
                                                <div class="fw-bold text-primary fs-5">€ <?= number_format((float) $order['total'], 2, ',', '.') ?></div>
                                                <div class="small text-muted"><?= htmlspecialchars($order['payment_method']) ?></div>
                                                <div class="small text-success fw-semibold">Betaald</div>
                                            </div>
                                        </div>

                                        <div class="mt-3 pt-3 border-top">
                                            <div class="d-flex justify-content-between align-items-center gap-3 small text-muted mb-1">
                                                <span>Bezorging: <?= htmlspecialchars(deliveryLabel($order['delivery'] ?? 'postnl')) ?></span>
                                                <span class="fw-semibold">€ <?= number_format((float) ($order['delivery_price'] ?? 0), 2, ',', '.') ?></span>
                                            </div>
                                            <ul class="list-unstyled mb-0 d-grid gap-2">
                                                <?php foreach ($order['items'] as $item): ?>
                                                    <li class="d-flex justify-content-between align-items-center gap-3 small text-muted">
                                                        <span><?= htmlspecialchars($item['name']) ?> × <?= (int) $item['quantity'] ?></span>
                                                        <span class="fw-semibold">€ <?= number_format((float) $item['itemTotalPrice'], 2, ',', '.') ?></span>
                                                    </li>
                                                <?php endforeach; ?>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer class="bg-white border-top mt-5 pt-5 pb-4">
        <?php include 'elements/footer.php'; ?>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>