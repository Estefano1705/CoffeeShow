<?php
$page = 'organizadores';
include_once 'header.php';
?>
<style>
    .whatsapp-button {
        position: fixed;
        bottom: 20px;
        /* Ajusta la distancia desde la parte inferior */
        right: 20px;
        /* Ajusta la distancia desde el lado derecho */
        background-color: #2ba51a;
        /* Color verde de WhatsApp */
        color: white;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        /* Asegúrate de que esté encima de otros elementos */
        text-decoration: none;
        transition: transform 0.3s ease;
    }

    .whatsapp-button:hover {
        transform: scale(1.1);
        /* Aumenta el tamaño al pasar el cursor */
        box-shadow: 0 6px 8px rgba(0, 0, 0, 0.2);
    }

    h3 {
        font-family: "Onest", sans-serif !important;
        font-size: clamp(1.5625rem, 1.3281rem + 0.75vw, 1.75rem) !important;
    }

    .whatsapp-button i {
        font-size: 26px;
        /* Tamaño del icono */
    }

    @font-face {
        font-family: 'Onest';
        src: url('assets/font/Onest-Regular.ttf') format('ttf');
        font-weight: 400;
        font-style: normal;
    }

    @font-face {
        font-family: 'Onest';
        src: url('assets/font/Onest-Bold.ttf') format('ttf');
        font-weight: 700;
        font-style: normal;
    }

    @font-face {
        font-family: 'Onest';
        src: url('assets/font/Onest-Black.ttf') format('ttf');
        font-weight: 900;
        font-style: normal;
    }

    @media (max-width: 991px) {
        #hero {
            height: 100%;
        }

    }

    * {
        font-family: 'Onest', sans-serif !important;
    }

    .btn-rounded {
        border-radius: 50px !important;
        background: white !important;
        color: #262B26 !important;
        border: none !important;
        font-family: 'Onest', sans-serif !important;
        font-weight: 900 !important;

    }

    .nav-menu .get-started a {
        background: white !important;
        border: 1px solid #525651 !important;
        color: #525651 !important;
    }

    .nav-menu,
    .nav-menu * {
        margin-top: 6px !important;
        margin-bottom: 6px !important;
    }

    .nav-menu .get-started li :first-child {
        background: #262B26 !important;
    }

    .nav-menu {
        font-family: 'Onest', sans-serif;
        font-weight: 700;
        display: grid !important;
        place-items: center !important;
        /* Centra tanto horizontal como verticalmente */
        height: 100%;
        /* Asegúrate de que el contenedor ocupe su altura completa */
    }

    .nav-menu ul li a.active {
        background-color: #262B26 !important;
        color: white !important;
        /* Cambia el color de fondo al estar activo */
    }

    .mobile-nav .get-started a {
        background: white;
        border: 1px solid #262B26;
        color: #262B26;
    }

    .mobile-nav .get-started .active {
        background: #262B26;
        color: white;
    }

    #buyTickets {
        /*background: #262B26!important;*/
    }

    body {
        background: #FCF9F7;
    }

    #footer {
        /*background: #FCF9F7 !important;*/
        background-image: url("assets/img/quito.png");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        overflow: hidden;
        /*height: 35em !important;*/
    }

    #header.header-scrolled {
        background: #FCF9F7 !important;
        box-shadow: unset !important;
    }

    @media (min-width: 1200px) {

        .container,
        .container-lg,
        .container-md,
        .container-sm,
        .container-xl {
            max-width: 98% !important;
        }
    }

    .mobile-nav-toggle {
        left: 30px !important;
        right: unset;
        top: 36px;
    }

    #banner {
        border: none !important;
        border-radius: 5.25rem !important;
        background-image: url("assets/img/barista3.png");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        overflow: hidden;
        height: 82vh !important;
    }

    #header {
        padding-top: 0px !important;
        padding-bottom: 0px !important;
    }

    #buyTickets {
        padding: 0px 10px !important;
    }

    #header {
        background: #FCF9F7 !important;
        padding: 0 !important;
    }

    .side-column {
        background-color: #262B26;
        height: 60px;
        position: relative;
        overflow: hidden;
        /* Recorta el pseudoelemento que se sale del contenedor */
    }

    .side-left {
        background-color: #262B26;
        height: 60px;
        position: relative;
        overflow: hidden;
        /* Recorta el pseudoelemento que se sale del contenedor */
    }

    .side-column::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 20px;
        border-radius: 0px 11px 0px 0px;
        background-color: #FCF9F7;
        bottom: 0;
        right: 0;
        /* transform: translate(50%, 50%); */
    }

    .side-left::after {
        content: '';
        position: absolute;
        width: 100%;
        height: 20px;
        border-radius: 11px 0px 0px 0px;
        background-color: #FCF9F7;
        bottom: 0;
        right: 0;
        /* transform: translate(50%, 50%); */
    }

    .middle-column {
        background-color: #262B26;
        height: 61px;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        border-radius: 0px 0px 14px 14px;
        flex-direction: column;
    }


    .btn-rounded {
        background-color: #fff;
        color: #262B26;
        border-radius: 999px;
        padding: 4px 16px;
        font-weight: bold;
        font-size: 1.1rem;
        border: none;
        display: flex;
        align-items: center;
        gap: 10px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
        z-index: 1;
    }

    .mobile-nav-toggle i {
        color: #ffffff;
    }

    .card-1 {
        border-radius: 3.5rem !important;
        /*border-bottom-left-radius: 1rem;*/
        /*border-bottom-right-radius: 1rem;*/
        border: none;
        /*border-top-left-radius: 3.5rem;*/
        /*border-top-right-radius: 3.5rem;*/
        background: white;
        position: relative;
    }

    #barista {
        border-radius: 3rem !important;
    }

    @media (max-width: 991px) {

        h3 {
            font-size: 1rem !important;
        }

        #footer {
            /*background: #FCF9F7 !important;*/
            background-image: url("assets/img/quitoP.png");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
            /*height: 35em !important;*/
        }

        .middle-column {
            height: 231px;
        }

        .side-column {
            height: 231px;
        }

        .nav-menu {
            display: none !important;
        }

        #hero {
            margin-top: 215px !important;
        }

        #banner {
            border: none !important;
            border-radius: 2.25rem !important;
            background-image: url("assets/img/barista2.png") !important;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
            height: 85vh !important;
        }

        .overlay-image {
            width: 13em !important;
            bottom: -9em !important;
            left: -9em !important;

        }

        #barista {
            border-radius: 1.5rem !important;
            height: 11rem !important;
        }

        .card-1 {
            border-radius: 2.5rem !important;
        }

        .card-2 {
            width: 19rem !important;
            /*border-radius: 1rem !important;*/
        }

        .overlay-image2 {
            width: 12em !important;
            top: 339px !important;
            bottom: unset !important;
            left: -120px !important;

        }

        .col2 {

            display: flex;
            flex-direction: column;
            align-items: end;
            padding-right: 15px !important;
            padding-left: 15px !important;
        }

        .card-1 b {
            font-weight: 800 !important;
            font-size: 0.8em !important;
        }
    }

    @media (min-width: 991px) {

        #hero {
            margin-top: 95px;
        }
    }

    .mobil-text {
        font-size: 2rem !important;
        font-weight: 900 !important;
        color: white !important;
        margin: 0.7rem !important;
        line-height: 39px !important;
    }

    .container,
    .container-md,
    .container-sm {
        max-width: 98% !important;
    }

    .mobile-nav {
        max-height: 254px !important;
    }

    .overlay-image {
        position: absolute;
        /* Cambiamos a fixed para que permanezca sobre todo el body */
        height: auto;
        left: -250px;
        /* Se posiciona en la esquina izquierda */
        transform: translateY(-50%);
        /* Ajusta la posición para estar desde la mitad de la pantalla */
        z-index: 996;
        /* Asegura que esté visible por encima de todo */
        pointer-events: none;
        /* Opcional: para que la imagen no bloquee interacciones del usuario */
        width: 28em;
        bottom: -829px;
    }

    .overlay-image2 {
        position: absolute;
        height: auto;
        right: -200px;
        transform: translateY(-50%) rotate(-200deg);
        z-index: 996;
        pointer-events: none;
        width: 20em;
        top: 239px;
    }

    .overlay-image3 {
        position: absolute;
        height: auto;
        right: -200px;
        transform: translateY(-50%) rotate(-200deg);
        z-index: 996;
        pointer-events: none;
        width: 20em;
        top: 29px;
    }


    .overlay-image4 {
        position: absolute;
        height: auto;
        right: -72px;
        transform: translateY(-50%);
        z-index: 996;
        pointer-events: none;
        width: 21em;
        bottom: 325px;
    }

    .overlay-image5 {
        position: absolute;
        height: auto;
        left: -104px;
        transform: translateY(-50%);
        z-index: 996;
        pointer-events: none;
        width: 13em;
        bottom: 150px;
    }

    p {
        font-family: "Onest", sans-serif !important;
        color: black !important;
        /*font-size: 1.1em !important;*/
        font-size: clamp(0.8125rem, 0.5781rem + 0.75vw, 1rem);
        font-weight: 600 !important;
        line-height: 1.2em;
    }

    .textCoffeeShow {
        font-size: clamp(0.8125rem, 0.5781rem + 0.75vw, 1.2rem);
        line-height: 1.1em;

    }

    b,
    strong {
        font-weight: 800 !important;
        font-size: 1.1em !important;
    }

    .font-800 {
        font-weight: 800 !important;
    }

    .font-600 {
        font-weight: 600 !important;
    }

    .font-700 {
        font-weight: 700 !important;
    }

    .font-500 {
        font-weight: 500 !important;
    }

    .font-400 {
        font-weight: 400 !important;
    }

    .icofont-simple-up {
        background-color: #262B26 !important;
    }

    .text-sm-center {
        text-align: center !important;
    }

    #hero {
        height: 95vh !important;
    }

    .col {
        padding-right: 0px !important;
        padding-left: 0px !important;
    }

    #main {
        position: relative !important;
        overflow-x: hidden !important;
    }

    @media (min-width: 991px) {

        #main {
            margin-top: 144px;
        }
    }

    #main {
        margin-top: 160px !important;
    }

    .card-2 {
        position: relative;
        border-bottom-left-radius: 3.5rem;
        bottom: 55px;
        border-bottom-right-radius: 3.5rem;
        border: none;
        width: 29rem;
        background: white;
    }

    .content-card-1 {
        display: flex;
        flex-direction: column;
        align-items: end;
    }

    .btn-round {
        border-radius: 50% !important;
        background: black !important;
    }

    .bottom-0 {
        bottom: 0px !important;
    }

    .owl-carousel .text-center {
        padding: 15px;
    }

    .owl-carousel .card {
        margin: 5px auto;
        border: none;
    }


    .g-0 {
        --bs-gutter-x: 0;
        /* Elimina el espacio horizontal entre columnas */
        --bs-gutter-y: 0;
        /* Elimina el espacio vertical entre filas */
    }

    .row.g-0 {
        margin-right: calc(-1 * var(--bs-gutter-x));
        /* Ajusta los márgenes negativos */
        margin-left: calc(-1 * var(--bs-gutter-x));
        /* Ajusta los márgenes negativos */
    }

    .jurados {
        border-radius: 50% 50% 8% 8% !important;
        border: none !important;
        letter-spacing: -1px !important;
        /*width: 75% !important;*/
    }

    /* Configuración de los botones de navegación (centrados verticalmente y en los extremos) */
    .owl-nav {
        position: absolute;
        top: 50%;
        /* Centra los botones verticalmente dentro del carrusel */
        width: 100%;
        /* Ocupa todo el ancho del carrusel */
        transform: translateY(-50%);
        /* Ajusta la posición vertical */
        display: flex;
        justify-content: space-between;
        /* Posiciona los botones en los extremos */
        pointer-events: none;
        /* Permite interacciones detrás de los botones */
        z-index: 2;
        /* Asegura que los botones estén visibles encima del contenido */
    }

    .owl-nav button {
        background-color: #262B26 !important;
        /* Fondo rosado para los botones */
        color: white !important;
        /* Color blanco para los íconos */
        border: none;
        /* Sin bordes */
        border-radius: 50%;
        /* Da forma de círculo */
        width: 30px;
        /* Ancho del botón */
        height: 30px;
        /* Alto del botón */
        display: flex;
        align-items: center;
        /* Centrar el contenido verticalmente */
        justify-content: center;
        /* Centrar el contenido horizontalmente */
        pointer-events: all;
        /* Habilita clics sobre los botones */
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        /* Sombra alrededor del botón */
        transition: transform 0.3s ease, background-color 0.3s ease;
        /* Animación suave */
    }

    .owl-nav button:hover {
        transform: scale(1.1);
        /* Aumenta el tamaño al pasar el mouse */
        /* background-color: #d9363d; */
        /* Oscurece el color al pasar el mouse */
        border: #FFFFFF !important;

    }

    .owl-nav button:focus {
        border: #FFFFFF !important;
    }

    .owl-nav button:active {
        border: #FFFFFF !important;
    }

    .mobile-nav .get-started a:hover {
        background: white !important;
        color: #262B26 !important;
    }

    a:active {
        color: #FFFFFF !important;
    }

    a:focus {
        color: #FFFFFF !important;
    }

    /* a:hover {
        color: #FFFFFF !important;
    } */

    /* Ajustes específicos para cada botón */
    .owl-nav .owl-prev {
        position: absolute;
        left: -58px;
        /* Desplaza el botón izquierdo hacia afuera ligeramente */
    }

    .owl-nav .owl-next {
        position: absolute;
        right: 35px;
        /* Desplaza el botón derecho hacia afuera ligeramente */
    }

    .mobile-nav-active .mobile-nav-toggle i {
        color: #000000;
    }

    .mobile-nav-toggle {
        top: 68px;
        z-index: 999999 !important;
    }

    .mobile-nav a:hover,
    .mobile-nav .active > a,
    .mobile-nav li:hover > a {
        /* color: #FFFFFF !important; */
        text-decoration: none;
    }

    .nav-menu a:hover,
    .nav-menu .active > a,
    .nav-menu li:hover > a {
        /* color: #FFFFFF !important; */
        text-decoration: none;
    }

    .align-items-start {
        align-items: flex-start !important;
    }

    p {
        font-size: 1rem !important;
    }

    @media (min-width: 992px) {
        #hero .card-container {
            display: flex;
            align-items: center;
            min-height: 50vh;

        }


        #hero .card-body {
            display: flex;
            align-items: center;
            /* Centrar contenido verticalmente */
            text-align: center;
            /* Opcional para centrar texto */
            width: 100%;

        }
    }


    @media (min-width: 1900px) and (max-width: 6000px) {
        .col-xxl-8 {
            -ms-flex: 0 0 83.333333%;
            flex: 0 0 83.333333%;
            max-width: 83.333333%;
        }
    }

    .nav-menu a {
        font-size: 0.9rem !important;
    }

    p {
        font-size: 1.1rem !important;
    }

    .nav-menu,
    .nav-menu * {
        margin-top: 6px !important;
        margin-bottom: 6px !important;
    }

    .btn-coffe {
        background-color: #A28066 !important;
    }


    /* ----------------------------------------------------- */
    /* Línea divisoria arriba de logos */
    .sponsors-divider {
        border: 0;
        border-top: 2px solid #ccc;
        /* ajusta color y grosor */
        margin: 2rem auto 3rem;
        width: 80%;
        /* ancho más corto que el contenedor */
    }

    .logo-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 20px; /* Espaciado entre elementos */
        padding: 20px;
    }

    .logo-item img {
        width: 100%;
        height: auto; /* Mantén la proporción de las imágenes */
        max-height: 100px; /* Opcional: ajusta el tamaño máximo para una mejor presentación */
        object-fit: contain; /* Asegura que las imágenes no se deformen */
    }

    @media (max-width: 1200px) {
        .logo-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }


    @media (max-width: 768px) {
        .logo-grid {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 576px) {
        .logo-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>
<style>
    .owl-carousel .item {
        display: flex;
        justify-content: center; /* Centrar el contenido horizontalmente */
        align-items: center; /* Centrar el contenido verticalmente */
        padding: 10px;
        height: 150px; /* Altura uniforme para los items */
    }

    .owl-carousel .item img {
        width: 100%; /* Ancho del 100% del contenedor */
        height: 100%; /* Altura fija ocupando el elemento padre */
        object-fit: contain; /* Mantener proporción sin recortar */
        max-width: 150px; /* Tamaño máximo de ancho */
        max-height: 150px; /* Tamaño máximo de altura */
    }

    .owl-carousel {
        margin: 0 auto;
    }

    .OLE {
        width: 50% !important;
    }

    .SELVAALEGRE {
        width: 50% !important;
    }

    .ANTURIOS {
        width: 50% !important;
    }

</style>
<main id="main">
    <section>
        <div class="container">
            <img src="assets/img/coffee.png" alt="Overlay Image" class="overlay-image2 d-none d-lg-block">
            <img src="assets/img/coffee.png" alt="Overlay Image" class="overlay-image2 d-lg-none">
            <div class="row justify-content-center align-items-start text-center">
                <div class="col-12 col-lg-4 mb-4 mb-lg-0" data-aos="fade-up" data-aos-delay="150">
                    <img src="assets/img/quienEsWom.svg" class="mb-4" style="max-width: 100%;"
                         alt="quien es CoffeeShow">
                    <p class="text-justify" style="font-weight: 300 !important;">
                        Somos una agencia de publicidad full service
                        con 14 años de experiencia.
                    </p>
                    <p class="text-justify" style="font-weight: 300 !important;">Apasionados por crear, ideas,
                        campañas y
                        eventos que den de qué hablar.</p>
                </div>
                <div class="col-12 col-lg-4" data-aos="fade-up" data-aos-delay="150">
                    <img src="assets/img/manoCafe.svg" class="img-fluid" style="max-width: 60vw; max-height: 40vh;"
                         alt="cupCoffee">
                </div>

            </div>
            <div class="row justify-content-center align-items-start text-center mt-4">
                <div class="col-12" data-aos="fade-up" data-aos-delay="150">
                    <iframe src="https://www.youtube.com/embed/GKDX2C-vrBo" title="CoffeeShow - Reel Event"
                            allowfullscreen class="w-75"
                            style="height: 500px;border-radius: 1.5rem;box-shadow: -9px 9px 30px rgb(0 0 0 / 72%);"></iframe>
                </div>
            </div>
    </section>
    <!-- End About Us Section -->

    <section class="pt-0 mt-4 pb-2" style="background: #aeaeae;color: black ">
        <div class="container">
            <div class="row justify-content-center align-items-center py-4">
                <div class="col-11 col-lg-12 text-center my-4">
                    <h3 class="font-700 text-white">Grandes Marcas han confiado en nosotros durante estos 14 años.
                    </h3>
                </div>
                <!--                <div class="col-6 col-sm-4 text-center px-2 col-lg-2">-->
                <!--                    <img class="w-75" src="assets/img/chevrolet.png" alt="">-->
                <!--                </div>-->
                <div class="px-5 owl-carousel owl-theme">
                    <?php
                    // Carpeta que contiene las imágenes
                    $carpeta = "assets/img/clientes";

                    // Recorrer la carpeta y generar dinámicamente las imágenes
                    if (is_dir($carpeta)) {
                        if ($gestor = opendir($carpeta)) {
                            while (($archivo = readdir($gestor)) !== false) {
                                // Verificar si es una imagen válida
                                if (in_array(pathinfo($archivo, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png', 'gif', 'svg'])) {
                                    echo '<div class="item">';
                                    echo '<img src="' . $carpeta . '/' . $archivo . '" alt="' . pathinfo($archivo, PATHINFO_FILENAME) . '" class="' . pathinfo($archivo, PATHINFO_FILENAME) . '">';
                                    echo '</div>';
                                }
                            }
                            closedir($gestor);
                        }
                    } else {
                        echo "<p>No se encontraron imágenes en la carpeta especificada.</p>";
                    }
                    ?>
                </div>

            </div>
        </div>
    </section>
    <?php include 'footer.php'; ?>
    <script>
        $(document).ready(function () {
            $(".owl-carousel").owlCarousel({
                loop: true,              // Permitir desplazamiento infinito
                margin: 35,             // Espacio entre los elementos
                nav: false,              // Mostrar flechas de navegación
                autoplay: true,         // Activar desplazamiento automático
                autoplayTimeout: 3000,  // Tiempo entre cada cambio (ms)
                responsive: {
                    0: {
                        items: 1          // Mostrar 1 elemento en pantallas pequeñas
                    },
                    600: {
                        items: 3          // Mostrar 3 elementos en pantallas medianas
                    },
                    1000: {
                        items: 5          // Mostrar 5 elementos en pantallas grandes
                    }
                }
            });

        });

    </script>
