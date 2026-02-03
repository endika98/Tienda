<?php
$pagina_activa = 'inicio';
$show_hero = false; // We use a custom video hero below
$css_adicionales = ['mediateka.css'];
include 'includes/header_publico.php';
?>

<section class="hero-section">

    <video autoplay muted loop id="hero-video">
        <source src="mp4/fondo.mp4" type="video/mp4">
    </video>
    <div class="hero-content">
        <h1>Ongi Etorri Rider Shop-era!</h1>
        <p>Aurkitu hemen zure bizikletarako osagarri eta ekipamendu onenak. Kalitatea, diseinua eta prezio lehiakorrak.
        </p>
        <a href="produktuak_erakutsi.php" class="btn">Gure Produktuak Ezagutu <i class="fas fa-arrow-right"></i></a>
    </div>
</section>

<main class="main-grid-layout">

    <div class="grid-alboko-menua grid-kaxa">
        <h2><i class="fas fa-info-circle"></i> Nortzuk Garen</h2>
        <a href="unete.php" class="btn-sidebar"><i class="fas fa-user-plus"></i> Únete a nosotros</a>
        <a href="sobrenosotros.php" class="btn-sidebar"><i class="fas fa-users"></i> Sobre nosotros</a>
        <a href="comollegar.php" class="btn-sidebar"><i class="fas fa-map-marker-alt"></i> Cómo llegar</a>


        <div style="margin-top: 30px; border-top: 1px solid #eee; padding-top: 20px;"></div>
        <h2><i class="fas fa-bicycle"></i> Gure Produktuak</h2>

        <div class="sidebar-slider" id="productSlider">
            <?php

            for ($i = 1; $i <= 20; $i++):
                $activeClass = ($i === 1) ? 'active' : '';
                ?>
                <a href="produktua_erakutsi.php?id=<?= $i ?>">
                    <img src="img/<?= $i ?>.jpg" class="<?= $activeClass ?>" alt="Produktua <?= $i ?>"
                        onerror="this.src='img/placeholder.jpg'">
                </a>
            <?php endfor; ?>
        </div>
        <div class="slider-controls">
            <button class="slider-btn" onclick="prevSlide()"><i class="fas fa-chevron-left"></i></button>
            <button class="slider-btn" onclick="nextSlide()"><i class="fas fa-chevron-right"></i></button>
        </div>
    </div>

    <div class="grid-eduki-nagusia grid-kaxa">

        <p class="intro-text">Rider Shop-en zure abenturak hasi ditzazun behar duzun guztia eskaintzen dizugu. Murgildu
            gure eskaintza zabalean!</p>

        <h2><i class="fas fa-star"></i> Azken Incorporazioak</h2>

        <?php if (!empty($novedadeak)): ?>
            <div class="cards-container">
                <?php

                $novedade_erakutsi = array_slice($novedadeak, 0, 3);
                foreach ($novedade_erakutsi as $p):
                    ?>
                    <a href="produktua_erakutsi.php?id=<?= $p->getId() ?>" class="product-card">
                        <img src="img/<?= $p->getId() ?>.jpg" alt="<?= htmlspecialchars($p->getNombre()) ?>"
                            onerror="this.onerror=null; this.src='img/placeholder.jpg';">
                        <div class="product-card-body">
                            <h3><?= htmlspecialchars($p->getNombre()) ?></h3>
                            <p><?= htmlspecialchars(substr($p->getInformacion(), 0, 70)) ?>...</p>
                            <span class="price"><?= number_format($p->getPrecio(), 2) ?> €</span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <p style="text-align: right; margin-top: 25px;"><a href="produktuak_erakutsi.php"
                    class="view-all-categories">produktu guztiak ikusi <i class="fas fa-arrow-right"></i></a></p>
        <?php else: ?>
            <p>Momentuz ez dago berritasunik.</p>
        <?php endif; ?>

        <div class="section-divider"></div>

        <h2><i class="fas fa-folder-open"></i> Kategoria Garrantzitsuenak</h2>

        <?php if (!empty($kategoria_nabarmenduak)): ?>
            <div class="cards-container">
                <?php foreach ($kategoria_nabarmenduak as $k): ?>
                    <a href="kategoria_erakutsi.php?kat=<?= $k->getId() ?>" class="category-card">
                        <img src="img/kategoriak/<?= $k->getId() ?>.jpg" alt="<?= htmlspecialchars($k->getIzena()) ?>"
                            onerror="this.onerror=null; this.src='img/placeholder.jpg';">
                        <div class="category-card-body">
                            <h3><?= htmlspecialchars($k->getIzena()) ?></h3>
                            <span class="view-more">Ikusi produktuak <i class="fas fa-angle-right"></i></span>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <p style="text-align: right; margin-top: 25px;"><a href="kategoriak_erakutsi.php"
                    class="view-all-categories">Kategoria guztiak ikusi <i class="fas fa-arrow-right"></i></a></p>
        <?php else: ?>
            <p>Ez da kategoriarik aurkitu.</p>
        <?php endif; ?>

        <div class="section-divider"></div>

        <h2><i class="fas fa-film"></i> Aspertuta?</h2>
        <div
            style="text-align: center; background: #f9f9f9; padding: 20px; border-radius: 10px; border: 1px solid #eee;">

            <video id="bideoa" controls
                style="width: 100%; max-width: 100%; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.1);">
            </video>

            <div class="video-exercise-select" style="margin-bottom: 15px;">
                <select id="video-selector" onchange="loadSelectedVideo()"
                    style="padding: 8px; border-radius: 5px; border: 1px solid #ccc;">
                    <option value="mp4/fondo.mp4">Dennis enarson</option>
                    <option value="mp4/Falangista.mp4">el falangista</option>
                    <option value="mp4/Memes.mp4">Españita</option>
                    <option value="mp4/Jirafa.mp4">Jirafa vs jirafa</option>
                    <option value="mp4/Mujeres.mp4">Construcion</option>
                </select>
            </div>

            <div class="video-exercise-controls" style="margin-bottom: 15px;">
                <button class="v-btn pause-btn" onclick="videoControl('pause')">Pause</button>
                <button class="v-btn stop-btn" onclick="videoControl('stop')">Stop</button>
                <button class="v-btn play-btn" onclick="videoControl('play')">PLAY</button>
                <button class="v-btn mute-btn" onclick="videoControl('mute')">MUTE</button>
                <button class="v-btn vol-btn" onclick="videoControl('vol+')">VOL +</button>
                <button class="v-btn vol-btn" onclick="videoControl('vol-')">VOL -</button>
            </div>

        </div>

    </div>

    <div class="grid-publizitatea grid-kaxa">
        <h2><i class="fas fa-percent"></i> Eskaintza Bereziak</h2>
        <p>Ez galdu gure deskontu bereziak! Izena eman gure buletinean eta jaso eskaintza esklusiboak.</p>
        <a href="consigueTuDescuento.php" class="btn-offer"><i class="fas fa-gift"></i> Consigue tu descuento</a>

        <div class="section-divider" style="margin: 25px 0;"></div>

        <h2><i class="fas fa-headset"></i> Kontaktua</h2>
        <p>Zalantzarik baduzu, jarri gurekin harremanetan:</p>
        <p class="contact-info"><i class="fas fa-envelope"></i> info@ridershop.com</p>
        <p class="contact-info"><i class="fas fa-phone"></i> +34 946 000 000</p>
        <a href="contacto.php" class="btn-offer btn-contact"><i class="fas fa-paper-plane"></i> Ponte en contacto</a>
    </div>

