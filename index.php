<?php
$page = 'index';
include_once 'header.php';
?>
<style>
    @media (max-width: 986px) {
        .deuna {
            width: 100% !important;
            cursor: pointer !important;
            margin-left: -4vh !important;
            margin-top: 13vh !important;

        }
    }

    .custom-img-container.visible .custom-img {
        filter: grayscale(0%);
    }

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

    /* .nav-menu .get-started a:hover {
        color: #525651 !important;
    } */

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
        /*background: #262B26 !important;*/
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
        background-image: url("assets/img/barista2.png");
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

    @media (max-width: 1024px) {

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
            margin-top: 190px !important;
        }

        #banner {
            border: none !important;
            border-radius: 2.25rem !important;
            /*background-image: url("assets/img/cofeePortada.png") !important;*/
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            overflow: hidden;
            height: 65vh !important;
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
            top: 509px !important;
            bottom: unset !important;
            right: -130px !important;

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
            margin-top: 144px;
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

    .overlay-imageL {
        position: absolute;
        height: auto;
        left: -111px;
        transform: translateY(-50%);
        z-index: 996;
        pointer-events: none;
        width: 15em;
        top: 2939px;
    }

    .overlay-imageR {
        position: absolute;
        height: auto;
        right: -151px;
        transform: translateY(-50%) rotate(-50deg);
        z-index: 996;
        pointer-events: none;
        width: 15em;
        top: 3439px;
    }

    .overlay-image2 {
        position: absolute;
        height: auto;
        right: -151px;
        transform: translateY(-50%);
        z-index: 996;
        pointer-events: none;
        width: 20em;
        top: 839px;
    }

    .overlay-image3 {
        position: absolute;
        height: auto;
        left: -111px;
        transform: translateY(-50%);
        z-index: 996;
        pointer-events: none;
        width: 21em;
        top: 1680px;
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
        bottom: 274px;
    }

    p {
        font-family: "Onest", sans-serif !important;
        color: black !important;
        /*font-size: 1.1em !important;*/
        font-size: clamp(0.8125rem, 0.5781rem + 0.75vw, 1rem);
        font-weight: 600 !important;
        line-height: 1.2em;
    }

    h3 {
        font-family: "Onest", sans-serif !important;

        font-size: clamp(1.5625rem, 1.3281rem + 0.75vw, 1.75rem) !important;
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
        height: 85vh !important;
    }

    .col {
        padding-right: 0px !important;
        padding-left: 0px !important;
    }

    #main {
        position: relative !important;
        overflow-x: hidden !important;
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
        border-radius: 100% 100% 8% 8% !important;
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

    .custom-img-container {
        height: 400px;
        overflow: hidden;
        cursor: pointer;
    }

    .custom-img {
        height: 100%;
        width: 100%;
        object-fit: cover;
        filter: grayscale(100%);
        transition: filter 0.5s ease;
    }

    .custom-img-container:hover .custom-img {
        filter: grayscale(0%);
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

    .owl-carousel img {
        width: 75% !important;
        /* Configurar ancho en el 75% */
        display: block !important;
        /* Asegurar que se comporte como un bloque */
        margin: 1rem auto !important;
        /* Centrar horizontalmente por margen automático */
    }

    /* Opcional: Si es necesario centrar el contenido global del carrusel */
    .owl-carousel {
        text-align: center !important;
        /* Centrar contenido textualmente */
        justify-content: center !important;
        /* Centrar flexbox si aplica */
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

    #hero .ml-5 {
        margin-left: 5rem !important;
    }
</style>
<!-- ======= Hero Section ======= -->
<section id="hero" class="d-flex align-items-center">
    <div class="container">
        <div class="card card-container" id="banner">
            <div class="card-body">
                <div class="row">
                    <div class="col-lg-6 col-xl-6  col-sm-9 col-xxl-8 mb-5 ml-5  px-0">
                        <img src="assets/img/deuna.png" alt="logo" style="width: 72vh;cursor: pointer;margin-left: 2vh"
                             class="img- deuna">
                    </div>
                    <!-- <div id="good" class="col-lg-12 text-center d-lg-none">
                        <h2 class="mobil-text" data-aos="fade-up" data-aos-delay="400">Coffee, Music &
                            Good Vibes
                        </h2>
                    </div> -->
                </div>

            </div>
        </div>
        <img src="assets/img/coffee.png" alt="Overlay Image" class="overlay-image">
    </div>

</section><!-- End Hero -->

<main id="main">
    <section class="pt-0 pt-md-5 pb-3">
        <div class="container">
            <div class="row text-center " data-aos="fade-up">
                <div class="col-12">
                    <h2 class="mb-0" style="font-weight: 900 !important; color: #262B26">5 . 6 . 7 de Diciembre 2025
                    </h2>
                </div>
            </div>
            <div class="row text-center " data-aos="fade-up">
                <div class="col-12">
                    <h3 style="font-weight: 900 !important; color: #A28066">Quorum - Paseo San Francisco</h3>
                </div>
            </div>
            <div class="row content justify-content-center mt-4">
                <div class="col-12 col-md-8 text-center" data-aos="fade-up" data-aos-delay="150">
                    <img id="barista" src="assets/img/barista.jpg" alt="" class="img-fluid">
                </div>
            </div>
            <div class="row content justify-content-center text-center mt-4 mt-lg-5">
                <div class="col-9 col-lg-7" data-aos="fade-up" data-aos-delay="150">
                    <p class="text-center" style="font-weight: 300 !important;">
                        Es el primer gran "Coffee Party" con el propósito de
                        celebrar la cultura, la pasión y la energía alrededor de

                        esta bebida única.
                    </p>
                </div>

            </div>
        </div>
    </section><!-- End About Us Section -->

    <section class="pt-0 pb-2" style="background: #262B26;color: black ">
        <div class="container">
            <img src="assets/img/coffee2.png" alt="Overlay Image" class="overlay-image2">
            <div class="row justify-content-center pt-5 pb-3">
                <div class="col-lg-6 col-11 text-center">
                    <h3>
                        <b style="color: #A28066 !important;">¿Qué vas a encontrar?</b>
                    </h3>
                    <p style="color: white !important; font-weight: 500 !important;">
                        Disfrutar por 3 días de los mejores cafés de especialidad, explorar innovaciones,
                        saborear granos selectos, deleitarse con deliciosa panadería, pastelería, snacks, buena
                        música y entretenimiento.
                    </p>
                </div>
            </div>
            <div class="row mb-5 justify-content-center align-items-center">
                <div class="col-lg-4 col-12 content-card-1 mb-4 mb-lg-0" data-aos="fade-right" data-aos-delay="150">
                    <div class="card-1">
                        <div class="card-body p-4 p-lg-5">
                            <h3>
                                <b>El mejor Café </b>
                            </h3>
                            <p style="font-weight: 300 !important;">
                                Disfruta de la mayor variedad de cafés: filtrados, espresso,
                                cold brew, métodos alternativos y sorprendentes
                                creaciones de los mejores baristas.
                            </p>
                            <p style="font-weight: 300 !important;">
                                Descubre distintos perfiles de sabor, orígenes y
                                preparaciones únicas que nos harán vivir una experiencia
                                sensorial inolvidable.
                            </p>
                            <div class="row justify-content-center">
                                <img src="assets/img/coffeProduct.png" style="width:100%" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-1 text-center d-none d-lg-block">
                    <h2 style="color: white !important;">
                        <b>
                            &
                        </b>
                    </h2>
                </div>
                <div class="col-lg-4 col-12" data-aos="fade-left" data-aos-delay="150">
                    <div class="card-1">
                        <div class="card-body p-4 p-lg-5">
                            <h3>
                                <b>Entretenimiento</b>
                            </h3>
                            <p style="font-weight: 300 !important;">
                                DJ’s, bandas de covers y divertidos stand up comedies
                                llenarán el festival de energía, ritmo y buena vibra, creando
                                el ambiente perfecto para disfrutar cada momento del
                                Coffee Show.
                            </p>
                            <p style="font-weight: 300 !important;">
                                Estilos musicales variados: electrónica, jazz, pop, rock, etc.
                            </p>
                            <div class="row justify-content-center">
                                <img src="assets/img/entretaiment.png" style="width:100%" class="img-fluid" alt="">
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
    <!-- <section class="pt-3">
        <div class="container">
            <img src="assets/img/cofeeBlur.png" alt="Overlay Image" class="overlay-image3 d-none d-lg-block">
            <div class="row justify-content-center">
                <div class="col-12 col-lg-6 text-center mt-4 mb-4">
                    <h3 style="font-weight: 900 !important; color: #262B26">
                        Ayúdanos a elegir juntos
                    </h3>
                    <p>
                        Queremos reconocer a quienes hacen del café un arte. Participa, vota y sé parte de este
                        homenaje
                        hecho para todos los que elevan cada taza a un nuevo nivel.
                    </p>
                </div>
            </div>
            <div class="row justify-content-center d-none d-lg-flex mt-4">
                <div class="col-lg-3 text-center" style="color: black!important;letter-spacing: -1px;">
                    <img src="assets/img/cafeteria.svg" width="35%" alt="" class="img-fluid mb-4">
                    <h5 class="mb-0" style="font-weight: 800 !important;">
                        Mejor Cafetería
                    </h5>
                    <h5 class="mb-0" style="font-weight: 300 !important;">
                        de la Ciudad
                    </h5>
                    <h5 style="font-weight: 800 !important;">
                        Vota la gente
                    </h5>
                </div>
                <div class="col-lg-3 text-center" style="color: black!important;letter-spacing: -1px;">
                    <img src="assets/img/barista.svg" width="35%" alt="" class="img-fluid mb-4">
                    <h5 class="mb-0" style="font-weight: 800 !important;">
                        Mejor Barista
                    </h5>
                    <h5 class="mb-0" style="font-weight: 300 !important;">
                        de la Ciudad
                    </h5>
                    <h5 class="mb-0" style="font-weight: 800 !important;">
                        Jurado Internacional
                    </h5>
                </div>
                <div class="col-lg-3 text-center" style="color: black!important;letter-spacing: -1px;">
                    <img src="assets/img/coffe.svg" width="35%" alt="" class="img-fluid mb-4">
                    <h5 class="mb-0" style="font-weight: 800 !important;">
                        Mejor Latte Artist
                    </h5>
                    <h5 class="mb-0" style="font-weight: 300 !important;">
                        de la Ciudad
                    </h5>
                    <h5 style="font-weight: 800 !important;">
                        Jurado Internacional
                    </h5>
                </div>
            </div>
            <div class="owl-carousel justify-content-center owl-theme mt-2 d-lg-none px-5 text-center">
                <div class="card jurados">
                    <div class="card-body py-2 mt-3 mb-5 px-5">
                        <img src="assets/img/cafeteria.svg" alt="" class="img-fluid mt-5 mb-4">
                        <h5 class="mb-0" style="font-weight: 700 !important;">
                            Mejor Cafetería
                        </h5>
                        <h5 class="mb-0" style="font-weight: 300 !important;">
                            de la Ciudad
                        </h5>
                        <h5 style="font-weight: 700 !important;">
                            Vota la gente
                        </h5>
                    </div>
                </div>
                <div class="card jurados">
                    <div class="card-body py-2 mt-3 mb-5 px-5">
                        <img src="assets/img/barista.svg" alt="" class="img-fluid mt-5 mb-4">
                        <h5 class="mb-0" style="font-weight: 800 !important;">
                            Mejor Barista
                        </h5>
                        <h5 class="mb-0" style="font-weight: 300 !important;">
                            de la Ciudad
                        </h5>
                        <h5 class="mb-0" style="font-weight: 800 !important;">
                            Jurado Internacional
                        </h5>
                    </div>
                </div>
                <div class="card jurados">
                    <div class="card-body py-2 mt-3 mb-5 px-5">
                        <img src="assets/img/coffe.svg" alt="" class="img-fluid mt-5 mb-4">
                        <h5 class="mb-0" style="font-weight: 800 !important;">
                            Mejor Latte Artist
                        </h5>
                        <h5 class="mb-0" style="font-weight: 300 !important;">
                            de la Ciudad
                        </h5>
                        <h5 style="font-weight: 700 !important;">
                            Jurado Internacional
                        </h5>
                    </div>
                </div>
            </div>

        </div>
    </section> -->
    <section class="hero-coffee-section pt-0 pb-0" style="background:#A28066;">
        <div class="container">
            <div class="row align-items-center justify-content-between py-4" data-aos="fade-up"
                 data-aos-delay="100">

                <!-- Imagen: arriba en móvil, izquierda en desktop -->
                <div
                        class="col-10 col-sm-8 col-lg-4 order-0 order-lg-0 mb-3 mb-lg-0 d-flex justify-content-center justify-content-lg-end">
                    <img src="assets/img/mano.svg" alt="Mano sosteniendo café" class="img-fluid hero-side-image"
                         style="height: 250px;" loading="lazy"/>
                </div>

                <!-- Texto: abajo en móvil, derecha en desktop -->
                <div class="col-12 col-lg-8 order-1 order-lg-1 text-center text-lg-left">
                    <h2 class="text-white mb-2 hero-title" style="font-weight: 900 !important;">
                        El café no es solo café, son experiencias
                    </h2>
                    <p class="text-white mb-0 hero-paragraph" style="font-weight: 300 !important;">
                        Descubre stands con las mejores marcas, disfruta de pastelería y panadería única, vive shows
                        de
                        comedia, música en vivo, DJs y un ambiente lleno de entretenimiento para todos los gustos.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <section class="py-0 d-flex align-items-center">
        <img src="assets/img/coffee.png" alt="Overlay Image" class="overlay-imageL d-lg-none">
        <img src="assets/img/coffee.png" alt="Overlay Image" class="overlay-imageR d-lg-none">
        <div class="row g-0 w-100">
            <div class="col-12 col-md-6 col-lg-4 px-0">
                <div class="position-relative custom-img-container d-flex justify-content-end text-right">
                    <img src="assets/img/inicio/1.jpg" alt="Stands Café" class="custom-img">
                    <div data-aos="fade-up" data-aos-delay="150"
                         class="position-absolute text-end bottom-0 text-white p-3 w-100">
                        <h3 class="mb-1 font-700">Stands Café</h3>
                        <p class="mb-0 font-500 text-white">Variedad de cafés y preparaciones
                            únicas con baristas expertos,
                            sabores y orígenes.</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4 px-0">
                <div class="position-relative custom-img-container d-flex justify-content-end text-right">
                    <img src="assets/img/inicio/2.jpg" alt="Stands Foodies" class="custom-img">
                    <div data-aos="fade-up" data-aos-delay="150"
                         class="position-absolute text-end bottom-0 text-white p-3 w-100">
                        <h3 class="mb-1 font-700">Stands Foodies</h3>
                        <p class="mb-0 font-500 text-white">Marcas gastronómicas complementan
                            tu café con leches, toppings,
                            chocolates, panadería y más.</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4 px-0">
                <div class="position-relative custom-img-container d-flex justify-content-end text-right">
                    <img src="assets/img/inicio/3.jpg" alt="Stands Experience" class="custom-img">
                    <div data-aos="fade-up" data-aos-delay="150"
                         class="position-absolute text-end bottom-0 text-white p-3 w-100">
                        <h3 class="mb-1 font-700">Stands Experience</h3>
                        <p class="mb-0 font-500 text-white">Marcas crean experiencias únicas con
                            innovación, degustaciones, sorteos y
                            lanzamientos.</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4 px-0">
                <div class="position-relative custom-img-container d-flex justify-content-end text-right">
                    <img src="assets/img/inicio/4.jpg" alt="Música y entretenimiento" class="custom-img">
                    <div data-aos="fade-up" data-aos-delay="150"
                         class="position-absolute text-end bottom-0 text-white p-3 w-100">
                        <h3 class="mb-1 font-700">Música y entretenimiento</h3>
                        <p class="mb-0 font-500 text-white">DJ’s y bandas llenarán el
                            festival con música, ritmo,
                            energía y estilos variados.</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4 px-0">
                <div class="position-relative custom-img-container d-flex justify-content-end text-right">
                    <img src="assets/img/inicio/5.jpg" alt="Área Lounge" class="custom-img">
                    <div data-aos="fade-up" data-aos-delay="150"
                         class="position-absolute text-end bottom-0 text-white p-3 w-100">
                        <h3 class="mb-1 font-700">Área Lounge</h3>
                        <p class="mb-0 font-500 text-white">Zonas cómodas para relajarte,
                            disfrutar música, conversar y
                            saborear café favorito.</p>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-6 col-lg-4 px-0">
                <div class="position-relative custom-img-container d-flex justify-content-end text-right">
                    <img src="assets/img/inicio/6.jpg" alt="Merch Store" class="custom-img">
                    <div data-aos="fade-up" data-aos-delay="150"
                         class="position-absolute text-end bottom-0 text-white p-3 w-100">
                        <h3 class="mb-1 font-700">Merch Store</h3>
                        <p class="mb-0 font-500 text-white">Zona de merchandising con
                            productos exclusivos: tazas, termos,
                            camisetas, tote bags y más</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <?php
    include_once 'footer.php';
    ?>
    <script>
        $(document).on('click', '.deuna', function (e) {
            window.location = 'https://redtickets.ec/evento/COFFEE-SHOW-2025/1588/'
        })
        document.addEventListener("DOMContentLoaded", function () {
            // Solo en móviles (ancho máximo 768px)
            if (window.matchMedia("(max-width: 768px)").matches) {
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('visible');
                        } else {
                            entry.target.classList.remove('visible');
                        }
                    });
                }, {
                    threshold: 0.75 // Cuando el 75% del elemento es visible
                });

                document.querySelectorAll('.custom-img-container').forEach(container => {
                    observer.observe(container);
                });
            }
        });
        $(document).ready(function () {
            $(".owl-carousel").owlCarousel({
                loop: true, // Habilita el loop infinito
                margin: 10, // Espacio entre las tarjetas
                nav: true, // Habilita los botones de navegación (anterior/siguiente)
                dots: true, // Muestra los indicadores de navegación (puntos inferiores)
                autoplay: true, // Reproducción automática
                autoplayTimeout: 3000, // Tiempo entre cada transición (en milisegundos)
                autoplayHoverPause: true, // Detiene el autoplay cuando pasas el cursor por encima
                responsive: { // Configuraciones responsivas para distintos tamaños de pantalla
                    0: {
                        items: 1 // 1 tarjeta visible en pantallas pequeñas
                    },
                    600: {
                        items: 1 // 2 tarjetas visibles en pantallas medianas
                    },
                    1000: {
                        items: 1 // 3 tarjetas visibles en pantallas grandes
                    }
                }
            });
        });
    </script>