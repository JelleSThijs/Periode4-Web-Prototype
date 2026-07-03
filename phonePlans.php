<?php
require_once 'models/phoneplans.class.php';
require_once 'classes/controller.class.php';

$controller = new Controller();
$plans = $controller->createPhonePlansFromJson('data/phone_plans.json');

$sort        = $_GET['sort'] ?? 'popular';
$brand       = $_GET['b'] ?? '';
$searchQuery = $_GET['q'] ?? ''; // Fixed undefined variable error for header search form

// Sort matching logic mapped to PhonePlan parameters
match ($sort) {
    'price_asc'  => usort($plans, fn($a, $b) => $a->getPrice() <=> $b->getPrice()),
    'price_desc' => usort($plans, fn($a, $b) => $b->getPrice() <=> $a->getPrice()),
    'data_desc'  => usort($plans, fn($a, $b) => $b->getDataGb() <=> $a->getDataGb()), // Most data first
    default      => null
};
?>
<!DOCTYPE html>
<html lang="nl">

<head>
    <title>Alle Abonnementen - TellYourPhone</title>
    <meta charset="utf-8">
    
    <!-- Makes the page responsive on mobile devices -->
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Latest compiled and minified CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

    <!-- load the font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&display=swap" rel="stylesheet">

    <!-- Official bootstrap icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header>
        <?php include 'elements/navbar.php'; ?>
    </header>

    <main class="my-5 container-fluid">
        <div class="row g-4">
            <div class="col-lg-3">
                <div class="card border-0 shadow-sm p-4 sticky-top" style="top: 30px;">
                    <h5 class="text-primary mb-4 fw-bold"><i class="bi bi-funnel-fill me-2"></i>Filters</h5>

                    <div class="mb-4">
                        <h6 class="fw-bold mb-2">Provider</h6>
                        <?php
                        $providers = ['KPN', 'Odido', 'Vodafone', 'Simyo'];
                        foreach ($providers as $p):
                            $checked = (strcasecmp($brand, $p) === 0) ? 'checked' : '';
                        ?>
                            <div class="form-check mb-1">
                                <input class="form-check-input brand-filter" type="checkbox" id="brand<?= $p ?>" value="<?= $p ?>" <?= $checked ?>>
                                <label class="form-check-label" for="brand<?= $p ?>"><?= $p ?></label>
                            </div>
                        <?php endforeach; ?>
                    </div>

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

            <div class="col-lg-9">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="text-primary m-0">Alle Abonnementen</h2>
                    <select id="sortSelect" class="form-select w-auto border-0 shadow-sm">
                        <option value="popular" <?= $sort === 'popular'    ? 'selected' : '' ?>>Populair</option>
                        <option value="price_asc" <?= $sort === 'price_asc'  ? 'selected' : '' ?>>Prijs laag - hoog</option>
                        <option value="price_desc" <?= $sort === 'price_desc' ? 'selected' : '' ?>>Prijs hoog - laag</option>
                        <option value="data_desc" <?= $sort === 'data_desc'  ? 'selected' : '' ?>>Meeste data</option>
                    </select>
                </div>

                <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 g-4" id="plansContainer">
                    <?php if (empty($plans)): ?>
                        <div class="col-12 text-center py-5">
                            <p class="text-muted">Geen abonnementen gevonden voor de geselecteerde filters.</p>
                        </div>
                    <?php else: ?>
                        <?php foreach ($plans as $plan): ?>
                            <?= $plan->renderSmall() ?>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-white border-top mt-5 pt-5 pb-4">
        <?php include 'elements/footer.php'; ?>
    </footer>

    <script>
        // Run filters immediately on load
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

        const sortSelect = document.getElementById('sortSelect');

        // --- Filtering Engine ---
        function applyFilters() {
            const checkedBrands = [...document.querySelectorAll('.brand-filter:checked')].map(cb => cb.value.toLowerCase());
            const priceMin = parseFloat(document.getElementById('priceMin').value) || 0;
            const priceMax = parseFloat(document.getElementById('priceMax').value) || Infinity;

            document.querySelectorAll('#plansContainer .col').forEach(card => {
                const brand = card.dataset.brand ? card.dataset.brand.toLowerCase() : '';
                const price = card.dataset.price ? parseFloat(card.dataset.price) : 0;

                // If a specific brand context was set via PHP, client-side checkboxes handle interactive toggles.
                const brandMatch = checkedBrands.length === 0 || checkedBrands.includes(brand);
                const priceMatch = price >= priceMin && price <= priceMax;

                card.style.display = brandMatch && priceMatch ? '' : 'none';
            });
        }

        function updateSortQuery() {
            const params = new URLSearchParams(window.location.search);
            params.set('sort', sortSelect.value);
            window.location.search = params.toString();
        }

        document.querySelectorAll('.brand-filter').forEach(cb => cb.addEventListener('change', applyFilters));
        document.getElementById('priceMin').addEventListener('input', applyFilters);
        document.getElementById('priceMax').addEventListener('input', applyFilters);
        sortSelect.addEventListener('change', updateSortQuery);
    </script>
</body>

</html>