</main>

<?php include 'includes/footer.php'; ?>

<script>
    // --- LOGICA DEL SLIDER (Gure Produktuak) ---
    let currentSlide = 1;
    const totalSlides = 20;

    function showSlide(n) {
        const slides = document.querySelectorAll('.sidebar-slider img');
        if (slides.length === 0) return;

        slides.forEach(img => img.classList.remove('active'));

        if (n > totalSlides) currentSlide = 1;
        if (n < 1) currentSlide = totalSlides;

        if (slides[currentSlide - 1]) {
            slides[currentSlide - 1].classList.add('active');
        }
    }

    function nextSlide() { showSlide(++currentSlide); }
    function prevSlide() { showSlide(--currentSlide); }

    // Auto play slider cada 3 segundos
    setInterval(nextSlide, 3000);

    // --- LOGICA DEL AUDIO (Irratia) ---
    var audioPlayer = document.getElementById("nireAudioa");
    var titleLabel = document.getElementById("radio-title");
    var playlist = ['mp3/Rizzla.mp3', 'mp3/Mavellous.mp3', 'mp3/Lumartes.mp3'];
    var currentSong = 0;

    if (audioPlayer && titleLabel) {
        function audioAction(ekintza) {
            if (ekintza == 'play') { audioPlayer.play(); }
            if (ekintza == 'pause') { audioPlayer.pause(); }
        }

        function lastSong() {
            currentSong--;
            if (currentSong < 0) currentSong = playlist.length - 1;

            audioPlayer.src = playlist[currentSong];
            titleLabel.innerHTML = playlist[currentSong].split('/').pop();
            audioPlayer.play();
        }

        function nextSong() {
            currentSong++;
            if (currentSong >= playlist.length) currentSong = 0;

            audioPlayer.src = playlist[currentSong];
            titleLabel.innerHTML = playlist[currentSong].split('/').pop();
            audioPlayer.play();
        }
    }

    // --- LOGICA DEL VIDEO (Aspertuta?) ---
    var bideoa = document.getElementById("bideoa");
    var selector = document.getElementById("video-selector");

    if (bideoa && selector) {
        function loadSelectedVideo() {
            var selectedSrc = selector.value;
            // Quitamos fuentes antiguas
            while (bideoa.firstChild) {
                bideoa.removeChild(bideoa.firstChild);
            }
            // Creamos y añadimos la nueva fuente
            var sourceElement = document.createElement('source');
            sourceElement.src = selectedSrc;
            sourceElement.type = "video/mp4";
            bideoa.appendChild(sourceElement);

            bideoa.load();
            // bideoa.play(); // Comentado para no reproducir automáticamente al cargar la página
        }

        function videoControl(action) {
            switch (action) {
                case 'play': bideoa.play(); break;
                case 'pause': bideoa.pause(); break;
                case 'stop': bideoa.pause(); bideoa.currentTime = 0; break;
                case 'mute': bideoa.muted = !bideoa.muted; break;
                case 'vol+': if (bideoa.volume < 1.0) bideoa.volume += 0.1; break;
                case 'vol-': if (bideoa.volume > 0.0) bideoa.volume -= 0.1; break;
            }
        }
        // Cargar video inicial
        loadSelectedVideo();
    }
</script>
</body>

</html>