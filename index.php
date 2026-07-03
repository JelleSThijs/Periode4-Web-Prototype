<!DOCTYPE html>
<html lang="en">

<head>
    <title>TellYourPhone</title>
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
        <!-- Carousel -->
        <div class="container-fluid mt-5 mb-5">
            <div id="featured-phones" class="carousel carousel-dark slide" data-bs-ride="carousel">
                <div class="carousel-inner h-100">
                    <div class="carousel-item h-100 overflow-hidden border-5 rounded-5 border border-primary-subtle active">
                        <!-- Card 1: iPhone 17 Pro -->
                        <div class="card bg-primary border-0 h-100">
                            <div class="row g-0 h-100">
                                <div class="col-5 d-flex justify-content-center align-items-center position-relative">
                                    <img src="img/background/stagepiano.webp" class="img-fluid bg-img">
                                    <img src="img/phones/iphone 17 pro.png" class="img-fluid h-100" style="object-fit:contain; z-index: 10;" alt="Apple iPhone 17 Pro">
                                </div>
                                <div class="col-7 d-flex flex-column justify-content-center border-start border-5 border-primary-subtle">
                                    <div class="card-header">
                                        <p class="mb-1 text-white">Apple</p>
                                        <h5 class="card-title text-white">iPhone 17 Pro <span class="badge bg-light text-primary">NIEUW</span></h5>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text text-white">Uitgerust met de grensverleggende A19 Pro-chip, een volledig vernieuwd titanium design hives en geavanceerde Apple Intelligence-functies.</p>
                                        <div class="mt-3 p-2 rounded-3 bg-white bg-opacity-10 d-flex gap-2 align-items-stretch">
                                            <div class="d-flex align-items-center text-white fs-4 flex-shrink-0">
                                                <img src="img/ThomasApple.png" alt="user avatar" class="rounded-circle" width="48px" height="48px">
                                            </div>
                                            <div class="d-flex flex-column gap-1 flex-grow-1">
                                                <div class="d-flex align-items-center gap-2 text-white small flex-wrap">
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <span>4,9/5 uit 1.842 reviews</span>
                                                </div>
                                                <div class="d-flex h-25">
                                                    <p class="mb-0 text-white small fst-italic">"De camera en het scherm zijn echt next level. Snelste iPhone die ik ooit heb gehad."</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <a href="phone.php?id=0" class="btn btn-light btn-sm fw-semibold">Shop nu</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item h-100 overflow-hidden border-5 rounded-5 border border-primary-subtle">
                        <!-- Card 2: Samsung Galaxy S26 -->
                        <div class="card bg-primary border-0 h-100">
                            <div class="row g-0 h-100">
                                <div class="col-5 d-flex justify-content-center align-items-center position-relative">
                                    <img src="img/background/accordeon.jpeg" class="img-fluid bg-img">
                                    <img src="img/phones/s26.svg" class="img-fluid h-100" style="object-fit:contain; z-index: 10;" alt="Samsung Galaxy S26">
                                </div>
                                <div class="col-7 d-flex flex-column justify-content-center border-start border-5 border-primary-subtle">
                                    <div class="card-header">
                                        <p class="mb-1 text-white">Samsung</p>
                                        <h5 class="card-title text-white">Galaxy S26 <span class="badge bg-light text-primary">Populair</span></h5>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text text-white">Ervaar ongekende prestaties met de allernieuwste processor en een revolutionair camerasysteem boordevol AI-functies.</p>
                                        <div class="mt-3 p-2 rounded-3 bg-white bg-opacity-10 d-flex gap-2 align-items-stretch">
                                            <div class="d-flex align-items-center text-white fs-4 flex-shrink-0">
                                                <img src="img/ThomasAndroid.png" alt="user avatar" class="rounded-circle" width="48px" height="48px">
                                            </div>
                                            <div class="d-flex flex-column gap-1 flex-grow-1">
                                                <div class="d-flex align-items-center gap-2 text-white small flex-wrap">
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-half text-warning"></i>
                                                    <span>4,7/5 uit 1.206 reviews</span>
                                                </div>
                                                    <p class="mb-0 text-white small fst-italic">"De prestaties zijn supersoepel en de batterij houdt moeiteloos de hele dag vol."</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <a href="phone.php?id=1" class="btn btn-light btn-sm fw-semibold">Shop nu</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="carousel-item h-100 overflow-hidden border-5 rounded-5 border border-primary-subtle">
                        <!-- Card 3: Google Pixel 10 -->
                        <div class="card bg-primary border-0 h-100">
                            <div class="row g-0 h-100">
                                <div class="col-5 d-flex justify-content-center align-items-center position-relative">
                                    <img src="img/background/strato.jpeg" class="img-fluid bg-img">
                                    <img src="img/phones/pixel 10.png" class="img-fluid h-75" style="object-fit:contain; z-index: 10;" alt="Google Pixel 10">
                                </div>
                                <div class="col-7 d-flex flex-column justify-content-center border-start border-5 border-primary-subtle">
                                    <div class="card-header">
                                        <p class="mb-1 text-white">Google</p>
                                        <h5 class="card-title text-white">Pixel 10 <span class="badge bg-light text-primary">25% Korting</span></h5>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text text-white">De puurste Android-ervaring met de slimste assistent en ongeëvenaarde nachtfotografie van studiokwaliteit.</p>
                                        <div class="mt-3 p-2 rounded-3 bg-white bg-opacity-10 d-flex gap-2 align-items-stretch">
                                            <div class="d-flex align-items-center text-white fs-4 flex-shrink-0">
                                                <img src="img/ThomasAndroid.png" alt="user avatar" class="rounded-circle" width="48px" height="48px">
                                            </div>
                                            <div class="d-flex flex-column gap-1 flex-grow-1">
                                                <div class="d-flex align-items-center gap-2 text-white small flex-wrap">
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <span>4,9/5 uit 978 reviews</span>
                                                </div>
                                                <div class="d-flex h-25">
                                                    <p class="mb-0 text-white small fst-italic">"De foto's worden haarscherp en Android voelt eindelijk echt slim aan."</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <a href="phone.php?id=2" class="btn btn-light btn-sm fw-semibold">Shop nu</a>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="carousel-item h-100 overflow-hidden border-5 rounded-5 border border-primary-subtle">
                        <!-- Card 4: OnePlus 15 -->
                        <div class="card bg-primary border-0 h-100">
                            <div class="row g-0 h-100">
                                <div class="col-5 d-flex justify-content-center align-items-center position-relative">
                                    <img src="img/background/trumpet.webp" class="img-fluid bg-img">
                                    <img src="img/phones/oneplus 15.png" class="img-fluid h-75" style="object-fit:contain; z-index: 10;" alt="OnePlus 14">
                                </div>
                                <div class="col-7 d-flex flex-column justify-content-center border-start border-5 border-primary-subtle">
                                    <div class="card-header">
                                        <p class="mb-1 text-white">OnePlus</p>
                                        <h5 class="card-title text-white">OnePlus 15 <span class="badge bg-light text-primary">15% KORTING</span></h5>
                                    </div>
                                    <div class="card-body">
                                        <p class="card-text text-white">Verleg je grenzen met supersnel 150W laden en een vloeiend 120Hz display voor de ultieme gaming-ervaring.</p>
                                        <div class="mt-3 p-2 rounded-3 bg-white bg-opacity-10 d-flex gap-2 align-items-stretch">
                                            <div class="d-flex align-items-center text-white fs-4 flex-shrink-0">
                                                <img src="img/ThomasAndroid.png" alt="user avatar" class="rounded-circle" width="48px" height="48px">
                                            </div>
                                            <div class="d-flex flex-column gap-1 flex-grow-1">
                                                <div class="d-flex align-items-center gap-2 text-white small flex-wrap">
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <i class="bi bi-star-fill text-warning"></i>
                                                    <span>4,8/5 uit 1.054 reviews</span>
                                                </div>
                                                <div class="d-flex h-25">
                                                    <p class="mb-0 text-white small fst-italic">"Laadt ongelooflijk snel en voelt super premium in de hand."</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="card-footer">
                                        <a href="phone.php?id=3" class="btn btn-light btn-sm fw-semibold">Shop nu</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="carousel-indicators position-relative mt-2">
                    <button type="button" data-bs-target="#featured-phones" data-bs-slide-to="0" class="active"></button>
                    <button type="button" data-bs-target="#featured-phones" data-bs-slide-to="1"></button>
                    <button type="button" data-bs-target="#featured-phones" data-bs-slide-to="2"></button>
                    <button type="button" data-bs-target="#featured-phones" data-bs-slide-to="3"></button>
                </div>

                <button class="carousel-dark carousel-control-prev" type="button" data-bs-target="#featured-phones" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon"></span>
                </button>
                <button class="carousel-dark carousel-control-next" type="button" data-bs-target="#featured-phones" data-bs-slide="next">
                    <span class="carousel-control-next-icon"></span>
                </button>
            </div>
        </div>


        <!-- CATEGORIE-BUTTONS BAR -->
        <h2 class="text-primary pt-5">Ga direct naar</h2>
        <div class="p-3">
            <div class="container d-flex justify-content-center gap-3 flex-wrap">
                <a href="phones.php" class="btn btn-light btn-lg px-5 py-3 d-flex align-items-center gap-3 fs-5 text-decoration-none text-dark">
                    <i class="bi bi-phone"></i>
                    Telefoons
                </a>
                <a href="phonePlans.php" class="btn btn-light btn-lg px-5 py-3 d-flex align-items-center gap-3 fs-5 text-decoration-none text-dark">
                    <i class="bi bi-sim"></i>
                    Sim Only
                </a>
                <a href="customerService.php" class="btn btn-light btn-lg px-5 py-3 d-flex align-items-center gap-3 fs-5 text-decoration-none text-dark">
                    <i class="bi bi-headset"></i>
                    Klanten service
                </a>
            </div>
        </div>

        <!-- MERKEN -->
        <h2 class="text-primary pt-5">Onze Merken</h2>
        <div class="p-3">
            <div class="container d-flex justify-content-around gap-3 flex-wrap">
                <!-- CONVERTED TO LINKS TO EXECUTE SPECIFIC BRAND FILTER ROUTING -->
                <a href="phones.php?b=apple" class="btn btn-light btn-lg btn-brand px-5 py-3 text-dark">
                    <i class="bi bi-apple"></i>
                </a>
                <a href="phones.php?b=samsung" class="btn btn-light btn-lg btn-brand px-5 py-3 text-dark">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/b/b4/Samsung_wordmark.svg" alt="" width="64px">
                </a>
                <a href="phones.php?b=google" class="btn btn-light btn-lg btn-brand px-5 py-3 text-dark">
                    <i class="bi bi-google"></i>
                </a>
                <a href="phones.php?b=onePlus" class="btn btn-light btn-lg btn-brand px-5 py-2 text-dark">
                    <img src="https://miro.medium.com/1*nYbKJr9SdqE9AwmpwXYx5w.png" alt="" width="48px">
                </a>
            </div>
        </div>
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