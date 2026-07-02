<?php
require_once 'models/phone.class.php';
require_once 'classes/controller.class.php';

$controller = new Controller();
$phones = $controller->createPhonesFromJson('data/phones.json');

$sort  = $_GET['sort']  ?? 'popular';
$brand = $_GET['b'] ?? '';
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';

// SEARCH TERM MATCH (SERVER-SIDE)
if (!empty($searchQuery)) {
    $phones = array_filter($phones, function($phone) use ($searchQuery) {
        $nameMatch  = stripos($phone->getModel(), $searchQuery) !== false;
        $brandMatch = stripos($phone->getBrand(), $searchQuery) !== false;
        $descMatch  = stripos($phone->getDescription(), $searchQuery) !== false;
        
        return $nameMatch || $brandMatch || $descMatch;
    });
}

match ($sort) {
    'price_asc'  => usort($phones, fn($a, $b) => $a->getPrice() <=> $b->getPrice()),
    'price_desc' => usort($phones, fn($a, $b) => $b->getPrice() <=> $a->getPrice()),
    'newest'     => usort($phones, fn($a, $b) => $b->getReleaseDate() <=> $a->getReleaseDate()),
    default      => null
};
?>
<!DOCTYPE html>
<html lang="nl">

<head>
    <title>Alle Smartphones - TellYourPhone</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>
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
                <?php if(!empty($brand)): ?>
                    <input type="hidden" name="b" value="<?= htmlspecialchars($brand) ?>">
                <?php endif; ?>
                <input type="text" name="q" class="form-control" placeholder="Zoeken naar telefoons..." value="<?= htmlspecialchars($searchQuery) ?>" required>
                <button class="btn btn-outline-primary" type="submit">
                    <i class="bi bi-search"></i>
                </button>
            </form>
        </div>
    </header>

    <main class="my-5">
        <div class="row g-4">
            <!-- Filter Sidebar -->
            <div class="col-lg-3">
                <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 30px;">
                    <h5 class="text-primary mb-4 fw-bold"><i class="bi bi-funnel-fill me-2"></i>Filters</h5>

                    <!-- Merk Filter -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2">Merk</h6>
                        <div class="form-check mb-1">
                            <input class="form-check-input brand-filter" type="checkbox" id="brandApple" value="Apple" <?= $brand === 'apple' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="brandApple">Apple</label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input brand-filter" type="checkbox" id="brandSamsung" value="Samsung" <?= $brand === 'samsung' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="brandSamsung">Samsung</label>
                        </div>
                        <div class="form-check mb-1">
                            <input class="form-check-input brand-filter" type="checkbox" id="brandGoogle" value="Google" <?= $brand === 'google' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="brandGoogle">Google</label>
                        </div>
                        <div class="form-check">
                            <input class="form-check-input brand-filter" type="checkbox" id="brandOnePlus" value="OnePlus" <?= $brand === 'onePlus' ? 'checked' : '' ?>>
                            <label class="form-check-label" for="brandOnePlus">OnePlus</label>
                        </div>
                    </div>

                    <!-- Prijs Filter -->
                    <div class="mb-4">
                        <h6 class="fw-bold mb-2">Maandbedrag</h6>
                        <div class="row g-2">
                            <div class="col-6">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">€</span>
                                    <input type="number" class="form-control" id="priceMin" min="0" max="100" step="5" placeholder="Min" value="0">
                                </div>
                                <small class="text-muted">Minimum</small>
                            </div>
                            <div class="col-6">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text">€</span>
                                    <input type="number" class="form-control" id="priceMax" min="0" max="100" step="5" placeholder="Max" value="100">
                                </div>
                                <small class="text-muted">Maximum</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-primary m-0">Alle Smartphones</h2>
                    <select id="sortSelect" class="form-select w-auto border-0 shadow-sm">
                        <option value="popular" <?= $sort === 'popular'    ? 'selected' : '' ?>>Populair</option>
                        <option value="price_asc" <?= $sort === 'price_asc'  ? 'selected' : '' ?>>Prijs laag - hoog</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Prijs hoog - laag</option>
                        <option value="newest" <?= $sort === 'newest'     ? 'selected' : '' ?>>Nieuwste</option>
                    </select>
                </div>

                <div id="phonesGrid" class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4">
                    <?php foreach ($phones as $phone): ?>
                        <?= $phone->renderSmall() ?>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </main>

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
                    <li><a href="klantenservice.php" class="text-muted text-decoration-none-hover">Veelgestelde vragen</a></li>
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

    <script>
        // Run on load so pre-checked boxes from URL take effect
        applyFilters();

        // Close search bar on outside click
        document.addEventListener('click', function(e) {
            const searchCollapse = document.getElementById('searchCollapse');
            const searchToggle = document.getElementById('searchToggle');
            if (searchCollapse.classList.contains('show') &&
                !searchCollapse.contains(e.target) &&
                !searchToggle.contains(e.target)) {
                bootstrap.Collapse.getInstance(searchCollapse).hide();
            }
        });

        document.documentElement.style.setProperty('--navbar-height', document.querySelector('.navbar').offsetHeight + 'px');

        // --- Filtering ---
        function applyFilters() {
            const checkedBrands = [...document.querySelectorAll('.brand-filter:checked')].map(cb => cb.value);
            const priceMin = parseFloat(document.getElementById('priceMin').value) || 0;
            const priceMax = parseFloat(document.getElementById('priceMax').value) || Infinity;

            document.querySelectorAll('#phonesGrid .col[data-brand]').forEach(card => {
                const brand = card.dataset.brand;
                const price = parseFloat(card.dataset.price);

                const brandMatch = checkedBrands.length === 0 || checkedBrands.includes(brand);
                const priceMatch = price >= priceMin && price <= priceMax;

                card.style.display = brandMatch && priceMatch ? '' : 'none';
            });
        }

        function updateSortQuery() {
            const params = new URLSearchParams(window.location.search);
            params.set('sort', document.getElementById('sortSelect').value);
            window.location.search = params.toString();
        }

        document.querySelectorAll('.brand-filter').forEach(cb => cb.addEventListener('change', applyFilters));
        document.getElementById('priceMin').addEventListener('input', applyFilters);
        document.getElementById('priceMax').addEventListener('input', applyFilters);
        document.getElementById('sortSelect').addEventListener('change', updateSortQuery);
    </script>
</body>

</html>