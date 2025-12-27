<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Olmo's Got Talent</title>
    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Alexandria:wght@100..900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="styles/style.css">
    <link rel="stylesheet" href="styles/home.css">
</head>
<body style="position: relative;">

    <div class="navbar">
        <img src="/assets/talent_logo.png" alt="Logo">
    </div>
    <div class="navbar-placeholder"></div>

    <div class="slideshow-wrapper">
        <?php
        $carouselImages = [
            'assets/image.png',
            'assets/talent_show_1.png',
            'assets/talent_show_2.png',
            'assets/talent_show_3.png',
        ];
        ?>
        <div id="talentCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel">
            <div class="carousel-indicators">
                <?php
                foreach ($carouselImages as $index => $src) {
                    $activeClass = $index === 0 ? 'active' : '';
                    echo "
                    <button type='button' data-bs-target='#talentCarousel' data-bs-slide-to='{$index}' class='{$activeClass}'></button>";
                }
                ?>
            </div>
            <div class="carousel-inner">
                <?php
                foreach ($carouselImages as $index => $src) {
                    $activeClass = $index === 0 ? 'active' : '';
                    echo "
                    <div class='carousel-item {$activeClass}'>
                        <div class='carousel-overlay-purple'></div>
                        <div class='carousel-overlay-white'></div>
                        <img src='{$src}' class='d-block w-100' alt='Talent Show'>
                    </div>";
                }
                ?>
            </div>
        </div>
        <div class="title-overlay">
            <h1>OLMO'S <br> GOT <br> TALENT</h1>
        </div>
    </div>

    <div class="bubbles-background-container">
        <div class="bubble-bg b1"></div>
        <div class="bubble-bg b2"></div>
        <div class="bubble-bg b3"></div>
        <div class="bubble-bg b4"></div>
    </div>

    <main class="content-container">

        <section class="info-section text-center">
            <h2>CHE COS' È L'OLMO'S GOT TALENT?</h2>
            <p>L'Olmo's got talent è un talent show aperto a tutti, un momento per condividere esperienze, esibirsi e mostrare a tutti il talento che ognuno possiede.</p>
            <p>Un'occasione per mettere da parte le paure e le insicurezze e mostrare a tutti di cosa si è capaci.</p>
            <p>È anche un'occasione per la comunità di vivere insieme una serata di talento e spettacolo.</p>
        </section>

        <section class="details-section row">
            <div class="col-md-5 text-center">
                <h2>DOVE?</h2>
                <p>TEATRO DELL'ORATORIO DI OLMO</p>
                <a target="_blank" class="btn btn-yellow" href="https://www.google.com/maps/place/Oratorio+di+Olmo/@45.514799,12.1842648,21z/data=!4m6!3m5!1s0x477eb58113c4e597:0x6d78250c282fe333!8m2!3d45.5148889!4d12.1843667!16s%2Fg%2F11j2yzm2cm?entry=ttu&g_ep=EgoyMDI1MTIwOS4wIKXMDSoASAFQAw%3D%3D">VEDI SU GOOGLE MAPS</a>
                <hr class="d-md-none horizontal-divider">

            </div>
            <div class="col-md-2 d-none d-md-flex justify-content-center">
                <div class="vertical-divider"></div>
            </div>
            <div class="col-md-5 text-center">
                <h2>QUANDO?</h2>
                <p>SABATO 7 FEBBRAIO<br>ALLE ORE 20:30</p>
                <hr class="d-md-none horizontal-divider">
            </div>
        </section>

        <section class="cta-section text-center">
            <h2>VUOI ISCRIVERTI COME ARTISTA?</h2>
            
            <!-- <a target="_blank" href="https://docs.google.com/forms/d/e/1FAIpQLSec5rFkvU-B9LsL1vq6D_6nuDZQh0rFcppcG-XovMrDLVL_yA/viewform?usp=dialog" class="btn btn-yellow">COMPILA QUESTO FORM</a> -->
            <a target="_blank" href="https://docs.google.com/forms/d/e/1FAIpQLSdIRYtrAfFGkYODKIhcjw8hmSbm7H2DozVye1leREf-0n2i6g/viewform?usp=dialog" class="btn btn-yellow">COMPILA QUESTO FORM</a>
            
            <hr class="d-md-none horizontal-divider">

        </section>

        <section class="cta-section text-center">
            <h2>HAI QUALCHE DOMANDA?</h2>
            <a target="_blank" href="https://docs.google.com/forms/d/e/1FAIpQLSeHH5RVytQO0IZ27MUTGzsS9jKmdhXbUQ9LrPShkQC1sNi2PA/viewform?usp=dialog" class="btn btn-yellow">FACCELA QUI</a>
            
            <hr class="d-md-none horizontal-divider">
        </section>

        <section class="useful-info text-center">
            <h2>ALTRE INFORMAZIONI UTILI</h2>
            <ul class="list-unstyled">
                <li>Per tutta la serata sarà disponibile un bar dove potrete acquistare bevande e sfiziosità per gustarvi al meglio lo spettacolo, il ricavato supporterà le nostre attività.</li>
                <li>Chiunque è il benvenuto sia come spettatore che come artista</li>
            </ul>
        </section>
    </main>

    <footer class="footer-credits">
        <div class="footer-bubble text-center">
            <p>Sviluppato da <strong>Brusegan Samuele</strong> &bull; Grafica di <strong>Davanzo Andrea</strong></p>
        </div>
    </footer>

</body>
</html>
