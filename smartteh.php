<?php
require("admin/config.php");
include("libreria/libreria.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Smartteh | Sistemas automatizados de carga de contenedores y camiones</title>
    <meta name="description" content="Sistemas automatizados para cargar y descargar contenedores y camiones, diseñados en la Unión Europea por Smartteh. Carga un contenedor de 40 pies en 5 minutos. Cotiza con Logicbus.">
    <meta name="keywords" content="Smartteh, automatización de carga, descarga de contenedores, sistemas automatizados, carga de camiones, Logicbus">

    <!-- Hojas de Estilo Globales -->
    <?php echo isset($favicon) ? $favicon : ''; ?>
    <?php echo isset($boostrap_css) ? $boostrap_css : '<link href="libreria/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">'; ?>
    <?php echo isset($own_file_css) ? $own_file_css : '<link rel="stylesheet" type="text/css" href="libreria/estilos.css">'; ?>
    <?php echo isset($subcategorias) ? $subcategorias : ''; ?>
    <?php echo isset($menu) ? $menu : ''; ?>
    <?php echo isset($estilos) ? $estilos : '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">'; ?>
    <?php echo isset($footer_css) ? $footer_css : ''; ?>
    <?php echo isset($flickity_css) ? $flickity_css : ''; ?>

    <!-- Plantilla Global de Marcas y Soluciones -->
    <link rel="stylesheet" href="libreria/plantilla-marcas.css?v=<?php echo file_exists('libreria/plantilla-marcas.css') ? filemtime('libreria/plantilla-marcas.css') : '1'; ?>">

    <!-- Estilos Exclusivos de Smartteh (Diagrama CLS y Casos) -->
    <style>
        /* ==========================================
           1. DIAGRAMA CLS Y PASOS SINCRONIZADOS
           ========================================== */
        .st-diagram {
            max-width: 1000px;
            margin: 10px auto 30px;
            padding: 18px 18px 10px;
            background: #fff;
            border: 1px solid #e6ebf0;
            border-radius: 16px;
            box-shadow: 0 2px 12px rgba(20, 40, 60, .06);
        }

        .st-diagram svg {
            width: 100%;
            height: auto;
            display: block;
        }

        .st-diagram-note {
            text-align: center;
            font-size: .78rem;
            color: #8b98a5;
            padding: 6px 0 4px;
        }

        .st-steps {
            max-width: 1200px;
            margin: 30px auto 60px;
            padding: 0 20px;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            counter-reset: paso;
        }

        .st-step {
            position: relative;
            background: #fff;
            border: 1px solid #e6ebf0;
            border-radius: 14px;
            padding: 24px 20px 20px;
            box-shadow: 0 2px 10px rgba(20, 40, 60, .04);
        }

        .st-step::before {
            counter-increment: paso;
            content: counter(paso);
            position: absolute;
            top: -16px;
            left: 20px;
            width: 34px;
            height: 34px;
            border-radius: 50%;
            background: var(--lb-accent, #ff7e00);
            color: #fff;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .st-step h5 {
            margin: 6px 0 8px;
            color: var(--lb-primary, #22527A);
            font-size: 1rem;
            font-weight: 700;
        }

        .st-step p {
            margin: 0;
            font-size: .88rem;
            color: #667685;
            line-height: 1.5;
        }

        .st-plate { animation: stPlate 14s ease-in-out infinite; }
        .st-cargo { animation: stCargo 14s ease-in-out infinite; }
        .st-bar { animation: stBar 14s ease-in-out infinite; }
        .st-clamp { animation: stClamp 14s ease-in-out infinite; }

        .st-lbl {
            opacity: 0;
            animation-duration: 14s;
            animation-timing-function: linear;
            animation-iteration-count: infinite;
        }

        .st-l1 { animation-name: stL1; }
        .st-l2 { animation-name: stL2; }
        .st-l3 { animation-name: stL3; }
        .st-l4 { animation-name: stL4; }
        .st-l5 { animation-name: stL5; }

        .st-s1 { animation: stH1 14s linear infinite !important; }
        .st-s2 { animation: stH2 14s linear infinite !important; }
        .st-s3 { animation: stH3 14s linear infinite !important; }
        .st-s4 { animation: stH4 14s linear infinite !important; }
        .st-s5 { animation: stH5 14s linear infinite !important; }

        @keyframes stPlate {
            0%, 26% { transform: translateX(0); }
            50%, 56% { transform: translateX(320px); }
            78%, 100% { transform: translateX(0); }
        }

        @keyframes stCargo {
            0%, 26% { transform: translateX(0); opacity: 1; }
            50%, 94% { transform: translateX(320px); opacity: 1; }
            98% { transform: translateX(320px); opacity: 0; }
            99% { transform: translateX(0); opacity: 0; }
            100% { transform: translateX(0); opacity: 1; }
        }

        @keyframes stBar {
            0%, 54% { transform: translateY(-150px); }
            60%, 82% { transform: translateY(0); }
            88%, 100% { transform: translateY(-150px); }
        }

        @keyframes stClamp {
            0%, 14% { transform: translateX(-26px); opacity: .25; }
            20%, 80% { transform: translateX(0); opacity: 1; }
            88%, 100% { transform: translateX(-26px); opacity: .25; }
        }

        @keyframes stL1 {
            0%, 13% { opacity: 1; }
            15%, 100% { opacity: 0; }
        }

        @keyframes stL2 {
            0%, 13% { opacity: 0; }
            15%, 26% { opacity: 1; }
            28%, 100% { opacity: 0; }
        }

        @keyframes stL3 {
            0%, 27% { opacity: 0; }
            29%, 52% { opacity: 1; }
            54%, 100% { opacity: 0; }
        }

        @keyframes stL4 {
            0%, 53% { opacity: 0; }
            55%, 78% { opacity: 1; }
            80%, 100% { opacity: 0; }
        }

        @keyframes stL5 {
            0%, 79% { opacity: 0; }
            81%, 97% { opacity: 1; }
            99%, 100% { opacity: 0; }
        }

        @keyframes stH1 {
            0%, 13% { border-color: #ff7e00; box-shadow: 0 6px 18px rgba(255, 126, 0, .25); }
            15%, 100% { border-color: #e6ebf0; box-shadow: 0 2px 10px rgba(20, 40, 60, .04); }
        }

        @keyframes stH2 {
            0%, 13% { border-color: #e6ebf0; }
            15%, 26% { border-color: #ff7e00; box-shadow: 0 6px 18px rgba(255, 126, 0, .25); }
            28%, 100% { border-color: #e6ebf0; }
        }

        @keyframes stH3 {
            0%, 27% { border-color: #e6ebf0; }
            29%, 52% { border-color: #ff7e00; box-shadow: 0 6px 18px rgba(255, 126, 0, .25); }
            54%, 100% { border-color: #e6ebf0; }
        }

        @keyframes stH4 {
            0%, 53% { border-color: #e6ebf0; }
            55%, 78% { border-color: #ff7e00; box-shadow: 0 6px 18px rgba(255, 126, 0, .25); }
            80%, 100% { border-color: #e6ebf0; }
        }

        @keyframes stH5 {
            0%, 79% { border-color: #e6ebf0; }
            81%, 97% { border-color: #ff7e00; box-shadow: 0 6px 18px rgba(255, 126, 0, .25); }
            99%, 100% { border-color: #e6ebf0; }
        }

        /* ==========================================
           2. METADATOS DE CASOS Y RESPONSIVE LOCAL
           ========================================== */
        .st-case-year {
            font-size: 0.8rem;
        }

        .st-case-org {
            color: var(--lb-accent, #ff7e00);
            font-weight: 700;
            font-size: 0.85rem;
            margin-bottom: 15px;
        }

        @media (min-width: 992px) {
            .st-sync {
                grid-template-columns: repeat(5, 1fr);
            }
        }

        @media (max-width: 767px) {
            .st-steps {
                grid-template-columns: 1fr;
                justify-items: center;
                padding: 0 15px;
            }

            .st-step {
                width: 100%;
                max-width: 390px;
                margin: 0 auto;
                text-align: center;
            }

            .st-step::before {
                left: 50% !important;
                transform: translateX(-50%) !important;
            }

            .st-series-list {
                text-align: center;
            }

            .case-header-mobile {
                flex-direction: column !important;
                justify-content: center !important;
                align-items: center !important;
                gap: 8px;
                width: 100%;
            }
        }
    </style>
</head>
<body onload="if (typeof menu_actual === 'function') menu_actual();">
    <?php echo isset($var_body) ? $var_body : ''; ?>
    <?php if (file_exists("libreria/header.view.php")) require("libreria/header.view.php"); ?>

    <!-- Breadcrumb -->
    <nav class="container mt-4 mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-transparent">
            <li class="breadcrumb-item"><a href="productos" class="blue link-orange">Productos</a></li>
            <li class="breadcrumb-item"><a href="automatizacion-control-procesos" class="blue link-orange">Automatización y Control de Procesos</a></li>
            <li class="breadcrumb-item active" aria-current="page">Smartteh</li>
        </ol>
    </nav>

    <!-- Banner Principal con Video -->
    <section class="banner-container mb-5 st-banner">
        <video class="st-banner-video" autoplay muted loop playsinline poster="https://www.logicbus.com.mx/assets/videos/banner-smartteh.png">
            <source src="https://www.logicbus.com.mx/assets/videos/smartteh-banner.mp4" type="video/mp4">
        </video>
        <div class="st-banner-fade"></div>
        <div class="st-banner-inner">
            <span class="st-eyebrow">Diseñado en la Unión Europea</span>
            <div class="st-banner-title">
                Sistemas automatizados de carga y descarga para
                <span>CONTENEDORES Y CAMIONES</span>
            </div>
            <p class="st-banner-sub">Innovamos. Tú cargas. Llena un contenedor de 40 pies en 5 minutos con un solo operador y sin montacargas dentro de la caja.</p>
        </div>
    </section>

    <!-- Introducción -->
    <section class="container mb-5 mt-4 text-center">
        <h1 class="main-title">
            <span class="title-primary">Sistemas Automatizados de Carga para</span>
            <span class="title-accent">CONTENEDORES Y CAMIONES</span>
        </h1>
        <p class="intro-text text-justify mx-auto mt-4 text-max-1100">
            <strong>Smartteh</strong> es un fabricante con sede en Letonia, diseñado y construido en la Unión Europea, especializado en sistemas automatizados para cargar y descargar contenedores y camiones. Desde 2016 ayuda a empresas de madera, metalurgia, construcción, manufactura y logística a reemplazar métodos de carga lentos, costosos y riesgosos.
        </p>
        <p class="intro-text text-justify mx-auto text-max-1100">
            Su principio es la carga en una sola operación: una placa desliza toda la carga dentro del contenedor o la caja del camión y se retrae, sin que el producto pase una y otra vez por un montacargas. El resultado es menos tiempo de carga, menos daños a la mercancía, menos accidentes y mejor aprovechamiento del espacio del contenedor.
        </p>
        <p class="intro-text text-justify mx-auto text-max-1100">
            Cada equipo se adapta a la carga, al flujo de trabajo y a las instalaciones del cliente. Con Logicbus puedes iniciar tu proyecto en México: cuéntanos qué cargas, qué contenedores y qué volumen diario manejas, y te ayudamos a definir la configuración adecuada.
        </p>
    </section>

    <!-- Navegación Interna -->
    <nav class="container text-center my-5" aria-label="Secciones de Smartteh">
        <div class="btn-navigation d-flex flex-wrap justify-content-center gap-15">
            <a class="btn-circle" href="#contacto">Solicitar cotización</a>
            <a class="btn-circle" href="#productos">Equipos</a>
            <a class="btn-circle" href="#aplicaciones">Industrias</a>
            <a class="btn-circle" href="#casos">Casos de éxito</a>
            <a class="btn-circle" href="#faqs">FAQs</a>
        </div>
    </nav>

    <!-- Franja de Cifras -->
    <section class="st-stats-band mb-5" aria-label="Indicadores clave de Smartteh">
        <div class="st-stats-grid">
            <div class="st-stat">
                <strong>75<em>%</em></strong>
                <span>menos tiempo de carga</span>
            </div>
            <div class="st-stat">
                <strong>85<em>%</em></strong>
                <span>menos accidentes laborales</span>
            </div>
            <div class="st-stat">
                <strong>95<em>%</em></strong>
                <span>menos daños al producto</span>
            </div>
            <div class="st-stat">
                <strong>60<em>%</em></strong>
                <span>menos costos de mano de obra</span>
            </div>
        </div>
        <p class="st-stats-note">Cifras de referencia publicadas por Smartteh. Los resultados dependen de la operación de cada cliente.</p>
    </section>

    <!-- Sección de Equipos -->
    <section id="productos">
        <div class="container text-center mb-5">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">Nuestros equipos</h2>
            <p class="st-sub">Cinco familias de equipos para cargar, descargar y mover material en contenedores, camiones, vagones y barcos.</p>
        </div>

        <div class="products-grid">
            <article class="product-card">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartteh/Container-horizontal-loading-and-unloading-solutions.webp" alt="Carga y Descarga Horizontal de Contenedores" class="product-img">
                <span class="area-badge">Contenedores de 20, 40, 45 y 53 pies</span>
                <h4>Carga y Descarga Horizontal de Contenedores</h4>
                <div class="tags-container">
                    <span class="tag-badge">Carga en una operación</span>
                    <span class="tag-badge">1 operador</span>
                    <span class="tag-badge">Sin montacargas</span>
                </div>
                <p>Llena un contenedor de 40 pies en 5 minutos deslizando toda la carga de una sola vez. También descarga contenedores y camiones en menos de 10 minutos con la placa de acero.</p>
                <div class="st-series-list mt-auto"><b>Incluye:</b> Sistema de Carga de Contenedores (CLS) · Sistema de Descarga de Contenedores · Cargador de Troncos</div>
                <a class="btn-circle btn-full" href="#contacto">Solicitar cotización</a>
            </article>

            <article class="product-card">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartteh/Container-vertical-loading-and-unloading-solutions.webp" alt="Carga y Descarga Vertical de Contenedores" class="product-img">
                <span class="area-badge">Contenedores de 20 y 40 pies</span>
                <h4>Carga y Descarga Vertical de Contenedores</h4>
                <div class="tags-container">
                    <span class="tag-badge">Inclinación de -5° a 90°</span>
                    <span class="tag-badge">Sin derrames</span>
                    <span class="tag-badge">Carga por arriba</span>
                </div>
                <p>Inclina el contenedor para cargarlo o vaciarlo por la parte superior, sin desperdiciar espacio y sin derrames. Ideal para material a granel y productos químicos.</p>
                <div class="st-series-list mt-auto"><b>Incluye:</b> Volteador de Contenedores · Volteador Descargador de Contenedores</div>
                <a class="btn-circle btn-full" href="#contacto">Solicitar cotización</a>
            </article>

            <article class="product-card">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartteh/Automated-truck-loading-and-unloading-solutions.webp" alt="Carga y Descarga Automatizada de Camiones" class="product-img">
                <span class="area-badge">Remolques estándar</span>
                <h4>Carga y Descarga Automatizada de Camiones</h4>
                <div class="tags-container">
                    <span class="tag-badge">Sin montacargas</span>
                    <span class="tag-badge">Sin modificar el camión</span>
                    <span class="tag-badge">Sensores LiDAR</span>
                </div>
                <p>Carga un camión completo en minutos. RollerPlate prepara la carga antes de que llegue el camión; Telefork® carga o descarga tarimas con horquillas telescópicas en menos de 30 minutos.</p>
                <div class="st-series-list mt-auto"><b>Incluye:</b> RollerPlate · Telefork®</div>
                <a class="btn-circle btn-full" href="#contacto">Solicitar cotización</a>
            </article>

            <article class="product-card">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartteh/Mobile-conveyor-solutions-for-bulk-materials.webp" alt="Bandas Móviles para Material a Granel" class="product-img">
                <span class="area-badge">Puertos y ferrocarril</span>
                <h4>Bandas Móviles para Material a Granel</h4>
                <div class="tags-container">
                    <span class="tag-badge">Móviles</span>
                    <span class="tag-badge">A la medida</span>
                    <span class="tag-badge">Sin fosos</span>
                </div>
                <p>Manejan carga a granel directamente desde la parte inferior de vagones tolva, sin fosos ni infraestructura adicional, y llevan más material en menos tiempo.</p>
                <div class="st-series-list mt-auto"><b>Incluye:</b> Descargador de Vagones Tolva · Apilador Radial ST-20/750 · Banda móvil con ruedas · Bandas de carga para barcos · Banda alimentadora</div>
                <a class="btn-circle btn-full" href="#contacto">Solicitar cotización</a>
            </article>

            <article class="product-card">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartteh/Storage-bunkers.webp" alt="Silos y Contenedores de Almacenamiento" class="product-img">
                <span class="area-badge">Operación continua</span>
                <h4>Silos y Contenedores de Almacenamiento</h4>
                <div class="tags-container">
                    <span class="tag-badge">Automático</span>
                    <span class="tag-badge">Sin intervención manual</span>
                </div>
                <p>Recolecta, nivela y transporta residuos calientes de combustión sin intervención manual, para mantener el manejo de ceniza funcionando todo el día.</p>
                <div class="st-series-list mt-auto"><b>Incluye:</b> Contenedor de Ceniza / Tornillo</div>
                <a class="btn-circle btn-full" href="#contacto">Solicitar cotización</a>
            </article>
        </div>
    </section>

    <!-- Cómo Funciona (Diagrama CLS) -->
    <section class="container mt-5 text-center">
        <h2 class="section-title mx-auto section-title-spaced text-uppercase">Así carga un contenedor en 5 minutos</h2>
        <p class="st-sub">El Sistema de Carga de Contenedores (CLS) llena la caja completa con un solo botón y un solo operador.</p>

        <div class="st-diagram">
            <svg viewBox="0 0 900 300" role="img" aria-label="Diagrama animado de carga">
                <defs>
                    <linearGradient id="stPlate" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0" stop-color="#8aa0b3"/>
                        <stop offset="1" stop-color="#5d7488"/>
                    </linearGradient>
                    <pattern id="stCorr" width="14" height="10" patternUnits="userSpaceOnUse">
                        <rect width="7" height="10" fill="#e9eff5"/>
                        <rect x="7" width="7" height="10" fill="#dbe5ee"/>
                    </pattern>
                </defs>

                <!-- Piso -->
                <rect x="0" y="236" width="900" height="64" fill="#f1f5f9"/>
                <line x1="0" y1="236" x2="900" y2="236" stroke="#c9d5df" stroke-width="2"/>

                <!-- Chasis y ruedas -->
                <rect x="470" y="202" width="400" height="12" rx="3" fill="#3d4750"/>
                <circle cx="760" cy="224" r="16" fill="#2b333a"/><circle cx="760" cy="224" r="6" fill="#9fb0be"/>
                <circle cx="805" cy="224" r="16" fill="#2b333a"/><circle cx="805" cy="224" r="6" fill="#9fb0be"/>
                <circle cx="850" cy="224" r="16" fill="#2b333a"/><circle cx="850" cy="224" r="6" fill="#9fb0be"/>

                <!-- Contenedor -->
                <rect x="460" y="70" width="400" height="132" fill="url(#stCorr)" stroke="#22527A" stroke-width="3"/>
                <rect x="460" y="70" width="400" height="14" fill="#22527A"/>
                <text x="660" y="81" fill="#fff" font-size="10" font-weight="700" text-anchor="middle" letter-spacing="2">CONTENEDOR 40 PIES</text>
                <rect x="460" y="70" width="10" height="132" fill="#183c5c"/>

                <!-- Pinzas de sujeción -->
                <g class="st-clamp">
                    <rect x="446" y="86" width="22" height="9" rx="2" fill="#ff7e00"/>
                    <rect x="446" y="186" width="22" height="9" rx="2" fill="#ff7e00"/>
                </g>

                <!-- Carga -->
                <g class="st-cargo">
                    <rect x="150" y="146" width="62" height="52" rx="4" fill="#ff7e00"/>
                    <rect x="216" y="146" width="62" height="52" rx="4" fill="#ff9a3a"/>
                    <rect x="282" y="146" width="62" height="52" rx="4" fill="#ff7e00"/>
                    <rect x="348" y="146" width="62" height="52" rx="4" fill="#ff9a3a"/>
                    <rect x="183" y="96" width="62" height="46" rx="4" fill="#ff9a3a"/>
                    <rect x="249" y="96" width="62" height="46" rx="4" fill="#ff7e00"/>
                    <rect x="315" y="96" width="62" height="46" rx="4" fill="#ff9a3a"/>
                </g>

                <!-- Placa deslizante -->
                <g class="st-plate">
                    <rect x="140" y="198" width="280" height="10" rx="3" fill="url(#stPlate)"/>
                    <rect x="140" y="208" width="280" height="22" rx="3" fill="#3d4750"/>
                    <circle cx="170" cy="230" r="8" fill="#9fb0be"/>
                    <circle cx="260" cy="230" r="8" fill="#9fb0be"/>
                    <circle cx="350" cy="230" r="8" fill="#9fb0be"/>
                </g>

                <!-- Barra tope -->
                <g class="st-bar">
                    <rect x="474" y="30" width="8" height="168" rx="2" fill="#22527A"/>
                    <rect x="466" y="28" width="24" height="8" rx="2" fill="#183c5c"/>
                </g>

                <!-- Base del cargador -->
                <rect x="20" y="214" width="120" height="22" rx="3" fill="#183c5c"/>
                <text x="80" y="229" fill="#fff" font-size="10" font-weight="700" text-anchor="middle">CLS</text>

                <!-- Etiquetas de estado animadas -->
                <g font-size="13" font-weight="700" text-anchor="middle">
                    <text x="450" y="274" class="st-lbl st-l1" fill="#22527A">1 Prepara la carga</text>
                    <text x="450" y="274" class="st-lbl st-l2" fill="#22527A">2 Alinea y sujeta el contenedor</text>
                    <text x="450" y="274" class="st-lbl st-l3" fill="#ff7e00">3 La placa desliza toda la carga</text>
                    <text x="450" y="274" class="st-lbl st-l4" fill="#ff7e00">4 La barra tope sostiene la carga</text>
                    <text x="450" y="274" class="st-lbl st-l5" fill="#22527A">5 Carga completa, contenedor libre</text>
                </g>
            </svg>
            <div class="st-diagram-note">Animación ilustrativa del principio de carga en una sola operación.</div>
        </div>

        <div class="st-steps st-sync text-left">
            <div class="st-step st-s1">
                <h5>Prepara la carga</h5>
                <p>Acomoda la mercancía sobre la placa de carga.</p>
            </div>
            <div class="st-step st-s2">
                <h5>Alinea el contenedor</h5>
                <p>Posiciona el contenedor y fíjalo con las pinzas de sujeción.</p>
            </div>
            <div class="st-step st-s3">
                <h5>Inicia la carga</h5>
                <p>Con un botón, la placa desliza toda la carga dentro del contenedor.</p>
            </div>
            <div class="st-step st-s4">
                <h5>Carga asegurada</h5>
                <p>La barra tope baja para sostener la carga mientras la placa se retrae.</p>
            </div>
            <div class="st-step st-s5">
                <h5>Carga completa</h5>
                <p>Las pinzas liberan el contenedor y queda listo para salir.</p>
            </div>
        </div>
    </section>

    <!-- Comparativa -->
    <section class="container mt-5 mb-5">
        <h2 class="section-title text-center text-uppercase mx-auto section-title-spaced">Carga automatizada vs. carga manual</h2>

        <div class="st-compare-wrap mt-4">
            <table class="st-compare">
                <thead>
                    <tr>
                        <th>Criterio</th>
                        <th>Sistema Smartteh</th>
                        <th>Carga manual</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Tiempo de carga</td>
                        <td>5 minutos</td>
                        <td>Lenta e inconsistente, con retrasos</td>
                    </tr>
                    <tr>
                        <td>Mano de obra</td>
                        <td>Reducida, con mínimo esfuerzo manual</td>
                        <td>Alta por el manejo manual</td>
                    </tr>
                    <tr>
                        <td>Seguridad del personal</td>
                        <td>Menos riesgos por manejo manual</td>
                        <td>Mayor riesgo de accidentes</td>
                    </tr>
                    <tr>
                        <td>Seguridad del producto</td>
                        <td>Menos daños con manejo automatizado</td>
                        <td>Mayor riesgo de daños</td>
                    </tr>
                    <tr>
                        <td>Eficiencia</td>
                        <td>Operación constante y repetible</td>
                        <td>Propensa a errores</td>
                    </tr>
                    <tr>
                        <td>Retorno de inversión</td>
                        <td>Retorno rápido por el ahorro de costos</td>
                        <td>Costos recurrentes más altos</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Industrias -->
    <section class="container mt-5 mb-5" id="aplicaciones">
        <h2 class="section-title text-center text-uppercase mx-auto section-title-spaced">Industrias</h2>
        <p class="st-sub">Soluciones de carga automatizada adaptadas a diversos sectores productivos.</p>

        <div class="apps-grid mt-4">
            <article class="app-card app-bg-1">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartteh/Madera-y-Aserrio.webp" alt="Madera y Aserrío">
                <div class="app-text-overlay">
                    <h3>Madera y Aserrío</h3>
                    <p>Carga madera aserrada, troncos, triplay, madera laminada y más con sistemas de carga automatizados.</p>
                </div>
            </article>

            <article class="app-card app-bg-2">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartteh/Logistica-y-Almacenaje.webp" alt="Logística y Almacenaje">
                <div class="app-text-overlay">
                    <h3>Logística y Almacenaje</h3>
                    <p>Automatiza la carga de contenedores y camiones para ahorrar tiempo y dinero.</p>
                </div>
            </article>

            <article class="app-card app-bg-3">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartteh/Metalurgia.webp" alt="Metalurgia">
                <div class="app-text-overlay">
                    <h3>Metalurgia</h3>
                    <p>Carga chatarra y material reciclable, acero estructural, tubos, láminas metálicas y más.</p>
                </div>
            </article>

            <article class="app-card app-bg-4">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartteh/Construccion.webp" alt="Construcción">
                <div class="app-text-overlay">
                    <h3>Construcción</h3>
                    <p>Carga elementos de concreto, construcciones prefabricadas, paneles sándwich, muebles, vidrio y otros artículos frágiles.</p>
                </div>
            </article>

            <article class="app-card app-bg-5">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartteh/Manufactura.webp" alt="Manufactura">
                <div class="app-text-overlay">
                    <h3>Manufactura</h3>
                    <p>Maneja mercancía en tarimas, carga a granel y otros productos que se envían en contenedores y camiones.</p>
                </div>
            </article>
        </div>
    </section>

    <!-- Casos de Éxito -->
    <section class="container mt-5 mb-5" id="casos">
        <div class="text-center mb-5">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">Casos de Éxito</h2>
            <p class="st-sub">Proyectos reales de Smartteh en distintos países y sectores.</p>
        </div>

        <div class="products-grid">
            <article class="product-card">
                <div class="d-flex justify-content-between align-items-center mb-3 case-header-mobile">
                    <span class="area-badge mb-0">Metalurgia</span>
                    <span class="text-muted font-weight-bold st-case-year">2021</span>
                </div>
                <h4>Tata Steel aumenta la eficiencia de carga</h4>
                <div class="st-case-org">Tata Steel UK · Reino Unido</div>
                <p class="mb-0">Mejora la eficiencia de carga de contenedores y reduce costos de operación con el Sistema de Carga de Contenedores.</p>
            </article>

            <article class="product-card">
                <div class="d-flex justify-content-between align-items-center mb-3 case-header-mobile">
                    <span class="area-badge mb-0">Madera</span>
                    <span class="text-muted font-weight-bold st-case-year">2025</span>
                </div>
                <h4>Cargador automatizado para exportación de madera</h4>
                <div class="st-case-org">Skaraborgs Träförädling AB · Suecia</div>
                <p class="mb-0">Produce cerca de 100,000 m³ de madera cepillada al año y carga entre 50 y 70 contenedores al mes con un sistema pensado para exportar con eficiencia y confiabilidad.</p>
            </article>

            <article class="product-card">
                <div class="d-flex justify-content-between align-items-center mb-3 case-header-mobile">
                    <span class="area-badge mb-0">Manufactura</span>
                    <span class="text-muted font-weight-bold st-case-year">2022</span>
                </div>
                <h4>Volteador de contenedores para descarga química</h4>
                <div class="st-case-org">LOTTE Chemicals</div>
                <p class="mb-0">Redujo 25% sus costos logísticos al descargar con el volteador de contenedores, que aprovecha mucho mejor el espacio de cada contenedor.</p>
            </article>

            <article class="product-card">
                <div class="d-flex justify-content-between align-items-center mb-3 case-header-mobile">
                    <span class="area-badge mb-0">Logística</span>
                    <span class="text-muted font-weight-bold st-case-year">2021</span>
                </div>
                <h4>Banda de 112 metros para carga de barcos</h4>
                <div class="st-case-org">B Port</div>
                <p class="mb-0">Banda a la medida que permite cargar buques Panamax a calado completo, con mayor rendimiento y menor tiempo de rotación.</p>
            </article>

            <article class="product-card">
                <div class="d-flex justify-content-between align-items-center mb-3 case-header-mobile">
                    <span class="area-badge mb-0">Metalurgia</span>
                    <span class="text-muted font-weight-bold st-case-year">2025</span>
                </div>
                <h4>Carga automatizada de paneles sándwich</h4>
                <div class="st-case-org">SIDMA STEEL S.A.</div>
                <p class="mb-0">Automatiza la carga de paneles sándwich para ganar velocidad, seguridad y ahorro en sus operaciones con contenedores.</p>
            </article>

            <article class="product-card">
                <div class="d-flex justify-content-between align-items-center mb-3 case-header-mobile">
                    <span class="area-badge mb-0">Manufactura</span>
                    <span class="text-muted font-weight-bold st-case-year">2022</span>
                </div>
                <h4>Carga de big bags de minerales</h4>
                <div class="st-case-org">WA Kaolin Limited · Australia</div>
                <p class="mb-0">Carga big bags de minerales más rápido y de forma más segura en sus nuevas instalaciones.</p>
            </article>
        </div>
    </section>

    <!-- Proceso Paso a Paso -->
    <section class="container mt-5 mb-5" id="proceso">
        <div class="text-center mb-5">
            <h2 class="section-title mx-auto text-uppercase">Tu proyecto paso a paso</h2>
        </div>

        <div class="row mt-4">
            <div class="col-md-6 col-lg-3 mb-4">
                <article class="product-card h-100 position-relative mt-3">
                    <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">1</div>
                    <h5 class="mt-3 st-step-title">Solicita tu cotización</h5>
                    <p class="mb-0 text-muted st-step-text">Cuéntanos tus requerimientos y recibirás una propuesta a la medida.</p>
                </article>
            </div>

            <div class="col-md-6 col-lg-3 mb-4">
                <article class="product-card h-100 position-relative mt-3">
                    <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">2</div>
                    <h5 class="mt-3 st-step-title">Planeación del proyecto</h5>
                    <p class="mb-0 text-muted st-step-text">Definimos especificaciones del equipo, tiempos y presupuesto.</p>
                </article>
            </div>

            <div class="col-md-6 col-lg-3 mb-4">
                <article class="product-card h-100 position-relative mt-3">
                    <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">3</div>
                    <h5 class="mt-3 st-step-title">Fabricación</h5>
                    <p class="mb-0 text-muted st-step-text">Se fabrica tu equipo industrial a la medida, con cuidado en cada detalle.</p>
                </article>
            </div>

            <div class="col-md-6 col-lg-3 mb-4">
                <article class="product-card h-100 position-relative mt-3">
                    <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">4</div>
                    <h5 class="mt-3 st-step-title">Entrega y soporte</h5>
                    <p class="mb-0 text-muted st-step-text">Se entrega e instala el equipo, con capacitación y soporte continuo.</p>
                </article>
            </div>
        </div>
    </section>

    <!-- Preguntas Frecuentes -->
    <section class="container py-5" id="faqs">
        <h2 class="section-title text-center mx-auto st-faq-heading">PREGUNTAS FRECUENTES</h2>

        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="accordion" id="accordionFAQs">

                    <!-- FAQ 1 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq1">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse1" role="button" aria-expanded="true" aria-controls="collapse1">
                                <span>1. ¿Qué tipo de carga puede manejar el sistema?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse1" class="collapse show" aria-labelledby="faq1" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                Maneja casi cualquier carga larga o compleja que se pueda acomodar en tarimas, atados o cajas: madera aserrada y paneles, tubos, perfiles y láminas metálicas, piezas maquinadas, mercancía empacada, big bags y bultos. Si tu carga es distinta, el equipo de Smartteh evalúa la mejor configuración para ti.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq2">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none collapsed st-faq-btn" data-toggle="collapse" href="#collapse2" role="button" aria-expanded="false" aria-controls="collapse2">
                                <span>2. ¿Con qué contenedores y camiones funciona?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse2" class="collapse" aria-labelledby="faq2" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                El sistema está pensado principalmente para contenedores de 40 pies sobre chasis semirremolque, y puede ampliarse para 20, 45 y 53 pies y remolques estándar. La capacidad depende de la placa de carga: estándar (CLS) para 40 pies, sándwich (CLS-SW) para 20 pies y acero aleado (CLS-U) para cargar y también descargar.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq3">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none collapsed st-faq-btn" data-toggle="collapse" href="#collapse3" role="button" aria-expanded="false" aria-controls="collapse3">
                                <span>3. ¿Cuánto tarda en cargar un contenedor y cuántas personas se necesitan?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse3" class="collapse" aria-labelledby="faq3" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                Un contenedor se carga en unos 5 minutos y basta una sola persona para operar el sistema, sin montacargas ni cuadrillas adicionales.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq4">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none collapsed st-faq-btn" data-toggle="collapse" href="#collapse4" role="button" aria-expanded="false" aria-controls="collapse4">
                                <span>4. ¿También puede descargar?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse4" class="collapse" aria-labelledby="faq4" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                Sí. Con la placa de acero aleado (CLS-U), el mismo equipo descarga contenedores y camiones sin modificar en menos de 10 minutos, jalando toda la carga en una sola pasada.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq5">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none collapsed st-faq-btn" data-toggle="collapse" href="#collapse5" role="button" aria-expanded="false" aria-controls="collapse5">
                                <span>5. ¿Cuánto tarda la instalación?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse5" class="collapse" aria-labelledby="faq5" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                La instalación normalmente toma de dos a tres días hábiles. El equipo de Smartteh instala el sistema y capacita a tu personal.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 6 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq6">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none collapsed st-faq-btn" data-toggle="collapse" href="#collapse6" role="button" aria-expanded="false" aria-controls="collapse6">
                                <span>6. ¿Cuál es el precio del sistema?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse6" class="collapse" aria-labelledby="faq6" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                Depende de tus requerimientos, de la configuración del sistema y de las mejoras que elijas. Solicita una cotización y te preparamos una propuesta a la medida.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 7 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq7">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none collapsed st-faq-btn" data-toggle="collapse" href="#collapse7" role="button" aria-expanded="false" aria-controls="collapse7">
                                <span>7. ¿Qué mejoras opcionales existen?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse7" class="collapse" aria-labelledby="faq7" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                Sistema de pesaje integrado, control remoto, ruedas y cola de remolque para mover el equipo, plataforma de muelle para cargar sin camión, iluminación nocturna, bloqueo de ruedas, barra de alineación del camión y separadores para mantener la carga centrada. Las más solicitadas son el pesaje, el control remoto y la cola de remolque.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 8 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq8">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none collapsed st-faq-btn" data-toggle="collapse" href="#collapse8" role="button" aria-expanded="false" aria-controls="collapse8">
                                <span>8. ¿Entregan en México e incluyen refacciones?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse8" class="collapse" aria-labelledby="faq8" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                Smartteh entrega sus sistemas a nivel mundial y tiene clientes en más de 35 países. Cada equipo incluye lista completa de refacciones y manual de usuario. Con Logicbus puedes iniciar tu cotización en México.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Contacto (Odoo) -->
    <section class="section-blue text-center py-5 mt-5 st-contact-section" id="contacto">
        <div class="container mb-5">
            <h2 class="title text-white mb-3 text-uppercase">Conoce más sobre Smartteh</h2>
            <p class="paragraph text-white text-max-800 mx-auto st-contact-lead">
                Comunícate con nuestros ingenieros para encontrar la solución de carga automatizada ideal para tus contenedores y camiones.
            </p>
            <div class="d-flex justify-content-center flex-wrap mt-4 gap-15">
                <a href="#contacto" class="btn-pill-solid">Solicitar cotización</a>
                <a href="https://tienda.logicbus.com.mx" target="_blank" rel="noopener noreferrer" class="btn-pill-outline">Ver en tienda</a>
            </div>
        </div>

        <div class="container">
            <div class="card shadow-lg border-0 st-contact-card">
                <iframe loading="lazy" title="Atención a clientes Logicbus - Cotizar Smartteh" src="https://tienda.logicbus.mx/atencion-a-clientes" allowfullscreen class="st-contact-iframe"></iframe>
            </div>
        </div>
    </section>

    <!-- Footer y Scripts Globales -->
    <?php echo isset($google_analytics) ? $google_analytics : ''; ?>
    <?php echo isset($var_headers) ? $var_headers : ''; ?>
    <?php if (file_exists("libreria/footer.view.php")) require("libreria/footer.view.php"); ?>

    <?php echo isset($jquery_js) ? $jquery_js : '<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>'; ?>
    <?php echo isset($bootstrap_js) ? $bootstrap_js : '<script src="libreria/bootstrap/dist/js/bootstrap.bundle.min.js"></script>'; ?>
    <?php echo isset($own_file_js) ? $own_file_js : ''; ?>
    <?php echo isset($var_footer) ? $var_footer : ''; ?>
</body>
</html>