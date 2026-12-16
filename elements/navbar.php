<?php
$searchQuery = $_GET['q'] ?? '';
$brand = $_GET['b'] ?? '';
?>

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
                    <a class="btn btn-primary w-100 mb-1" href="profile.php">Inloggen</a>

                    <div class="dropdown-divider"></div>

                    <a class="dropdown-item text-center" href="profile.php">Registreren</a>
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