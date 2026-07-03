<?php
session_start();
require_once 'models/phone.class.php';
require_once 'classes/controller.class.php';
require_once 'models/phonePlans.class.php';


// Fetch the list of phones to match against the session cart
$controller = new Controller();
$phones = $controller->createPhonesFromJson('data/phones.json');
$plans = $controller->createPhonePlansFromJson('data/phone_plans.json');
$brand = $_GET['b'] ?? '';
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';
$checkoutDetails = $_SESSION['checkout_details'] ?? [];

$cartItems = [];
$totalCartPrice = 0;
$selectedDelivery = $_SESSION['selected_delivery'] ?? 'postnl';

if (!empty($_SESSION['orders'])) {
    foreach ($_SESSION['orders'] as $item) {
        $product = null;
        $name = 'Product';
        $img = '';
        $icon = '';
        $price = 0;

        if (($item['type'] ?? '') === 'phone') {
            $product = $phones[$item['phone_id']] ?? null;
            if ($product) {
                $name = $product->getBrand() . ' ' . $product->getModel();
                $img = $product->getImagePath();
            }
        } elseif (($item['type'] ?? '') === 'plan') {
            $product = $plans[$item['plan_id']] ?? null;
            if ($product) {
                $name = $product->getBrand() . ' abonnement';
                $icon = 'bi-sim';
            }
        }

        if (!$product) {
            continue;
        }

        $price = isset($item['price']) ? (float) $item['price'] : ($product ? $product->getPrice() : 0);
        $quantity = $item['quantity'] ?? 1;
        $itemTotalPrice = $price * $quantity;
        $totalCartPrice += $itemTotalPrice;

        $cartItems[] = [
            'key' => $item['key'] ?? '',
            'name' => $name,
            'img' => $img,
            'icon' => $icon,
            'price' => $price,
            'quantity' => $quantity,
            'itemTotalPrice' => $itemTotalPrice,
        ];
    }
}

function deliveryLabel(string $delivery): string
{
    return $delivery === 'dhl' ? 'DHL' : 'PostNL';
}

function deliveryPrice(string $delivery): float
{
    return $delivery === 'dhl' ? 1.00 : 0.00;
}

function deliveryTitle(string $delivery): string
{
    return $delivery === 'dhl' ? 'DHL afhaalpunt' : 'PostNL thuisbezorging';
}
?>

<!DOCTYPE html>
<html lang="nl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bezorging - TellYourPhone</title>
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
                        <li class="nav-item"><a class="nav-link" href="#">Klantenservice</a></li>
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
                <?php if (!empty($brand)): ?>
                    <input type="hidden" name="b" value="<?= htmlspecialchars($brand) ?>">
                <?php endif; ?>
                <input type="text" name="q" class="form-control" placeholder="Zoeken naar telefoons..." value="<?= htmlspecialchars($searchQuery) ?>" required>
                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
    </header>

