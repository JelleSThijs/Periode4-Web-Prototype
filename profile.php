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
        <nav class="navbar navbar-expand-sm bg-white">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">
                    <img src="img/logo.png" alt="Avatar Logo" style="width:40px;" class="rounded-pill">
                    <span class="d-none d-md-inline">TellYourPhone</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#collapsibleNavbar" aria-controls="collapsibleNavbar" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="collapsibleNavbar">
                    <ul class="navbar-nav single-note">
                        <li class="nav-item dropdown">
                            <button class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown">Smartphones</button>
                            <ul class="dropdown-menu single-note-list">
                                <li><a class="dropdown-item" href="phones.php?b=apple">Apple</a></li>
                                <li><a class="dropdown-item" href="phones.php?b=samsung">Samsung</a></li>
                                <li><a class="dropdown-item" href="phones.php?b=google">Google</a></li>
                                <li><a class="dropdown-item" href="phones.php?b=onePlus">OnePlus</a></li>
                            </ul>
                        </li>
                        <li class="nav-item dropdown">
                            <button class="nav-link dropdown-toggle" role="button" data-bs-toggle="dropdown">Abonnementen</button>
                            <ul class="dropdown-menu single-note-list">
                                <li><a class="dropdown-item" href="phonePlans.php?b=KPN">KPN</a></li>
                                <li><a class="dropdown-item" href="phonePlans.php?b=Odido">Odido</a></li>
                                <li><a class="dropdown-item" href="phonePlans.php?b=Vodafone">Vodafone</a></li>
                                <li><a class="dropdown-item" href="phonePlans.php?b=Simyo">Simyo</a></li>
                            </ul>
                        </li>
                        <li class="nav-item"><a class="nav-link" href="customerService.php">Klantenservice</a></li>
                    </ul>
                </div>

                <ul class="navbar-nav ms-auto flex-row gap-1">
                    <li class="nav-item dropdown">
                        <button class="btn nav-link px-2" data-bs-toggle="dropdown" aria-label="User menu">
                            <i class="bi bi-person fs-5"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-3" style="min-width: 220px;">
                            <h6 class="dropdown-header">Inloggen</h6>
                            <div class="mb-2">
                                <input type="text" class="form-control form-control-sm" placeholder="Gebruikersnaam">
                            </div>
                            <div class="mb-2">
                                <input type="password" class="form-control form-control-sm" placeholder="Wachtwoord">
                            </div>
                            <button class="btn btn-primary btn-sm w-100 mb-2">Inloggen</button>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item text-center" href="#">Registreren</a>
                        </div>
                    </li>

                    <li class="nav-item">
                        <button class="btn nav-link px-2" id="searchToggle" data-bs-toggle="collapse" data-bs-target="#searchCollapse" aria-label="Search">
                            <i class="bi bi-search fs-5"></i>
                        </button>
                    </li>

                    <li class="nav-item">
                        <a href="checkout.php" class="btn nav-link px-2" aria-label="Winkelwagen">
                            <i class="bi bi-cart fs-5"></i>
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <div class="container-fluid collapse bg-white border-bottom align-content-center" id="searchCollapse">
            <form action="phones.php" method="GET" class="input-group px-2 py-2">
                <input type="text" name="q" class="form-control" placeholder="Zoeken naar telefoons..." required>
                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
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
        <div class="container-fluid px-3 px-lg-5">
            <div class="row g-4">
                <div class="col-md-3">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <img src="img/logo.png" alt="TellYourPhone Logo" style="width:30px;" class="rounded-pill">
                        <span class="fw-bold text-primary">TellYourPhone</span>
                    </div>
                    <p class="text-muted small">Jouw expert in smartphones en abonnementen. Altijd de beste deals overzichtelijk op één plek.</p>
                </div>

                <div class="col-6 col-md-3">
                    <h6 class="fw-bold text-dark mb-3">Populaire Telefoons</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="phone.php?id=0" class="text-muted text-decoration-none-hover">Apple iPhone 17 Pro</a></li>
                        <li><a href="phone.php?id=1" class="text-muted text-decoration-none-hover">Samsung Galaxy S26</a></li>
                        <li><a href="phone.php?id=2" class="text-muted text-decoration-none-hover">Google Pixel 10</a></li>
                        <li><a href="phone.php?id=3" class="text-muted text-decoration-none-hover">OnePlus 15</a></li>
                    </ul>
                </div>

                <div class="col-6 col-md-3">
                    <h6 class="fw-bold text-dark mb-3">Abonnementen</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="phonePlans.php?b=KPN" class="text-muted text-decoration-none-hover">KPN abonnementen</a></li>
                        <li><a href="phonePlans.php?b=Odido" class="text-muted text-decoration-none-hover">Odido abonnementen</a></li>
                        <li><a href="phonePlans.php?b=Vodafone" class="text-muted text-decoration-none-hover">Vodafone abonnementen</a></li>
                        <li><a href="phonePlans.php?b=Simyo" class="text-muted text-decoration-none-hover">Simyo sim only</a></li>
                    </ul>
                </div>

                <div class="col-md-3">
                    <h6 class="fw-bold text-dark mb-3">Klantenservice & Info</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="customerService.php" class="text-muted text-decoration-none-hover">Veelgestelde vragen</a></li>
                        <li><a href="#" class="text-muted text-decoration-none-hover">Privacybeleid</a></li>
                        <li><a href="#" class="text-muted text-decoration-none-hover">Algemene voorwaarden</a></li>
                        <li><a href="#" class="text-muted text-decoration-none-hover">Contact</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>