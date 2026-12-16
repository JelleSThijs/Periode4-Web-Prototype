<?php
// 1. Initialize sessions at the absolute top to monitor shopping cart matrices
session_start();

require_once 'models/phone.class.php';
require_once 'classes/controller.class.php';

$controller = new Controller();
$phones = $controller->createPhonesFromJson('data/phones.json');

// Safely ensure an ID exists in the query parameters
$phoneId = isset($_GET["id"]) ? (int)$_GET["id"] : 0;
$phone = $phones[$phoneId];
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <title>TellYourPhone - <?php echo htmlspecialchars($phone->getFullName()); ?></title>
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

    <main>
        <?php if (isset($_GET['status']) && $_GET['status'] === 'success'): ?>
            <div class="container mt-3" style="max-width: 1100px;">
                <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm d-flex align-items-center" role="alert">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <div>
                        <strong>Succes!</strong> Het toestel is succesvol toegevoegd aan uw winkelwagen.
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            </div>
        <?php endif; ?>

        <?php echo $phone->renderDetail(); ?>
    </main>

    <footer class="bg-white border-top mt-5 pt-5 pb-4">
        <?php include 'elements/footer.php'; ?>
    </footer>
</body>

<script>
    document.addEventListener('click', function(e) {
        const searchCollapse = document.getElementById('searchCollapse');
        const searchToggle = document.getElementById('searchToggle');

        if (searchCollapse.classList.contains('show') &&
            !searchCollapse.contains(e.target) &&
            !searchToggle.contains(e.target)) {
            bootstrap.Collapse.getInstance(searchCollapse).hide();
        }
    });

    // get navbar height
    document.documentElement.style.setProperty('--navbar-height', document.querySelector('.navbar').offsetHeight + 'px');
</script>

</html>