<main class="container-fluid px-3 px-lg-5 py-4">
    <?php if (empty($cartItems)): ?>
        <div class="text-center py-5 card border-0 shadow-sm rounded-4 bg-white mx-auto" style="max-width: 760px;">
            <i class="bi bi-cart-x text-muted display-1 mb-3"></i>
            <h3 class="fw-bold text-dark">Je winkelwagen is leeg</h3>
            <p class="text-muted mb-4">Voeg eerst een apparaat of plan toe.</p>
            <a href="index.php" class="btn btn-primary px-4 fw-semibold align-self-center">Bekijk aanbod</a>
        </div>
    <?php else: ?>
        <div class="d-flex justify-content-center mb-4">
            <div id="checkoutStepper" class="d-flex align-items-start gap-3 gap-lg-4 flex-wrap justify-content-center">
                <div class="text-center" data-step-indicator="1">
                    <div class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center fw-bold" style="width: 42px; height: 42px;">1</div>
                    <div class="mt-2 small fw-semibold text-dark">Bezorging</div>
                </div>
                <div class="flex-grow-1 align-self-center border-top mt-3" style="min-width: 70px; max-width: 130px;"></div>
                <div class="text-center opacity-50" data-step-indicator="2">
                    <div class="rounded-circle bg-secondary-subtle text-secondary d-inline-flex align-items-center justify-content-center fw-bold" style="width: 42px; height: 42px;">2</div>
                    <div class="mt-2 small fw-semibold">Je gegevens</div>
                </div>
                <div class="flex-grow-1 align-self-center border-top mt-3" style="min-width: 70px; max-width: 130px;"></div>
                <div class="text-center opacity-50" data-step-indicator="3">
                    <div class="rounded-circle bg-secondary-subtle text-secondary d-inline-flex align-items-center justify-content-center fw-bold" style="width: 42px; height: 42px;">3</div>
                    <div class="mt-2 small fw-semibold">Betaling</div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="bg-white rounded-4 shadow-sm p-4 p-lg-5">
                    <form method="POST" action="payment.php" id="checkoutForm" novalidate>
                        <div id="checkoutCarousel" class="carousel slide" data-bs-ride="false" data-bs-touch="false" data-bs-interval="false">
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <h1 class="h2 fw-bold text-dark mb-4">Bezorging</h1>

                                    <label for="deliveryPost" class="border rounded-4 p-3 p-lg-4 mb-4 bg-light bg-opacity-50 border-primary-subtle d-block text-decoration-none text-reset" style="cursor: pointer;">
                                        <div class="d-flex justify-content-between align-items-start gap-3">
                                            <div class="d-flex gap-3">
                                                <input class="form-check-input mt-1" type="radio" name="delivery_method" value="postnl" id="deliveryPost" <?= $selectedDelivery === 'postnl' ? 'checked' : '' ?>>
                                                <div>
                                                    <label for="deliveryPost" class="fw-bold text-dark d-block mb-1">PostNL thuisbezorging</label>
                                                    <div class="text-muted small">Bezorging aan huis op het adres van je keuze</div>
                                                    <div class="text-success small mt-1">Voor 23:59 uur besteld, morgen in huis</div>
                                                </div>
                                            </div>
                                            <span class="fw-bold text-warning-emphasis">Gratis</span>
                                        </div>
                                    </label>

                                    <label for="deliveryDhl" class="border rounded-4 p-3 p-lg-4 mb-4 d-block text-decoration-none text-reset" style="cursor: pointer;">
                                        <div class="d-flex justify-content-between align-items-start gap-3">
                                            <div class="d-flex gap-3">
                                                <input class="form-check-input mt-1" type="radio" name="delivery_method" value="dhl" id="deliveryDhl" <?= $selectedDelivery === 'dhl' ? 'checked' : '' ?>>
                                                <div>
                                                    <label for="deliveryDhl" class="fw-bold text-dark d-block mb-1">DHL afhaalpunt</label>
                                                    <div class="text-muted small">Ophalen bij een DHL ServicePoint bij jou in de buurt</div>
                                                    <div class="text-success small mt-1">Vandaag besteld, morgen klaar om op te halen</div>
                                                </div>
                                            </div>
                                            <span class="fw-bold text-dark">€ 1,00</span>
                                        </div>
                                    </label>

                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="button" class="btn btn-primary px-5 py-3 fw-semibold rounded-3" data-bs-target="#checkoutCarousel" data-bs-slide="next">Volgende <i class="bi bi-arrow-right ms-2"></i></button>
                                    </div>
                                </div>

                                <div class="carousel-item">
                                    <h1 class="h2 fw-bold text-dark mb-4">Je gegevens</h1>

                                    <div class="d-grid gap-4">
                                        <div>
                                            <label class="form-label fw-semibold">Type bestelling</label>
                                            <div class="d-flex gap-4 flex-wrap">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="order_type" id="orderParticulier" value="particulier" <?= (($checkoutDetails['order_type'] ?? 'particulier') === 'particulier') ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="orderParticulier">Particulier</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="order_type" id="orderZakelijk" value="zakelijk" <?= (($checkoutDetails['order_type'] ?? '') === 'zakelijk') ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="orderZakelijk">Zakelijk</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div>
                                            <label class="form-label fw-semibold">Aanhef</label>
                                            <div class="d-flex gap-4 flex-wrap">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="salutation" id="salutationMeneer" value="meneer" <?= (($checkoutDetails['salutation'] ?? 'meneer') === 'meneer') ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="salutationMeneer">Meneer</label>
                                                </div>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="radio" name="salutation" id="salutationMevrouw" value="mevrouw" <?= (($checkoutDetails['salutation'] ?? '') === 'mevrouw') ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="salutationMevrouw">Mevrouw</label>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">Voornaam</label>
                                                <input type="text" class="form-control" name="first_name" value="<?= htmlspecialchars($checkoutDetails['first_name'] ?? '') ?>" required>
                                            </div>
                                            <div class="col-md-3">
                                                <label class="form-label fw-semibold">Tussenvoegsel</label>
                                                <input type="text" class="form-control" name="infix" value="<?= htmlspecialchars($checkoutDetails['infix'] ?? '') ?>">
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label fw-semibold">Achternaam</label>
                                                <input type="text" class="form-control" name="last_name" value="<?= htmlspecialchars($checkoutDetails['last_name'] ?? '') ?>" required>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">Land</label>
                                                <select class="form-select" name="country">
                                                    <option <?= (($checkoutDetails['country'] ?? 'Nederland') === 'Nederland') ? 'selected' : '' ?>>Nederland</option>
                                                    <option <?= (($checkoutDetails['country'] ?? '') === 'België') ? 'selected' : '' ?>>België</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">Postcode</label>
                                                <input type="text" class="form-control" name="postal_code" value="<?= htmlspecialchars($checkoutDetails['postal_code'] ?? '') ?>" placeholder="9701 DA" required>
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label fw-semibold">Huisnummer</label>
                                                <input type="text" class="form-control" name="house_number" value="<?= htmlspecialchars($checkoutDetails['house_number'] ?? '') ?>" placeholder="8" required>
                                            </div>
                                        </div>

                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Mobiele telefoonnummer</label>
                                                <input type="tel" class="form-control" name="mobile_number" value="<?= htmlspecialchars($checkoutDetails['mobile_number'] ?? '') ?>" placeholder="06 00000000">
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label fw-semibold">Vast telefoonnummer</label>
                                                <input type="tel" class="form-control" name="phone_number" value="<?= htmlspecialchars($checkoutDetails['phone_number'] ?? '') ?>" placeholder="050 000 00 00">
                                            </div>
                                        </div>

                                        <div class="row g-3 align-items-end">
                                            <div class="col-md-8">
                                                <label class="form-label fw-semibold">E-mailadres</label>
                                                <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($checkoutDetails['email'] ?? '') ?>" placeholder="jansen@mijnweb.nl" required>
                                            </div>
                                            <div class="col-md-4">
                                                <div class="form-check mt-4 pt-2">
                                                    <input class="form-check-input" type="checkbox" name="newsletter" id="newsletter" <?= !isset($checkoutDetails['newsletter']) || $checkoutDetails['newsletter'] ? 'checked' : '' ?>>
                                                    <label class="form-check-label" for="newsletter">Nieuwsbrief ontvangen</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-outline-secondary px-4 py-3 fw-semibold rounded-3" data-bs-target="#checkoutCarousel" data-bs-slide="prev">Terug</button>
                                        <button type="button" class="btn btn-primary px-5 py-3 fw-semibold rounded-3" data-bs-target="#checkoutCarousel" data-bs-slide="next">Volgende <i class="bi bi-arrow-right ms-2"></i></button>
                                    </div>
                                </div>

                                <div class="carousel-item">
                                    <h1 class="h2 fw-bold text-dark mb-4">Betaling</h1>
                                    <p class="text-muted mb-4">Kies je betaalmethode om de bestelling af te ronden.</p>

                                    <div class="border rounded-4 p-3 p-lg-4 mb-4 bg-light bg-opacity-50 border-primary-subtle">
                                        <div class="d-flex align-items-center gap-3">
                                            <input class="form-check-input" type="radio" checked>
                                            <div class="d-flex align-items-center gap-3 flex-grow-1">
                                                <div class="rounded-3 bg-white border d-inline-flex align-items-center justify-content-center" style="width: 54px; height: 54px;">
                                                    <i class="bi bi-bank fs-2 text-primary"></i>
                                                </div>
                                                <div>
                                                    <div class="fw-bold text-dark">iDEAL</div>
                                                    <div class="text-muted small">Betaal direct via je eigen bank</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-3">
                                        <span class="text-muted">Bezorging</span>
                                        <span id="checkoutDeliveryMethod" class="fw-semibold text-dark"><?= htmlspecialchars(deliveryTitle($selectedDelivery)) ?></span>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center mb-4">
                                        <span class="text-muted">Totaal</span>
                                        <span id="checkoutTotalPrice" class="fw-bold text-primary fs-4">€ <?= number_format($totalCartPrice + deliveryPrice($selectedDelivery), 2, ',', '.') ?></span>
                                    </div>

                                    <div class="d-flex justify-content-between mt-4">
                                        <button type="button" class="btn btn-outline-secondary px-4 py-3 fw-semibold rounded-3" data-bs-target="#checkoutCarousel" data-bs-slide="prev">Terug</button>
                                        <button type="submit" name="payment_method" value="ideal" class="btn btn-success px-5 py-3 fw-semibold rounded-3">Betaal met iDEAL</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 mb-3">
                    <div class="card-body p-3 p-lg-4">
                        <h5 class="fw-bold text-dark mb-3">Dit is straks van jou</h5>
                        <div class="d-grid gap-3">
                            <?php foreach ($cartItems as $cartItem): ?>
                                <div class="d-flex align-items-center gap-3 pb-3 border-bottom">
                                    <div class="bg-white rounded-3 border d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px;">
                                        <?php if (!empty($cartItem['img'])): ?>
                                            <img src="<?= htmlspecialchars($cartItem['img']) ?>" class="img-fluid" style="max-height: 42px; object-fit: contain;" alt="<?= htmlspecialchars($cartItem['name']) ?>">
                                        <?php else: ?>
                                            <i class="bi bi-sim fs-3 text-primary"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold text-dark small"><?= htmlspecialchars($cartItem['name']) ?></div>
                                        <form action="classes/cart-update-item.php" method="POST" class="d-inline-flex align-items-center gap-2 mt-1">
                                            <input type="hidden" name="order_key" value="<?= htmlspecialchars($cartItem['key']) ?>">
                                            <label class="text-muted small mb-0" for="qty-<?= md5($cartItem['key']) ?>">Aantal:</label>
                                            <select id="qty-<?= md5($cartItem['key']) ?>" name="quantity" class="form-select form-select-sm w-auto" onchange="this.form.submit()">
                                                <?php for ($count = 0; $count <= 10; $count++): ?>
                                                    <option value="<?= $count ?>" <?= $count === (int) $cartItem['quantity'] ? 'selected' : '' ?>><?= $count ?></option>
                                                <?php endfor; ?>
                                            </select>
                                        </form>
                                        <div class="text-primary small fw-semibold">€ <?= number_format((float) $cartItem['price'], 2, ',', '.') ?> /md</div>
                                    </div>
                                    <div class="text-end small fw-bold text-dark">€ <?= number_format((float) $cartItem['itemTotalPrice'], 2, ',', '.') ?></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center small">
                            <span class="fw-semibold text-dark">Bezorging</span>
                            <span id="summaryDeliveryLabel" class="text-dark fw-semibold"><?= htmlspecialchars(deliveryTitle($selectedDelivery)) ?></span>
                        </div>
                        <a href="checkout.php" class="d-inline-block mt-3 small text-primary text-decoration-none">Terug naar mijn winkelwagen</a>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-3 p-lg-4">
                        <h6 class="fw-bold text-dark mb-3">We gaan tot het uiterste voor je:</h6>
                        <ul class="list-unstyled mb-0 d-grid gap-2 small">
                            <li class="d-flex align-items-start gap-2"><i class="bi bi-check-circle-fill text-success mt-1"></i><span>31 dagen bedenktijd</span></li>
                            <li class="d-flex align-items-start gap-2"><i class="bi bi-check-circle-fill text-success mt-1"></i><span>Gratis retourneren</span></li>
                            <li class="d-flex align-items-start gap-2"><i class="bi bi-check-circle-fill text-success mt-1"></i><span>Klantenservice dagelijks bereikbaar</span></li>
                        </ul>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 mt-3">
                    <div class="card-body p-3 p-lg-4 d-flex justify-content-between align-items-center">
                        <span class="fw-semibold text-dark">Totaal</span>
                        <span id="summaryTotalPrice" class="fw-bold text-primary fs-5">€ <?= number_format($totalCartPrice + deliveryPrice($selectedDelivery), 2, ',', '.') ?></span>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const checkoutCarousel = document.getElementById('checkoutCarousel');
            const checkoutForm = document.getElementById('checkoutForm');
            const stepIndicators = document.querySelectorAll('#checkoutStepper [data-step-indicator]');
            const deliveryRadios = document.querySelectorAll('input[name="delivery_method"]');
            const summaryDeliveryLabel = document.getElementById('summaryDeliveryLabel');
            const checkoutDeliveryMethod = document.getElementById('checkoutDeliveryMethod');
            const summaryTotalPrice = document.getElementById('summaryTotalPrice');
            const checkoutTotalPrice = document.getElementById('checkoutTotalPrice');
            const baseTotal = <?= json_encode($totalCartPrice) ?>;
            const carouselInstance = checkoutCarousel && window.bootstrap ? bootstrap.Carousel.getOrCreateInstance(checkoutCarousel) : null;

            function formatMoney(amount) {
                return '€ ' + amount.toFixed(2).replace('.', ',');
            }

            function deliveryLabel(delivery) {
                return delivery === 'dhl' ? 'DHL afhaalpunt' : 'PostNL thuisbezorging';
            }

            function deliveryFee(delivery) {
                return delivery === 'dhl' ? 1 : 0;
            }

            function setActiveStep(step) {
                stepIndicators.forEach((indicator) => {
                    const indicatorStep = Number(indicator.dataset.stepIndicator);
                    const circle = indicator.querySelector('.rounded-circle');

                    if (indicatorStep <= step) {
                        indicator.classList.remove('opacity-50');
                        if (circle) {
                            circle.classList.remove('bg-secondary-subtle', 'text-secondary');
                            circle.classList.add('bg-primary', 'text-white');
                        }
                    } else {
                        indicator.classList.add('opacity-50');
                        if (circle) {
                            circle.classList.remove('bg-primary', 'text-white');
                            circle.classList.add('bg-secondary-subtle', 'text-secondary');
                        }
                    }
                });
            }

            function updateDeliverySummary() {
                const selectedRadio = document.querySelector('input[name="delivery_method"]:checked');
                const delivery = selectedRadio ? selectedRadio.value : 'postnl';
                const total = baseTotal + deliveryFee(delivery);

                if (summaryDeliveryLabel) {
                    summaryDeliveryLabel.textContent = deliveryLabel(delivery);
                }

                if (checkoutDeliveryMethod) {
                    checkoutDeliveryMethod.textContent = deliveryLabel(delivery);
                }

                if (summaryTotalPrice) {
                    summaryTotalPrice.textContent = formatMoney(total);
                }

                if (checkoutTotalPrice) {
                    checkoutTotalPrice.textContent = formatMoney(total);
                }
            }

            deliveryRadios.forEach((radio) => radio.addEventListener('change', updateDeliverySummary));
            updateDeliverySummary();
            setActiveStep(1);

            if (checkoutCarousel && window.bootstrap) {
                checkoutCarousel.addEventListener('slid.bs.carousel', function(event) {
                    const items = Array.from(checkoutCarousel.querySelectorAll('.carousel-item'));
                    const activeIndex = items.indexOf(event.relatedTarget);
                    setActiveStep(activeIndex + 1);
                });
            }
        });
    </script>

    <!-- FOOTER -->
    <footer class="bg-white border-top mt-5 pt-5 pb-4">
        <div class="container">
            <div class="row g-4">
                <!-- Column 1: Brand Info -->
                <div class="col-md-3">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <img src="img/logo.png" alt="TellYourPhone Logo" style="width:30px;" class="rounded-pill">
                        <span class="fw-bold text-primary">TellYourPhone</span>
                    </div>
                    <p class="text-muted small">Jouw expert in smartphones en abonnementen. Altijd de beste deals overzichtelijk op één plek.</p>
                </div>

                <!-- Column 2: Popular Phones (from index.php) -->
                <div class="col-6 col-md-3">
                    <h6 class="fw-bold text-dark mb-3">Populaire Telefoons</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="phone.php?id=0" class="text-muted text-decoration-none-hover">Apple iPhone 17 Pro</a></li>
                        <li><a href="phone.php?id=1" class="text-muted text-decoration-none-hover">Samsung Galaxy S26</a></li>
                        <li><a href="phone.php?id=2" class="text-muted text-decoration-none-hover">Google Pixel 10</a></li>
                        <li><a href="phone.php?id=3" class="text-muted text-decoration-none-hover">OnePlus 15</a></li>
                    </ul>
                </div>

                <!-- Column 3: Phone Plans -->
                <div class="col-6 col-md-3">
                    <h6 class="fw-bold text-dark mb-3">Abonnementen</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="phonePlans.php?b=KPN" class="text-muted text-decoration-none-hover">KPN abonnementen</a></li>
                        <li><a href="phonePlans.php?b=Odido" class="text-muted text-decoration-none-hover">Odido abonnementen</a></li>
                        <li><a href="phonePlans.php?b=Vodafone" class="text-muted text-decoration-none-hover">Vodafone abonnementen</a></li>
                        <li><a href="phonePlans.php?b=Simyo" class="text-muted text-decoration-none-hover">Simyo sim only</a></li>
                    </ul>
                </div>

                <!-- Column 4: Customer Service & Legal -->
                <div class="col-md-3">
                    <h6 class="fw-bold text-dark mb-3">Klantenservice & Info</h6>
                    <ul class="list-unstyled small d-grid gap-2">
                        <li><a href="customerService.php" class="text-muted text-decoration-none-hover">Veelgestelde vragen</a></li>
                        <li><a href="privacy.php" class="text-muted text-decoration-none-hover">Privacybeleid</a></li>
                        <li><a href="voorwaarden.php" class="text-muted text-decoration-none-hover">Algemene Voorwaarden</a></li>
                        <li><a href="cookies.php" class="text-muted text-decoration-none-hover">Cookie-instellingen</a></li>
                    </ul>
                </div>
            </div>

            <hr class="my-4 text-muted opacity-25">

            <!-- Bottom bar -->
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2 small text-muted">
                <span>&copy; 2026 TellYourPhone. Alle rechten voorbehouden.</span>
                <div class="d-flex gap-3 fs-5">
                    <a href="#" class="text-muted"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-muted"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-muted"><i class="bi bi-twitter-x"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>