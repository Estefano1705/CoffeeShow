<?php
$page = 'serParte';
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
        /*background: #262B26 !important;*/
    }

    #footer {
        padding-top: 1px;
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
        box-shadow: unset !important;
        border: none !important;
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
        background-image: url("assets/img/banner.jpg");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        overflow: hidden;
        height: 35em !important;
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

        #main {
            margin-top: 250px !important;
        }

        #banner {
            border: none !important;
            border-radius: 2.25rem !important;
            background-image: url("assets/img/bannerMobile.jpg") !important;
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
            width: 18em !important;
            bottom: unset !important;
            right: -190px !important;

        }

        .overlay-image3 {
            transform: translateY(-50%) rotate(0deg) !important;
            width: 10em !important;
            bottom: unset !important;
            top: 780px !important;
            left: -50px !important;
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

        #main {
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

    .overlay-image2 {
        position: absolute;
        height: auto;
        right: -145px;
        transform: translateY(-50%) rotate(-20deg);;
        z-index: 996;
        pointer-events: none;
        width: 20em;
        top: 250px;
    }

    .overlay-image3 {
        position: absolute;
        height: auto;
        left: -181px;
        transform: translateY(-50%) rotate(-90deg);
        z-index: 996;
        pointer-events: none;
        width: 21em;
        top: 550px;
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

    .btn-pink {
        background: #262B26 !important;
        color: white !important;
        padding: 0.6rem 3rem;
        font-size: 1rem !important;
        font-weight: 600 !important;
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

    .form-control {
        height: calc(2.5em + .75rem + 2px);
        color: black;
        background-color: #eae8e7;
        border: none !important;
        border-radius: 10px;
        padding: 1.475rem 1.3rem !important;
    }

    label {
        color: black !important;
        font-weight: 600 !important;
    }

    .form-control::placeholder {
        color: black !important;
        font-weight: 600 !important;
    }

    .form-control:focus::placeholder {
        color: #ababab !important;
        font-weight: 600 !important;
    }

    /* Div que simula el círculo del checkbox */
    .custom-checkbox .circle {
        display: inline-block;
        width: 30px;
        /* Tamaño del círculo externo */
        height: 30px;
        /* Tamaño del círculo externo */
        border: 2px solid #a9a9a9;
        /* Borde gris */
        border-radius: 50%;
        /* Forma de círculo */
        background-color: white;
        /* Fondo inicial blanco */
        margin-right: 10px;
        /* Espacio entre el checkbox y el texto */
        cursor: pointer;
        /* Cambia a puntero de mano al pasar sobre el círculo */
        position: relative;
        /* Necesario para posicionar el checkmark */
        transition: all 0.3s ease-in-out;
        /* Animación suave */
    }

    /* Estado seleccionado — círculo rosado */
    .custom-checkbox .circle.checked {
        background-color: #262B26;
        /* Fondo rosado */
        border-color: #262B26;
        /* Borde rosado */
        width: 30px;
        /* Mantiene el tamaño del círculo */
        height: 30px;
        /* Mantiene el tamaño del círculo */
    }

    /* Checkmark (visto blanco) — Posicionado dentro del círculo */
    .custom-checkbox .circle.checked::after {
        content: '';
        display: block;
        width: 5px;
        /* Ancho del visto */
        height: 8px;
        /* Alto del visto */
        border: solid white;
        border-width: 0 3px 3px 0;
        /* Bordes para formar el visto */
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -60%) rotate(45deg);
        /* Centra y rota el visto */
        transition: all 0.3s ease;
        /* Animación suave del visto */
    }

    input[type="text"]:focus,
    input[type="email"]:focus,
    input[type="tel"]:focus,
    textarea:focus,
    select:focus {
        border-color: #262B26 !important;
        /* Color rosado */
    }

    .btn:hover {
        box-shadow: none;
    }

    .btn:focus {
        box-shadow: none;
    }

    .btn:active {
        box-shadow: none;
    }

    .cardAutorizo {
        color: black;
        background-color: #eae8e7;
        border: none !important;
        border-radius: 10px;
        padding: 1.475rem 1.3rem !important;
    }


    .custom-checkbox .circle {
        display: block;
        width: 30px;
        height: 30px;
        border: 2px solid #a9a9a9;
        border-radius: 50%;
        background-color: white;
        cursor: pointer;
        position: relative;
        flex-shrink: 0;
        /* Evita que el círculo se deforme en flexbox */
        transition: all 0.3s ease-in-out;
        /* Suaviza las transiciones */
    }

    /* Cuando el checkbox está seleccionado */
    input[type="checkbox"]:checked + .circle {
        background-color: #262B26;
        border-color: #262B26;
    }

    /* Checkmark dentro del círculo seleccionado */
    input[type="checkbox"]:checked + .circle::after {
        content: '';
        display: block;
        width: 6px;
        height: 12px;
        border: solid white;
        border-width: 0 3px 3px 0;
        /* Forma del checkmark */
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%) rotate(45deg);
        /* Centra y rota */
        transition: all 0.3s ease;
    }

    /* Asegura el tamaño fijo en pantallas pequeñas */
    @media (max-width: 991px) {
        .custom-checkbox .circle {
            width: 30px !important;
            height: 30px !important;
        }
    }

    .cardAutorizo input[type="checkbox"] {
        width: 7%;
        /* Ajusta el ancho */
    }

    .nav-menu a {
        font-size: 0.9rem !important;
    }

    p {
        font-size: 1rem !important;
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
<main id="main">
    <section class="pt-0 pt-md-5 pb-3 px-5">
        <img src="assets/img/coffee.png" alt="Overlay Image" class="overlay-image2 d-lg-block">
        <img src="assets/img/coffee2.png" alt="Overlay Image" class="overlay-image3 d-lg-block">

        <div class="row justify-content-center">
            <div class="col-lg-2 col-7">
                <img src="assets/img/coffee.svg" style="width: 550px;" data-aos="fade-up" class="img-fluid" alt="">
            </div>
        </div>
        <div class="row justify-content-center pt-2" data-aos="fade-up">
            <div class="col-lg-5 text-center col-10">
                <p class="mt-4">Si quieres formar parte de este evento con un stand o como auspiciante,
                    porfavor déjanos tus datos y nos comunicaremos contigo lo más pronto</p>
            </div>
        </div>
    </section><!-- End About Us Section -->
    <section class="pt-0 pb-3 px-5">
        <div class="row justify-content-center pt-2">
            <div class="col-lg-8 col-12">
                <form id="form">
                    <div class="row">
                        <div class="col-12 col-lg-6 mb-4">
                            <input type="text" name="Nombre" class="form-control" placeholder="Nombre y Apellido"
                                   autocomplete="off">
                        </div>
                        <div class="col-12 col-lg-6 mb-4">
                            <input type="text" name="Empresa" class="form-control" placeholder="Empresa"
                                   autocomplete="off">
                        </div>
                        <div class="col-12 col-lg-6 mb-4">
                            <input type="email" name="Email" class="form-control" placeholder="Email"
                                   autocomplete="off">
                        </div>
                        <div class="col-12 col-lg-6 mb-4">
                            <input type="tel" maxlength="10" max="10" name="Telefono" class="form-control"
                                   placeholder="Teléfono" autocomplete="off">
                        </div>
                        <div class="col-12 col-md-6 mb-4">
                            <div class="custom-checkbox row align-items-center">
                                <div class="col-1">
                                    <!-- Etiqueta COMPLETA con círculo y Checkbox dentro -->
                                    <label for="Stand" class="d-flex align-items-center">
                                        <input class="d-none" type="checkbox" name="Stand" id="Stand">
                                        <div class="circle"></div>
                                    </label>
                                </div>
                                <div class="col-10">
                                    <label for="Stand" class="pl-3">
                                        Estoy interesado en un stand
                                    </label>
                                </div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6 mb-4">
                            <div class="custom-checkbox row align-items-center">
                                <div class="col-1">
                                    <!-- Etiqueta COMPLETA con círculo y Checkbox dentro -->
                                    <label for="Auspiciante" class="d-flex align-items-center">
                                        <input class="d-none" type="checkbox" name="Auspiciante" id="Auspiciante">
                                        <div class="circle"></div>
                                    </label>
                                </div>
                                <div class="col-10">
                                    <label for="Auspiciante" class="pl-3">
                                        Estoy interesado en auspiciar este evento
                                    </label>
                                </div>
                            </div>
                        </div>


                        <div class="col-12 col-lg-12 mb-4">
                            <textarea rows="6" class="form-control" name="Mensaje" placeholder="Mensaje"></textarea>
                        </div>
                        <!-- <div class="col-12 col-lg-12 mb-4 d-flex">
                            <div class="card" style="border: none !important;">
                                <div class="card-body cardAutorizo d-flex">
                                    <input class="mb-0 mr-4 " type="checkbox" name="Autorizo" id="Autorizo">
                                    <p class="mb-0"> Autorizo el tratamiento de mis datos personales a CREATIVOS
                                        WORD OF
                                        MOUTH, conforme a lo
                                        establecido en su política de privacidad. Acepto y autorizo recibir
                                        información
                                        y
                                        ofertas a través de plataformas de mensajería instantánea, email y/o redes
                                        sociales, y
                                        que mis datos personales sean comunicados a terceros únicamente para hacer
                                        posible esta
                                        y futuras promociones. </p>
                                </div>
                            </div>
                        </div> -->
                        <div class="col-12 mb-4 d-flex justify-content-center">
                            <button style="box-shadow: none !important;" type="submit"
                                    class="btn btn-pink btn-rounded">Enviar
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </section>
    <?php include_once 'footer.php';?>
    <script>

        // Sincronizar los estados visuales al cargar la página
        $(document).ready(function () {
            // Recorre todos los checkboxes y actualiza sus círculos
            $('input[type="checkbox"]').each(function () {
                let checkbox = $(this); // Checkbox actual
                let circle = checkbox.next('label').find('.circle'); // Círculo dentro del label
                // Sincroniza el estado visual según el estado del checkbox
                circle.toggleClass('checked', checkbox.prop('checked'));
            });
        });

        // Evento para actualizar el estado al hacer clic
        $(document).on('change', 'input[type="checkbox"]', function () {
            let checkbox = $(this); // Checkbox actual
            let circle = checkbox.next('label').find('.circle'); // Círculo dentro del label
            // Cambia el estado visual según el estado del checkbox
            circle.toggleClass('checked', checkbox.prop('checked'));
        });


        $('#form').on('submit', function (event) {
            event.preventDefault(); // Prevenimos la recarga de la página.

            var isValid = true; // Bandera para verificar la validación.
            var formData = {}; // Aquí guardaremos los datos del formulario.

            // Iteramos sobre cada campo del formulario.
            $('#form').find('input, textarea, select').each(function () {
                var input = $(this);
                var name = input.attr('name'); // Obtenemos el nombre del campo.
                var value;

                if (input.attr('type') === 'checkbox') {
                    // Para checkboxes, enviamos 1 si está seleccionado, de lo contrario 0.
                    value = input.is(':checked') ? 1 : 0;
                } else {
                    // Para otros inputs, obtenemos su valor directo.
                    value = input.val().trim();
                }

                // Guardamos los datos en un objeto.
                formData[name] = value;

                // Validamos que otros campos no sean vacíos, excepto los checkboxes.
                if (input.attr('type') !== 'checkbox' && value === '') {
                    alert(`El campo "${name}" es obligatorio.`);
                    isValid = false;
                    return false; // Detenemos la validación si falla.
                }
            });

            // // Validamos el checkbox "Autorizo".
            // if (formData['Autorizo'] !== 1) {
            //     alert('Autoriza el tratamiento de tus datos personales.');
            //     isValid = false;
            // }

            // Validamos que al menos uno de los checkbox "Stand" o "Auspiciante" esté marcado.
            if (formData['Stand'] !== 1 && formData['Auspiciante'] !== 1) {
                alert('Selecciona al menos una opción: "Stand" o "Auspiciante".');
                isValid = false;
            }

            // Si no pasa alguna validación, detenemos el envío.
            if (!isValid) {
                return;
            }

            // Imprimimos en consola los valores del formulario.
            console.log('Datos del formulario:', formData);
            $.ajax({
                url: 'form.php', // Cambia por la URL donde procesarás los datos.
                type: 'POST',
                contentType: 'application/json; charset=utf-8', // Indicamos al servidor que es JSON
                data: JSON.stringify(formData),
                success: function (response) {
                    console.log('Formulario enviado con éxito:', response);
                    alert('Formulario enviado.');
                    $('#form')[0].reset();
                },
                error: function (xhr, status, error) {
                    console.error('Error al enviar el formulario:', error);
                    alert('Hubo un error al enviar el formulario.');
                }
            });
        });


    </script>