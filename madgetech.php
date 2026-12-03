<?php
require("admin/config.php");
include("libreria/libreria.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>MadgeTech México: Data Loggers de Temperatura, Humedad, Presión y Choque | Logicbus</title>
    <meta name="description" content="Registradores de datos MadgeTech en México: temperatura, humedad, presión, choque, corriente y pH con Bluetooth, RF y USB. Calibración trazable NIST y software 21 CFR Part 11.">
    <meta name="keywords" content="MadgeTech México, data logger, registradores de datos, registrador de temperatura, registrador de humedad, registrador de presión, registrador de choque, mapeo térmico, validación de autoclaves, 21 CFR Part 11, calibración NIST, Logicbus">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.logicbus.com.mx/madgetech">

    <!-- Open Graph / Social -->
    <meta property="og:type" content="website">
    <meta property="og:locale" content="es_MX">
    <meta property="og:site_name" content="Logicbus">
    <meta property="og:title" content="MadgeTech México | Soluciones de Data Logger de Temperatura, Humedad y Presión">
    <meta property="og:description" content="Equipos de monitoreo y registro continuo con conexión USB, Bluetooth y Radiofrecuencia para industrias reguladas. Asesoría técnica en México con Logicbus.">
    <meta property="og:url" content="https://www.logicbus.com.mx/madgetech">
    <meta property="og:image" content="https://www.logicbus.com.mx/images/banner/www/PorMarca/BANNER-MADGETECH-MZ23.webp">
    <meta name="twitter:card" content="summary_large_image">

    <!-- Datos Estructurados Schema.org -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@graph": [
            {
                "@type": "BreadcrumbList",
                "itemListElement": [
                    {
                        "@type": "ListItem",
                        "position": 1,
                        "name": "Marcas",
                        "item": "https://www.logicbus.com.mx/marcas-logicbus"
                    },
                    {
                        "@type": "ListItem",
                        "position": 2,
                        "name": "MadgeTech",
                        "item": "https://www.logicbus.com.mx/madgetech"
                    }
                ]
            },
            {
                "@type": "CollectionPage",
                "name": "Soluciones de Data Logger MadgeTech en México | Logicbus",
                "url": "https://www.logicbus.com.mx/madgetech",
                "inLanguage": "es-MX",
                "description": "Catálogo de registradores de datos (data loggers) MadgeTech para temperatura, humedad, presión, choque, corriente, voltaje y pH distribuidos en México por Logicbus.",
                "about": {
                    "@type": "Brand",
                    "name": "MadgeTech"
                },
                "provider": {
                    "@type": "Organization",
                    "name": "Logicbus S.A. de C.V.",
                    "url": "https://www.logicbus.com.mx"
                }
            }
        ]
    }
    </script>

    <!-- Hojas de Estilo Globales -->
    <?php echo isset($favicon) ? $favicon : ''; ?>
    <?php echo isset($boostrap_css) ? $boostrap_css : '<link href="libreria/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">'; ?>
    <?php echo isset($own_file_css) ? $own_file_css : '<link rel="stylesheet" type="text/css" href="libreria/estilos.css">'; ?>
    <?php echo isset($subcategorias) ? $subcategorias : ''; ?>
    <?php echo isset($menu) ? $menu : ''; ?>
    <?php echo isset($estilos) ? $estilos : '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">'; ?>
    <?php echo isset($footer_css) ? $footer_css : ''; ?>

    <!-- Plantilla Global de Marcas y Soluciones -->
    <link rel="stylesheet" href="libreria/plantilla-marcas.css?v=<?php echo file_exists('libreria/plantilla-marcas.css') ? filemtime('libreria/plantilla-marcas.css') : '1'; ?>">
</head>

</head>
<body onload="if (typeof menu_actual === 'function') menu_actual();">
    <?php echo isset($var_body) ? $var_body : ''; ?>
    <?php if (file_exists("libreria/header.view.php")) require("libreria/header.view.php"); ?>

    <!-- Breadcrumb -->
    <nav class="container mt-4 mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-transparent">
            <li class="breadcrumb-item"><a href="https://www.logicbus.com.mx/marcas-logicbus" class="blue link-orange">Marcas</a></li>
            <li class="breadcrumb-item active" aria-current="page">MadgeTech</li>
        </ol>
    </nav>

    <!-- Banner Hero con Video -->
    <section class="banner-container mb-5 st-banner">
        <video class="st-banner-video" autoplay muted loop playsinline>
            <source src="https://www.logicbus.com.mx/assets/videos/Madgetech-banner.mp4" type="video/mp4">
        </video>
        <div class="st-banner-fade"></div>
        <div class="st-banner-inner">
            <span class="st-eyebrow">Monitoreo y validación industrial</span>
            <div class="st-banner-title">
                Data loggers para proteger tu producto y comprobarlo
                <span>ANTE AUDITORÍA</span>
            </div>
            <p class="st-banner-sub">Registradores de temperatura, humedad, presión, choque y más, con conexión Bluetooth, radiofrecuencia y USB, respaldados por software de validación y monitoreo continuo.</p>
            <div class="d-flex flex-wrap gap-15">
                <a class="btn-pill-solid" href="#productos">Explorar productos</a>
                <a class="btn-pill-outline" href="#contacto">Hablar con un ingeniero</a>
            </div>
        </div>
    </section>

    <!-- Introducción -->
    <section class="container mb-5 mt-4 text-center">
        <h1 class="main-title">
            <span class="title-primary">Soluciones de Data Logger</span>
            <span class="title-accent">MADGETECH</span>
        </h1>
        <p class="intro-text text-justify mx-auto mt-4 text-max-1100">
            <strong>MadgeTech</strong> diseña y fabrica sistemas de registro de datos (data loggers) de alta precisión para medir temperatura, humedad, presión, choque, vibración, corriente, voltaje y pH. Sus soluciones protegen activos críticos y garantizan la validación documental en industrias altamente reguladas como la farmacéutica, alimentaria, médica, cosmética, aeroespacial y manufacturera.
        </p>
        <p class="intro-text text-justify mx-auto text-max-1100">
            <strong>Laboratorio de calibración acreditado ISO:</strong> Con el paso del tiempo, el entorno operativo y el estrés físico pueden desviar la lectura de cualquier instrumento. Mantén la exactitud metrológica, minimiza la incertidumbre y asegura la trazabilidad NIST en tus auditorías mediante programas de recalibración periódica y asesoría local en México con <strong>Logicbus</strong>.
        </p>
    </section>

    <!-- Navegación Interna -->
    <nav class="container text-center my-5" aria-label="Secciones de MadgeTech">
        <div class="btn-navigation d-flex flex-wrap justify-content-center gap-15">
            <a class="btn-circle" href="https://tienda.logicbus.com.mx/MadgeTech_bymfg_15-0-1.html" target="_blank" rel="noopener noreferrer">Ver en Tienda</a>
            <a class="btn-circle" href="#productos">Productos</a>
            <a class="btn-circle" href="#aplicaciones">Aplicaciones</a>
            <a class="btn-circle" href="#catalogos">Centro de descargas</a>
            <a class="btn-circle" href="#articulos">Centro de conocimiento</a>
            <a class="btn-circle" href="#funcionamiento">Cómo funciona</a>
        </div>
    </nav>

    <!-- Franja de Cifras -->
    <section class="st-stats-band mb-5" aria-label="Indicadores clave de MadgeTech">
        <div class="st-stats-grid">
            <div class="st-stat">
                <strong>9</strong>
                <span>magnitudes medibles</span>
            </div>
            <div class="st-stat">
                <strong>4</strong>
                <span>tecnologías de conexión</span>
            </div>
            <div class="st-stat">
                <strong>ISO <em>9001</em></strong>
                <span>fabricante certificado</span>
            </div>
            <div class="st-stat">
                <strong><em>NIST</em></strong>
                <span>calibración trazable</span>
            </div>
        </div>
    </section>

    <!-- Línea de Productos -->
    <section class="my-5">
        <div class="container text-center" id="productos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">Línea de Productos</h2>
            <p class="st-sub">Elige por lo que necesitas medir y filtra por tecnología. Cada familia lleva a su categoría en la tienda, donde están todos los modelos.</p>
        </div>

        <div class="st-mag" id="stMagNav" role="group" aria-label="Filtrar por magnitud">
            <a href="#productos" data-mag="temperatura" data-label="Temperatura">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 14.8V4a2 2 0 0 0-4 0v10.8a4 4 0 1 0 4 0z"/></svg>
                <span>Temperatura</span>
                <small>40 modelos</small>
            </a>
            <a href="#productos" data-mag="humedad" data-label="Humedad">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z"/></svg>
                <span>Humedad</span>
                <small>Temp. + HR</small>
            </a>
            <a href="#productos" data-mag="presion" data-label="Presión">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 18a8 8 0 1 1 16 0M12 18l4-6"/></svg>
                <span>Presión</span>
                <small>Hasta 500 PSI</small>
            </a>
            <a href="#productos" data-mag="choque" data-label="Choque y vibración">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12h4l3-8 4 16 3-8h6"/></svg>
                <span>Choque y vibración</span>
                <small>Triaxial, 1 kHz</small>
            </a>
            <a href="#productos" data-mag="corriente" data-label="Corriente y voltaje">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13 2L4 14h7l-1 8 9-12h-7z"/></svg>
                <span>Corriente y voltaje</span>
                <small>Procesos 4-20 mA</small>
            </a>
            <a href="#productos" data-mag="ph" data-label="pH">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 3h6M10 3v6L5 19a2 2 0 0 0 2 3h10a2 2 0 0 0 2-3l-5-10V3"/></svg>
                <span>pH</span>
                <small>pH y temperatura</small>
            </a>
            <a href="#productos" data-mag="viento" data-label="Viento">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 8h11a3 3 0 1 0-3-3M3 12h15a3 3 0 1 1-3 3M3 16h7"/></svg>
                <span>Viento</span>
                <small>Velocidad</small>
            </a>
            <a href="#productos" data-mag="nivel" data-label="Nivel y lluvia">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 16a4 4 0 0 1 0-8 5 5 0 0 1 10 1 3.5 3.5 0 0 1 0 7zM8 20l1-2M12 20l1-2M16 20l1-2"/></svg>
                <span>Nivel y lluvia</span>
                <small>Pluviómetro</small>
            </a>
            <a href="#productos" data-mag="galga" data-label="Puente y galgas">
                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 18h18M5 18V9m14 9V9M5 9c3 6 11 6 14 0"/></svg>
                <span>Puente y galgas</span>
                <small>Strain gauge</small>
            </a>
        </div>

        <div class="st-chips" id="stTech" role="group" aria-label="Filtrar por tecnología de conexión">
            <button type="button" class="st-chip on" data-t="todos">Todos</button>
            <button type="button" class="st-chip" data-t="bt">Bluetooth</button>
            <button type="button" class="st-chip" data-t="rf">Radiofrecuencia</button>
            <button type="button" class="st-chip" data-t="usb">USB / alámbricos</button>
        </div>

        <div class="st-chips st-mag-state" id="stMagState">
            <button type="button" class="st-chip on" id="stMagClear">Mostrando una magnitud · quitar filtro ×</button>
        </div>

        <div class="products-grid" id="stProds">
            <article class="product-card" data-mag="temperatura" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: Serie HiTemp140</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Serie-HiTemp140.jpg" alt="Data logger MadgeTech Serie HiTemp140 para alta temperatura y autoclaves" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Temperatura</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>Serie HiTemp140</h3>
                <p><strong>Temperatura alta y esterilización.</strong> Registradores de hasta 140 °C con sondas intercambiables para autoclaves, hornos y procesos térmicos.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> HiTemp140, HiTemp140-TC, HiTemp140-M12, HiTemp140-CF, HiTemp140-FP, HiTemp140-PT, HiTemp140X2</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/adquisicion-y-registro-de-datos-daq-registradores-registradores-alambricos-gama-alta-temperatura" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="temperatura" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: NanoTemp125 y MicroTemp</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/NanoTemp125-y-MicroTemp.jpg" alt="Registradores miniatura MadgeTech NanoTemp125 y MicroTemp" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Temperatura</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>NanoTemp125 y MicroTemp</h3>
                <p><strong>Temperatura miniatura.</strong> Registradores compactos para espacios reducidos, empaques y validación de procesos.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> NanoTemp125, NanoTemp125-CF, MicroTemp, MicroTemp100</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/adquisicion-y-registro-de-datos-daq-registradores-registradores-alambricos-gama-alta-temperatura" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="temperatura" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: Serie 101A de temperatura</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Serie-101A-de-temperatura.jpg" alt="Registrador de temperatura MadgeTech Serie 101A con termopar y RTD" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Temperatura</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>Serie 101A de temperatura</h3>
                <p><strong>Entradas universales.</strong> Registradores de temperatura con termopar, RTD o sensor interno para laboratorio e industria.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> Temp101A, RTDTemp101A, TC101A, TCTemp1000, TCTemp2000, ETR101A</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/adquisicion-y-registro-de-datos-daq-registradores-registradores-alambricos-gama-alta-temperatura" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="temperatura" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: Serie X</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Serie-X.jpg" alt="Data logger multicanal MadgeTech Serie X TCTempX16" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Temperatura</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>Serie X</h3>
                <p><strong>Multicanal de alta capacidad.</strong> Registradores multicanal con termopar o RTD para estudios con muchos puntos.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> RTDTempX, TCTempX, TCTempX LCD, VFC2000-MT</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/adquisicion-y-registro-de-datos-daq-registradores-registradores-alambricos-gama-alta-temperatura" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="temperatura" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: CryoTemp, LyoTemp y ULT90</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/CryoTemp-LyoTemp-y-ULT90.jpg" alt="Data logger criogénico MadgeTech CryoTemp para ultra baja temperatura" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Temperatura</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>CryoTemp, LyoTemp y ULT90</h3>
                <p><strong>Ultra baja temperatura.</strong> Medición en ultracongelación, liofilización y almacenamiento criogénico.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> CryoTemp, LyoTemp, ULT90</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/adquisicion-y-registro-de-datos-daq-registradores-registradores-alambricos-gama-alta-temperatura" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="temperatura" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: ThermoVault y ThermoVaultX</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/ThermoVault-y-ThermoVaultX.jpg" alt="Barrera térmica MadgeTech ThermoVault para hornos industriales" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Temperatura</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>ThermoVault y ThermoVaultX</h3>
                <p><strong>Temperatura de procesos térmicos.</strong> Sistemas de registro con termopar para estudios térmicos y hornos.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> ThermoVault, ThermoVaultX</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/adquisicion-y-registro-de-datos-daq-registradores-registradores-alambricos-gama-alta-temperatura" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="temperatura" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: Esterilización y validación térmica</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Esterilizacion-y-validacion-termica.jpg" alt="Sistema de validación de autoclaves MadgeTech AVS140" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Temperatura</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>Esterilización y validación térmica</h3>
                <p><strong>Autoclaves, calor seco y penetración.</strong> Sistemas para validar ciclos de esterilización, calor seco y penetración de calor.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> AVS140-1, AVS140-6, Dry Heat System, Heat Penetration Testing System, VTMS, EggTemp</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/adquisicion-y-registro-de-datos-daq-registradores-registradores-alambricos-gama-alta-temperatura" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="temperatura" data-tech="rf">
                <div class="product-img-box">
                    <span>Foto: Temperatura por radiofrecuencia</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Temperatura-por-radiofrecuencia.jpg" alt="Data logger inalámbrico MadgeTech RFTemp2000A por radiofrecuencia" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Temperatura</span>
                    <span class="tag-badge">Radiofrecuencia</span>
                </div>
                <h3>Temperatura por radiofrecuencia</h3>
                <p><strong>Serie RF2000A.</strong> Monitoreo inalámbrico sin abrir cámaras, ideal para cámaras de estabilidad y almacenes.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> RFTemp2000A, RFRTDTemp2000A, RFTCTemp2000A, RFOT, RF140</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/Temperatura_c_3423.html" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="temperatura" data-tech="bt">
                <div class="product-img-box">
                    <span>Foto: LynxPro</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/LynxPro.jpg" alt="Registradores Bluetooth MadgeTech LynxPro" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Temperatura</span>
                    <span class="tag-badge">Bluetooth</span>
                </div>
                <h3>LynxPro</h3>
                <p><strong>Bluetooth.</strong> Tres modelos con más de 100,000 lecturas y descarga directa con la MadgeTech App.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> LynxPro, LynxPro-RTD, LynxPro-RH</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/Registradores-Inal%C3%A1mbricos_c_3419.html" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="humedad" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: Humedad y temperatura USB</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Humedad-y-temperatura-USB.jpg" alt="Data logger de humedad y temperatura MadgeTech RHTemp101A" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Humedad</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>Humedad y temperatura USB</h3>
                <p><strong>RHTemp y MicroRHTemp.</strong> Registro simultáneo de humedad relativa, temperatura y punto de rocío.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> RHTemp101A, RHTemp1000, RHTemp1000Ex, MicroRHTemp, EggTemp-RH, LCS140</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/Humedad_c_1144.html" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="humedad" data-tech="rf">
                <div class="product-img-box">
                    <span>Foto: Humedad por radiofrecuencia</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Humedad-por-radiofrecuencia.jpg" alt="Data logger inalámbrico de humedad MadgeTech RFRHTemp2000A" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Humedad</span>
                    <span class="tag-badge">Radiofrecuencia</span>
                </div>
                <h3>Humedad por radiofrecuencia</h3>
                <p><strong>RFRHTemp2000A.</strong> Humedad relativa y temperatura inalámbricas para cuartos limpios y almacenes.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> RFRHTemp2000A</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/Humedad_c_3424.html" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="presion" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: Registradores de presión</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Registradores-de-presion.jpg" alt="Registrador de presión MadgeTech PR140 para autoclaves y procesos" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Presión</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>Registradores de presión</h3>
                <p><strong>PR140, PR1000 y PR2000.</strong> Presión, vacío y temperatura en esterilizadores, líneas de proceso y autoclaves.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> PR140, PR1000, PR2000, PRHTemp101A, PRTemp140, PRTemp1000D</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/Presi%C3%B3n_c_1139.html" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="presion" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: Seguridad intrínseca y zonas Ex</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Seguridad-intrinseca-y-zonas-Ex.jpg" alt="Data logger intrínsecamente seguro MadgeTech PR1000IS para zonas Ex" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Presión</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>Seguridad intrínseca y zonas Ex</h3>
                <p><strong>PR1000IS, PR1000Ex y serie IS.</strong> Registradores para áreas clasificadas. El PR1000IS mide de 30 a 500 PSI, Clase I/II/III División 1 grupos A a D.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> PR1000IS, PR1000Ex, Temp1000IS, RHTemp1000IS, Temp1000Ex, RHTemp1000Ex</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/Presi%C3%B3n_c_1139.html" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="presion" data-tech="rf">
                <div class="product-img-box">
                    <span>Foto: Presión por radiofrecuencia</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Presion-por-radiofrecuencia.jpg" alt="Registrador inalámbrico de presión, humedad y temperatura MadgeTech RFPRHTemp2000A" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Presión</span>
                    <span class="tag-badge">Radiofrecuencia</span>
                </div>
                <h3>Presión por radiofrecuencia</h3>
                <p><strong>RFPRHTemp2000A.</strong> Presión, humedad y temperatura inalámbricas en un solo registrador.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> RFPRHTemp2000A</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/Presi%C3%B3n_c_3433.html" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="choque" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: UltraShock y Shock300</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/UltraShock-y-Shock300.jpg" alt="Data logger de choque triaxial y vibración MadgeTech UltraShock" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Choque y vibración</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>UltraShock y Shock300</h3>
                <p><strong>Choque y vibración.</strong> Choque triaxial de ±15, ±100 y ±300 g a 1 kHz, con temperatura, humedad y presión.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> UltraShock, Shock300</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/Vibraci%C3%B3n_c_1157.html" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="corriente" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: Titan S8 y Titan S8-CAN</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Titan-S8-y-Titan-S8-CAN.jpg" alt="Adquisición de datos multicanal MadgeTech Titan S8" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Corriente y voltaje</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>Titan S8 y Titan S8-CAN</h3>
                <p><strong>Señales de proceso multicanal.</strong> Registro multicanal de voltaje y corriente, con versión para bus CAN.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> Titan S8, Titan S8-CAN</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/adquisicion-y-registro-de-datos-daq-registradores-registradores-alambricos-gama-alta-voltaje" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="corriente" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: Corriente y voltaje de un canal</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Corriente-y-voltaje-de-un-canal.jpg" alt="Registrador de voltaje y corriente MadgeTech Volt101A" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Corriente y voltaje</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>Corriente y voltaje de un canal</h3>
                <p><strong>Volt101A, Process101A, serie X.</strong> Registradores de señales de voltaje y corriente para procesos industriales.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> Volt101A, Process101A, CurrentX, VoltX</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/adquisicion-y-registro-de-datos-daq-registradores-registradores-alambricos-gama-alta-corriente" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="corriente" data-tech="rf">
                <div class="product-img-box">
                    <span>Foto: Corriente y voltaje por radiofrecuencia</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Corriente-y-voltaje-por-radiofrecuencia.jpg" alt="Registrador inalámbrico de corriente MadgeTech RFCurrent2000A" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Corriente y voltaje</span>
                    <span class="tag-badge">Radiofrecuencia</span>
                </div>
                <h3>Corriente y voltaje por radiofrecuencia</h3>
                <p><strong>RFCurrent2000A y RFVolt2000A.</strong> Señales de proceso sin cableado a la PC mediante radiofrecuencia.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> RFCurrent2000A, RFVolt2000A</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/Corriente_c_3426.html" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="ph" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: pH y temperatura</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/pH-y-temperatura.jpg" alt="Data logger de pH y temperatura MadgeTech pHTemp2000" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">pH</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>pH y temperatura</h3>
                <p><strong>pHTemp2000.</strong> Registro continuo de pH y temperatura para tratamiento de agua, alimentos y laboratorio.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> pHTemp2000, cable pH-Rugged</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/PH_c_1136.html" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="viento" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: Velocidad del viento</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Velocidad-del-viento.jpg" alt="Anemómetro registrador MadgeTech Wind101A" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Viento</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>Velocidad del viento</h3>
                <p><strong>Wind101A.</strong> Anemómetro registrador para estudios ambientales, meteorológicos y de ingeniería.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> Wind101A</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/Sistemas-meteorol%C3%B3gicos_c_1133.html" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="nivel" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: Lluvia y nivel de agua</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Lluvia-y-nivel-de-agua.jpg" alt="Pluviómetro registrador MadgeTech Rain101A" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Nivel y lluvia</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>Lluvia y nivel de agua</h3>
                <p><strong>Rain101A.</strong> Pluviómetro registrador para monitoreo hidrológico y nivel de precipitación.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> Rain101A</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/Nivel-de-agua_c_1134.html" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>

            <article class="product-card" data-mag="galga" data-tech="usb">
                <div class="product-img-box">
                    <span>Foto: Puente y galgas extensiométricas</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Puente-y-galgas-extensiometricas.jpg" alt="Registrador para celdas de carga y galgas MadgeTech Bridge101A" width="324" height="324" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Puente y galgas</span>
                    <span class="tag-badge">USB / alámbrico</span>
                </div>
                <h3>Puente y galgas extensiométricas</h3>
                <p><strong>Bridge101A y LF101A.</strong> Registro para celdas de carga y galgas extensiométricas en pruebas estructurales.</p>
                <div class="st-series-list mt-auto"><b>Modelos:</b> Bridge101A, LF101A</div>
                <a class="btn-circle btn-full" href="https://tienda.logicbus.com.mx/Bridge-Strain_c_1131.html" target="_blank" rel="noopener noreferrer">Ver en tienda</a>
            </article>
        </div>

        <div id="stProdsEmpty" class="container text-center my-4 st-prods-empty">
            <p class="text-muted mb-3">No hay equipos que combinen esta magnitud con la tecnología seleccionada.</p>
            <button type="button" class="st-chip on" id="stProdsReset">Restablecer filtros</button>
        </div>

        <div class="text-center mt-4">
            <a class="btn-pill-solid" href="https://tienda.logicbus.com.mx/MadgeTech_bymfg_15-0-1.html" target="_blank" rel="noopener noreferrer">Ver todo en la tienda</a>
        </div>
    </section>

    <!-- Aplicaciones por Industria -->
    <section class="bg-light py-5">
        <div class="container text-center" id="aplicaciones">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">Aplicaciones por industria</h2>
            <p class="st-sub">Problema común, solución, normas de referencia y productos recomendados.</p>
        </div>

        <div class="st-app-wrap">
            <div class="st-chips" id="stApps" role="tablist" aria-label="Seleccionar industria">
                <button type="button" class="st-chip on" role="tab" aria-selected="true" aria-controls="app-farma" data-a="farma">Farmacéutica y médica</button>
                <button type="button" class="st-chip" role="tab" aria-selected="false" aria-controls="app-vacunas" data-a="vacunas">Vacunas y cadena de frío</button>
                <button type="button" class="st-chip" role="tab" aria-selected="false" aria-controls="app-alim" data-a="alim">Alimentos y bebidas</button>
                <button type="button" class="st-chip" role="tab" aria-selected="false" aria-controls="app-cosm" data-a="cosm">Cosméticos</button>
                <button type="button" class="st-chip" role="tab" aria-selected="false" aria-controls="app-manu" data-a="manu">Manufactura e industria</button>
                <button type="button" class="st-chip" role="tab" aria-selected="false" aria-controls="app-mapeo" data-a="mapeo">Almacenes y mapeo térmico</button>
                <button type="button" class="st-chip" role="tab" aria-selected="false" aria-controls="app-lab" data-a="lab">Laboratorios y cámaras de estabilidad</button>
                <button type="button" class="st-chip" role="tab" aria-selected="false" aria-controls="app-transp" data-a="transp">Transporte y empaque</button>
                <button type="button" class="st-chip" role="tab" aria-selected="false" aria-controls="app-energia" data-a="energia">Energía y zonas peligrosas</button>
            </div>

            <article class="st-app on" id="app-farma" role="tabpanel">
                <h3>Farmacéutica y médica</h3>
                <div class="st-app-sub">Almacenes, refrigeradores y cámaras reguladas</div>
                <div class="st-v">
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="2"/><path d="M6 10h12M9 5v2M9 13v3"/></svg>
                        </div>
                        <b>Refrigerador o almacén</b>
                        <small>2 a 8 °C</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn sig">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="3"/><rect x="8.5" y="5" width="7" height="5" rx="1"/><circle cx="12" cy="15" r="1.6"/><path d="M10 19h4"/></svg>
                            <em class="wv"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="2"/><path d="M8 8a6 6 0 0 0 0 8M16 8a6 6 0 0 1 0 8M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14"/></svg></em>
                        </div>
                        <b>Registrador RF</b>
                        <small>Lectura continua</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn alarm">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3v18h18"/><path class="line" d="M7 16l4-5 3 3 5-7"/><path class="lim" d="M3 8h18" stroke-dasharray="2 2"/></svg>
                        </div>
                        <b>Software con alarmas</b>
                        <small>Curva y límites</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 2h9l4 4v16H6zM14 2v5h5M9 18h6"/><path class="tick" d="M9 13l2 2 4-4"/></svg>
                        </div>
                        <b>Reporte de auditoría</b>
                        <small>PDF por lote</small>
                    </div>
                </div>
                <div class="st-app-cols">
                    <div>
                        <h4>El problema</h4>
                        <p>Un desvío de temperatura en un refrigerador o almacén de medicamentos puede invalidar un lote. Los registros manuales no demuestran qué pasó entre lecturas ni resisten una auditoría.</p>
                    </div>
                    <div>
                        <h4>Cómo lo resuelve MadgeTech</h4>
                        <p>Registradores con calibración trazable, registro continuo y alarmas. El software MadgeTech ofrece pistas de auditoría y reportes en PDF para entornos regulados.</p>
                    </div>
                    <div>
                        <h4>Normas y estándares</h4>
                        <ul>
                            <li>21 CFR Part 11 (registros electrónicos)</li>
                            <li>Buenas prácticas GxP y GDP</li>
                            <li>NOM-059-SSA1 (verificar edición vigente)</li>
                            <li>ISO 9001:2015 del fabricante</li>
                        </ul>
                    </div>
                </div>
                <div class="st-rec-box">
                    <strong>Productos recomendados:</strong>
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Registradores-Inal%C3%A1mbricos_c_3419.html" target="_blank" rel="noopener noreferrer">Registradores inalámbricos RF</a> ·
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Registradores-Al%C3%A1mbricos-Gama-Alta_c_3417.html" target="_blank" rel="noopener noreferrer">Registradores de alta gama</a> ·
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Servicios-Cloud_c_4295.html" target="_blank" rel="noopener noreferrer">Software y Cloud</a>
                </div>
                <div class="st-note">Las normas se citan como referencia. Confirma la edición vigente con tu área de calidad o regulatoria.</div>
            </article>

            <article class="st-app" id="app-vacunas" role="tabpanel">
                <h3>Vacunas y cadena de frío</h3>
                <div class="st-app-sub">Transporte y almacenamiento de 2 a 8 °C</div>
                <div class="st-v">
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 2h6M10 2v6l-4.5 9a3 3 0 0 0 2.7 4.3h7.6a3 3 0 0 0 2.7-4.3L14 8V2M8 15h8"/></svg>
                        </div>
                        <b>Envío de vacunas</b>
                        <small>Caja refrigerada</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn sig">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="3"/><rect x="8.5" y="5" width="7" height="5" rx="1"/><circle cx="12" cy="15" r="1.6"/><path d="M10 19h4"/></svg>
                            <em class="wv"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="2"/><path d="M8 8a6 6 0 0 0 0 8M16 8a6 6 0 0 1 0 8M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14"/></svg></em>
                        </div>
                        <b>LynxPro</b>
                        <small>Bluetooth en ruta</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="7" y="2" width="10" height="20" rx="2"/><path d="M11 18h2M9 6h6M9 10h6"/></svg>
                        </div>
                        <b>MadgeTech App</b>
                        <small>Descarga en destino</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path class="tick" d="M7.5 12.5l3 3 6-7"/></svg>
                        </div>
                        <b>Decisión</b>
                        <small>Liberar o rechazar</small>
                    </div>
                </div>
                <div class="st-app-cols">
                    <div>
                        <h4>El problema</h4>
                        <p>Las vacunas pierden potencia si salen del rango durante el traslado. Sin datos del trayecto no se sabe si el producto sigue siendo viable.</p>
                    </div>
                    <div>
                        <h4>Cómo lo resuelve MadgeTech</h4>
                        <p>Registradores compactos Bluetooth como LynxPro viajan con el envío y se descargan con la MadgeTech App al llegar. El historial completo respalda la decisión de liberar o rechazar.</p>
                    </div>
                    <div>
                        <h4>Normas y estándares</h4>
                        <ul>
                            <li>Buenas prácticas de distribución (GDP)</li>
                            <li>Lineamientos OMS de cadena de frío (verificar vigencia)</li>
                            <li>Trazabilidad de calibración NIST</li>
                        </ul>
                    </div>
                </div>
                <div class="st-rec-box">
                    <strong>Productos recomendados:</strong>
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Registradores-Inal%C3%A1mbricos_c_3419.html" target="_blank" rel="noopener noreferrer">Registradores Bluetooth</a> ·
                    <a class="st-link" href="https://www.logicbus.com.mx/documentos?clave=&tagArray%5B%5D=madgetech" target="_blank" rel="noopener noreferrer">Documentación oficial</a>
                </div>
                <div class="st-note">Las normas se citan como referencia. Confirma la edición vigente con tu área de calidad o regulatoria.</div>
            </article>

            <article class="st-app" id="app-alim" role="tabpanel">
                <h3>Alimentos y bebidas</h3>
                <div class="st-app-sub">Cocción, enfriamiento, congelación y logística</div>
                <div class="st-v">
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h16v5a4 4 0 0 1-4 4H8a4 4 0 0 1-4-4zM2 12h20M8 8c0-2 2-2 2-4M13 8c0-2 2-2 2-4"/></svg>
                        </div>
                        <b>Cocción o congelación</b>
                        <small>Proceso crítico</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn sig">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 21l8-8M11 13l4-4 4-6 2 2-6 4-4 4zM3 21l1-3"/></svg>
                            <em class="wv"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="2"/><path d="M8 8a6 6 0 0 0 0 8M16 8a6 6 0 0 1 0 8M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14"/></svg></em>
                        </div>
                        <b>HiTemp140</b>
                        <small>Sonda en producto</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn alarm">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3v18h18"/><path class="line" d="M7 16l4-5 3 3 5-7"/><path class="lim" d="M3 8h18" stroke-dasharray="2 2"/></svg>
                        </div>
                        <b>Curva y límites</b>
                        <small>Tiempo y temperatura</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 2h9l4 4v16H6zM14 2v5h5M9 18h6"/><path class="tick" d="M9 13l2 2 4-4"/></svg>
                        </div>
                        <b>Evidencia HACCP</b>
                        <small>Reporte</small>
                    </div>
                </div>
                <div class="st-app-cols">
                    <div>
                        <h4>El problema</h4>
                        <p>Pasteurización, cocción y congelación deben cumplir tiempos y temperaturas críticas. Sin evidencia continua hay mermas, rechazos y riesgo sanitario.</p>
                    </div>
                    <div>
                        <h4>Cómo lo resuelve MadgeTech</h4>
                        <p>Sondas de temperatura para producto y cámaras, registro de ciclos térmicos y mapeo de congeladores. Los reportes sirven como evidencia de puntos críticos de control.</p>
                    </div>
                    <div>
                        <h4>Normas y estándares</h4>
                        <ul>
                            <li>HACCP</li>
                            <li>FSMA (Estados Unidos)</li>
                            <li>NOM-251-SSA1 (verificar edición vigente)</li>
                        </ul>
                    </div>
                </div>
                <div class="st-rec-box">
                    <strong>Productos recomendados:</strong>
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Registradores-Al%C3%A1mbricos-Gama-Alta_c_3417.html" target="_blank" rel="noopener noreferrer">Registradores alámbricos</a> ·
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Registradores-Inal%C3%A1mbricos_c_3419.html" target="_blank" rel="noopener noreferrer">Registradores inalámbricos</a> ·
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Servicios-Cloud_c_4295.html" target="_blank" rel="noopener noreferrer">Software y Cloud</a>
                </div>
                <div class="st-note">Las normas se citan como referencia. Confirma la edición vigente con tu área de calidad o regulatoria.</div>
            </article>

            <article class="st-app" id="app-cosm" role="tabpanel">
                <h3>Cosméticos</h3>
                <div class="st-app-sub">Estabilidad, almacenamiento y producción</div>
                <div class="st-v">
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M9 2h6v3H9zM8 5h8l1 4v11a2 2 0 0 1-2 2H9a2 2 0 0 1-2-2V9zM9 13h6"/></svg>
                        </div>
                        <b>Bodega</b>
                        <small>Producto terminado</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn sig">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z"/><path d="M9 14a3 3 0 0 0 3 3"/></svg>
                            <em class="wv"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="2"/><path d="M8 8a6 6 0 0 0 0 8M16 8a6 6 0 0 1 0 8M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14"/></svg></em>
                        </div>
                        <b>Temp y HR</b>
                        <small>Registro simultáneo</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 16V11a6 6 0 0 1 12 0v5l2 2H4zM10 21h4"/></svg>
                        </div>
                        <b>Alarma</b>
                        <small>Fuera de rango</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 2h9l4 4v16H6zM14 2v5h5M9 18h6"/><path class="tick" d="M9 13l2 2 4-4"/></svg>
                        </div>
                        <b>Expediente</b>
                        <small>Calidad y lote</small>
                    </div>
                </div>
                <div class="st-app-cols">
                    <div>
                        <h4>El problema</h4>
                        <p>Cremas, perfumes y maquillaje son sensibles a temperatura y humedad. Los cambios en bodega o en pruebas de estabilidad acortan la vida útil y generan devoluciones.</p>
                    </div>
                    <div>
                        <h4>Cómo lo resuelve MadgeTech</h4>
                        <p>Registro simultáneo de temperatura y humedad en bodegas, cámaras y transporte, con alarmas y reportes para el expediente de calidad.</p>
                    </div>
                    <div>
                        <h4>Normas y estándares</h4>
                        <ul>
                            <li>ISO 22716 (buenas prácticas de fabricación)</li>
                            <li>NOM-259-SSA1 (verificar edición vigente)</li>
                            <li>ISO 9001</li>
                        </ul>
                    </div>
                </div>
                <div class="st-rec-box">
                    <strong>Productos recomendados:</strong>
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Registradores-Inal%C3%A1mbricos_c_3419.html" target="_blank" rel="noopener noreferrer">Temperatura y humedad</a> ·
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Registradores-Al%C3%A1mbricos-Gama-Alta_c_3417.html" target="_blank" rel="noopener noreferrer">Registradores USB</a> ·
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Servicios-Cloud_c_4295.html" target="_blank" rel="noopener noreferrer">Software y Cloud</a>
                </div>
                <div class="st-note">Las normas se citan como referencia. Confirma la edición vigente con tu área de calidad o regulatoria.</div>
            </article>

            <article class="st-app" id="app-manu" role="tabpanel">
                <h3>Manufactura e industria</h3>
                <div class="st-app-sub">Hornos, curado y procesos térmicos</div>
                <div class="st-v">
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 21V10l6 4V10l6 4V6h4v15zM6 18h2M11 18h2M16 18h2"/></svg>
                        </div>
                        <b>Horno o línea</b>
                        <small>Proceso crítico</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn sig">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="3"/><rect x="8.5" y="5" width="7" height="5" rx="1"/><circle cx="12" cy="15" r="1.6"/><path d="M10 19h4"/></svg>
                            <em class="wv"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="2"/><path d="M8 8a6 6 0 0 0 0 8M16 8a6 6 0 0 1 0 8M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14"/></svg></em>
                        </div>
                        <b>Registrador</b>
                        <small>Temp, presión, señal</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn alarm">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3v18h18"/><path class="line" d="M7 16l4-5 3 3 5-7"/><path class="lim" d="M3 8h18" stroke-dasharray="2 2"/></svg>
                        </div>
                        <b>Perfil del ciclo</b>
                        <small>Análisis</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 18a8 8 0 1 1 16 0"/><path class="needle" d="M12 18l4-6"/><circle cx="12" cy="18" r="1"/></svg>
                        </div>
                        <b>Mejora</b>
                        <small>Menos rechazos</small>
                    </div>
                </div>
                <div class="st-app-cols">
                    <div>
                        <h4>El problema</h4>
                        <p>Hornos, curado y tratamientos térmicos necesitan datos para controlar calidad y diagnosticar fallas sin detener la producción.</p>
                    </div>
                    <div>
                        <h4>Cómo lo resuelve MadgeTech</h4>
                        <p>Registradores de alta temperatura, presión, corriente y voltaje. Datos listos para análisis y mejora de proceso.</p>
                    </div>
                    <div>
                        <h4>Normas y estándares</h4>
                        <ul>
                            <li>ISO 9001</li>
                            <li>Calibración trazable NIST</li>
                            <li>Perfilado térmico</li>
                        </ul>
                    </div>
                </div>
                <div class="st-rec-box">
                    <strong>Productos recomendados:</strong>
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Registradores-Al%C3%A1mbricos-Gama-Alta_c_3417.html" target="_blank" rel="noopener noreferrer">Registradores de alta gama</a> ·
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Servicios-Cloud_c_4295.html" target="_blank" rel="noopener noreferrer">Software y Cloud</a>
                </div>
                <div class="st-note">Las normas se citan como referencia. Confirma la edición vigente con tu área de calidad o regulatoria.</div>
            </article>

            <article class="st-app" id="app-mapeo" role="tabpanel">
                <h3>Almacenes y mapeo térmico</h3>
                <div class="st-app-sub">Bodegas, cámaras frías y contenedores</div>
                <div class="st-v">
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3h18v18H3zM3 9h18M3 15h18M9 3v18M15 3v18"/><circle cx="6" cy="6" r="1"/><circle cx="12" cy="12" r="1"/><circle cx="18" cy="18" r="1"/><circle cx="18" cy="6" r="1"/><circle cx="6" cy="18" r="1"/></svg>
                        </div>
                        <b>Almacén</b>
                        <small>Malla de puntos</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn sig">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="3"/><rect x="8.5" y="5" width="7" height="5" rx="1"/><circle cx="12" cy="15" r="1.6"/><path d="M10 19h4"/></svg>
                            <em class="wv"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="2"/><path d="M8 8a6 6 0 0 0 0 8M16 8a6 6 0 0 1 0 8M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14"/></svg></em>
                        </div>
                        <b>Registradores</b>
                        <small>Varios puntos y alturas</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn alarm">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3v18h18"/><path class="line" d="M7 16l4-5 3 3 5-7"/><path class="lim" d="M3 8h18" stroke-dasharray="2 2"/></svg>
                        </div>
                        <b>Perfil térmico</b>
                        <small>Mapa de zonas</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1.2"/></svg>
                        </div>
                        <b>Puntos críticos</b>
                        <small>Ubicación de sensores</small>
                    </div>
                </div>
                <div class="st-app-cols">
                    <div>
                        <h4>El problema</h4>
                        <p>Un almacén nunca tiene la misma temperatura en todos sus puntos. Sin un mapeo se ignoran zonas calientes o frías donde el producto se daña.</p>
                    </div>
                    <div>
                        <h4>Cómo lo resuelve MadgeTech</h4>
                        <p>Se colocan varios registradores en distintos puntos y alturas durante días, y el software genera el perfil térmico para ubicar puntos críticos y sensores de control.</p>
                    </div>
                    <div>
                        <h4>Normas y estándares</h4>
                        <ul>
                            <li>Estudios de mapeo y validación</li>
                            <li>Buenas prácticas de almacenamiento</li>
                            <li>Calibración trazable NIST</li>
                        </ul>
                    </div>
                </div>
                <div class="st-rec-box">
                    <strong>Productos recomendados:</strong>
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Registradores-Al%C3%A1mbricos-Gama-Alta_c_3417.html" target="_blank" rel="noopener noreferrer">Registradores USB</a> ·
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Registradores-Inal%C3%A1mbricos_c_3419.html" target="_blank" rel="noopener noreferrer">Registradores RF</a>
                </div>
                <div class="st-note">Las normas se citan como referencia. Confirma la edición vigente con tu área de calidad o regulatoria.</div>
            </article>

            <article class="st-app" id="app-lab" role="tabpanel">
                <h3>Laboratorios y cámaras de estabilidad</h3>
                <div class="st-app-sub">Validación y monitoreo continuo</div>
                <div class="st-v">
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M12 3v18M7 8h2M7 12h2M7 16h2M15 9v6"/></svg>
                        </div>
                        <b>Cámara de estabilidad</b>
                        <small>Sin abrir la puerta</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn sig">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="6" y="2" width="12" height="20" rx="3"/><rect x="8.5" y="5" width="7" height="5" rx="1"/><circle cx="12" cy="15" r="1.6"/><path d="M10 19h4"/></svg>
                            <em class="wv"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="2"/><path d="M8 8a6 6 0 0 0 0 8M16 8a6 6 0 0 1 0 8M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14"/></svg></em>
                        </div>
                        <b>RFTemp2000A</b>
                        <small>Radiofrecuencia</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="4" y="5" width="16" height="11" rx="1"/><path d="M2 20h20M8 10l2 2 4-4"/></svg>
                        </div>
                        <b>Software</b>
                        <small>Lecturas continuas</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M6 2h9l4 4v16H6zM14 2v5h5M9 18h6"/><path class="tick" d="M9 13l2 2 4-4"/></svg>
                        </div>
                        <b>Informe</b>
                        <small>Validación</small>
                    </div>
                </div>
                <div class="st-app-cols">
                    <div>
                        <h4>El problema</h4>
                        <p>Abrir una cámara para descargar datos altera el ensayo. Además, cada cámara requiere pruebas documentadas de que mantiene sus condiciones.</p>
                    </div>
                    <div>
                        <h4>Cómo lo resuelve MadgeTech</h4>
                        <p>Registradores de radiofrecuencia transmiten datos sin abrir la cámara, y los reportes documentan el desempeño para la validación.</p>
                    </div>
                    <div>
                        <h4>Normas y estándares</h4>
                        <ul>
                            <li>Validación de cámaras</li>
                            <li>21 CFR Part 11</li>
                            <li>ISO 17025 en calibración (verificar alcance)</li>
                        </ul>
                    </div>
                </div>
                <div class="st-rec-box">
                    <strong>Productos recomendados:</strong>
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Registradores-Inal%C3%A1mbricos_c_3419.html" target="_blank" rel="noopener noreferrer">Registradores RF</a> ·
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Servicios-Cloud_c_4295.html" target="_blank" rel="noopener noreferrer">Software y Cloud</a>
                </div>
                <div class="st-note">Las normas se citan como referencia. Confirma la edición vigente con tu área de calidad o regulatoria.</div>
            </article>

            <article class="st-app" id="app-transp" role="tabpanel">
                <h3>Transporte y empaque</h3>
                <div class="st-app-sub">Choque y vibración en traslados</div>
                <div class="st-v">
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 6h11v10H2zM13 9h5l3 3v4h-8"/><circle cx="6.5" cy="18.5" r="2"/><circle cx="17.5" cy="18.5" r="2"/></svg>
                        </div>
                        <b>Envío</b>
                        <small>Equipo sensible</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn sig">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12h4l3-8 4 16 3-8h6"/></svg>
                            <em class="wv"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="2"/><path d="M8 8a6 6 0 0 0 0 8M16 8a6 6 0 0 1 0 8M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14"/></svg></em>
                        </div>
                        <b>UltraShock</b>
                        <small>Choque triaxial</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn alarm">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3v18h18"/><path class="line" d="M7 16l4-5 3 3 5-7"/><path class="lim" d="M3 8h18" stroke-dasharray="2 2"/></svg>
                        </div>
                        <b>Evento y fecha</b>
                        <small>Gráfica en g</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 7l9-4 9 4v10l-9 4-9-4zM3 7l9 4 9-4M12 11v10"/></svg>
                        </div>
                        <b>Empaque</b>
                        <small>Mejora o reclamo</small>
                    </div>
                </div>
                <div class="st-app-cols">
                    <div>
                        <h4>El problema</h4>
                        <p>Un golpe durante el envío daña equipo sensible, y sin datos no se sabe dónde ocurrió ni cómo mejorar el empaque.</p>
                    </div>
                    <div>
                        <h4>Cómo lo resuelve MadgeTech</h4>
                        <p>UltraShock registra choque triaxial junto con temperatura, humedad y presión. Con sus datos se prueba el empaque y se sustentan reclamaciones.</p>
                    </div>
                    <div>
                        <h4>Normas y estándares</h4>
                        <ul>
                            <li>Pruebas de transporte tipo ISTA (verificar procedimiento)</li>
                            <li>Análisis de impacto y vibración</li>
                        </ul>
                    </div>
                </div>
                <div class="st-rec-box">
                    <strong>Productos recomendados:</strong>
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Registradores-Al%C3%A1mbricos-Gama-Alta_c_3417.html" target="_blank" rel="noopener noreferrer">UltraShock</a> ·
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Servicios-Cloud_c_4295.html" target="_blank" rel="noopener noreferrer">Software y Cloud</a>
                </div>
                <div class="st-note">Las normas se citan como referencia. Confirma la edición vigente con tu área de calidad o regulatoria.</div>
            </article>

            <article class="st-app" id="app-energia" role="tabpanel">
                <h3>Energía y zonas peligrosas</h3>
                <div class="st-app-sub">Geotermia, energía alternativa y áreas clasificadas</div>
                <div class="st-v">
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M13 2L4 14h7l-1 8 9-12h-7z"/></svg>
                        </div>
                        <b>Planta</b>
                        <small>Zona clasificada</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn sig">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 18a8 8 0 1 1 16 0"/><path class="needle" d="M12 18l4-6"/><circle cx="12" cy="18" r="1"/></svg>
                            <em class="wv"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="2"/><path d="M8 8a6 6 0 0 0 0 8M16 8a6 6 0 0 1 0 8M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14"/></svg></em>
                        </div>
                        <b>PR1000IS</b>
                        <small>Presión segura</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn alarm">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 3v18h18"/><path class="line" d="M7 16l4-5 3 3 5-7"/><path class="lim" d="M3 8h18" stroke-dasharray="2 2"/></svg>
                        </div>
                        <b>Tendencias</b>
                        <small>Datos de proceso</small>
                    </div>
                    <div class="st-va" aria-hidden="true"><i></i><u></u></div>
                    <div class="st-vn">
                        <div class="st-vi">
                            <span class="ring"></span>
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14.7 6.3a4 4 0 0 0 5 5L21 13l-8 8-4-4 8-8zM3 21l4-4"/></svg>
                        </div>
                        <b>Mantenimiento</b>
                        <small>Prevención de fallas</small>
                    </div>
                </div>
                <div class="st-app-cols">
                    <div>
                        <h4>El problema</h4>
                        <p>En plantas geotérmicas y áreas con gases o polvos explosivos se necesita medir presión y temperatura sin crear riesgo de ignición.</p>
                    </div>
                    <div>
                        <h4>Cómo lo resuelve MadgeTech</h4>
                        <p>El PR1000IS es intrínsecamente seguro y los registradores de alta temperatura soportan procesos exigentes, con datos para mantenimiento predictivo.</p>
                    </div>
                    <div>
                        <h4>Normas y estándares</h4>
                        <ul>
                            <li>Clase I/II/III División 1 grupos A a D (PR1000IS)</li>
                            <li>ISO 9001</li>
                        </ul>
                    </div>
                </div>
                <div class="st-rec-box">
                    <strong>Productos recomendados:</strong>
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Registradores-Al%C3%A1mbricos-Gama-Alta_c_3417.html" target="_blank" rel="noopener noreferrer">Registradores de alta gama</a> ·
                    <a class="st-link" href="https://tienda.logicbus.com.mx/Servicios-Cloud_c_4295.html" target="_blank" rel="noopener noreferrer">Software y Cloud</a>
                </div>
                <div class="st-note">Las normas se citan como referencia. Confirma la edición vigente con tu área de calidad o regulatoria.</div>
            </article>
        </div>
    </section>

    <!-- Centro de Descargas -->
    <section class="my-5 py-3">
        <div class="container text-center" id="catalogos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">Centro de descargas</h2>
            <p class="st-sub">Brochures de aplicación por industria en formato PDF (en inglés) y acceso directo al repositorio oficial de manuales y fichas técnicas.</p>
        </div>

        <div class="st-dl-wrap">
            <div class="st-dl" id="stDlGrid">
                <a href="https://www.logicbus.com.mx/pdf/catalogos/waste-water-br.pdf" class="st-dl-card" target="_blank" rel="noopener noreferrer">
                    <div class="product-img-box">
                        <span>Aguas residuales</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/pdf/catalogos/images/waste-water-br.jpg" alt="Brochure MadgeTech de tratamiento de aguas residuales" width="240" height="185" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <strong>Aguas residuales</strong>
                    <small>Brochure · PDF</small>
                </a>

                <a href="https://www.logicbus.com.mx/pdf/catalogos/automotive-br.pdf" class="st-dl-card" target="_blank" rel="noopener noreferrer">
                    <div class="product-img-box">
                        <span>Automotriz</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/pdf/catalogos/images/automotive-br.jpg" alt="Brochure MadgeTech para la industria automotriz" width="240" height="185" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <strong>Automotriz</strong>
                    <small>Brochure · PDF</small>
                </a>

                <a href="https://www.logicbus.com.mx/pdf/catalogos/beer-brewing-br.pdf" class="st-dl-card" target="_blank" rel="noopener noreferrer">
                    <div class="product-img-box">
                        <span>Cerveza</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/pdf/catalogos/images/beer-brewing-br.jpg" alt="Brochure MadgeTech para elaboración de cerveza" width="240" height="185" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <strong>Cerveza</strong>
                    <small>Brochure · PDF</small>
                </a>

                <a href="https://www.logicbus.com.mx/pdf/catalogos/chocolate-processors-br.pdf" class="st-dl-card" target="_blank" rel="noopener noreferrer">
                    <div class="product-img-box">
                        <span>Chocolate</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/pdf/catalogos/images/chocolate-processors-br.jpg" alt="Brochure MadgeTech para procesamiento de chocolate" width="240" height="185" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <strong>Chocolate</strong>
                    <small>Brochure · PDF</small>
                </a>

                <a href="https://www.logicbus.com.mx/pdf/catalogos/concrete-br.pdf" class="st-dl-card" target="_blank" rel="noopener noreferrer">
                    <div class="product-img-box">
                        <span>Concreto</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/pdf/catalogos/images/concrete-br.jpg" alt="Brochure MadgeTech para curado y monitoreo de concreto" width="240" height="185" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <strong>Concreto</strong>
                    <small>Brochure · PDF</small>
                </a>

                <a href="https://www.logicbus.com.mx/pdf/catalogos/alternative-energy-br.pdf" class="st-dl-card" target="_blank" rel="noopener noreferrer">
                    <div class="product-img-box">
                        <span>Energías alternativas</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/pdf/catalogos/images/alternative-energy-br.jpg" alt="Brochure MadgeTech para energías alternativas" width="240" height="185" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <strong>Energías alternativas</strong>
                    <small>Brochure · PDF</small>
                </a>

                <a href="https://www.logicbus.com.mx/pdf/catalogos/Warehouse-Mapping-Brochure.pdf" class="st-dl-card" target="_blank" rel="noopener noreferrer">
                    <div class="product-img-box">
                        <span>Mapeo de almacenes</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/pdf/catalogos/Warehouse-Mapping-Brochure.webp" alt="Brochure MadgeTech para mapeo térmico de almacenes" width="240" height="185" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <strong>Mapeo de almacenes</strong>
                    <small>Brochure · PDF</small>
                </a>

                <a href="https://www.logicbus.com.mx/pdf/catalogos/Medical-&-Pharmaceutical-Brochure.pdf" class="st-dl-card" target="_blank" rel="noopener noreferrer">
                    <div class="product-img-box">
                        <span>Médica y farmacéutica</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/PDF/Logicbus-Medical-&-Pharmaceutical-Brochure.jpg" alt="Brochure MadgeTech para la industria médica y farmacéutica" width="240" height="185" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <strong>Médica y farmacéutica</strong>
                    <small>Brochure · PDF</small>
                </a>

                <a href="https://www.logicbus.com.mx/pdf/catalogos/art-museum-br.pdf" class="st-dl-card" target="_blank" rel="noopener noreferrer">
                    <div class="product-img-box">
                        <span>Museos y arte</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/pdf/catalogos/images/art-museum-br.jpg" alt="Brochure MadgeTech para conservación en museos y arte" width="240" height="185" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <strong>Museos y arte</strong>
                    <small>Brochure · PDF</small>
                </a>

                <a href="https://www.logicbus.com.mx/pdf/catalogos/seafood-processing-br.pdf" class="st-dl-card" target="_blank" rel="noopener noreferrer">
                    <div class="product-img-box">
                        <span>Pescados y mariscos</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/pdf/catalogos/images/seafood-processing-br.jpg" alt="Brochure MadgeTech para procesamiento de pescados y mariscos" width="240" height="185" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <strong>Pescados y mariscos</strong>
                    <small>Brochure · PDF</small>
                </a>

                <a href="https://www.logicbus.com.mx/pdf/catalogos/Oil-Gas-Brochure.pdf" class="st-dl-card" target="_blank" rel="noopener noreferrer">
                    <div class="product-img-box">
                        <span>Petróleo y gas</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/pdf/catalogos/images/Oil-Gas-Brochure.jpg" alt="Brochure MadgeTech para la industria de petróleo y gas" width="240" height="185" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <strong>Petróleo y gas</strong>
                    <small>Brochure · PDF</small>
                </a>

                <a href="https://www.logicbus.com.mx/pdf/catalogos/Food-Processing-Brochure.pdf" class="st-dl-card" target="_blank" rel="noopener noreferrer">
                    <div class="product-img-box">
                        <span>Procesamiento de alimentos</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/pdf/catalogos/images/Food-Processing-Brochure.jpg" alt="Brochure MadgeTech para procesamiento de alimentos" width="240" height="185" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <strong>Procesamiento de alimentos</strong>
                    <small>Brochure · PDF</small>
                </a>

                <a href="https://www.logicbus.com.mx/pdf/catalogos/Meat-Processing-Brochure.pdf" class="st-dl-card" target="_blank" rel="noopener noreferrer">
                    <div class="product-img-box">
                        <span>Procesamiento de carne</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/pdf/catalogos/images/Meat-Processing-Brochure.jpg" alt="Brochure MadgeTech para procesamiento de carne" width="240" height="185" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <strong>Procesamiento de carne</strong>
                    <small>Brochure · PDF</small>
                </a>

                <a href="https://www.logicbus.com.mx/pdf/catalogos/wine-processing-br.pdf" class="st-dl-card" target="_blank" rel="noopener noreferrer">
                    <div class="product-img-box">
                        <span>Vino</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/pdf/catalogos/images/wine-processing-br.jpg" alt="Brochure MadgeTech para elaboración y guarda de vino" width="240" height="185" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <strong>Vino</strong>
                    <small>Brochure · PDF</small>
                </a>
            </div>

            <div class="text-center mt-4">
                <a href="https://www.logicbus.com.mx/documentos?clave=&tagArray%5B%5D=madgetech" target="_blank" rel="noopener noreferrer" class="ghost-manual-box">
                    <img loading="lazy" src="images/documentacion.svg" alt="Ícono de Documentación oficial MadgeTech" width="50" height="50">
                    <span class="ghost-manual-text">Ver Documentación y Manuales Oficiales</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Centro de Conocimiento -->
    <section class="bg-light py-5">
        <div class="container text-center" id="articulos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">Centro de conocimiento</h2>
            <p class="st-sub">Más de 40 artículos técnicos sobre monitoreo, calibración, mapeo térmico y cumplimiento normativo. Filtra por tema.</p>
        </div>

        <div class="st-chips" id="stKn" role="group" aria-label="Filtrar artículos por tema">
            <button type="button" class="st-chip on" data-k="Todos">Todos</button>
            <button type="button" class="st-chip" data-k="Alimentos">Alimentos</button>
            <button type="button" class="st-chip" data-k="Aplicaciones">Aplicaciones</button>
            <button type="button" class="st-chip" data-k="Cadena de frío">Cadena de frío</button>
            <button type="button" class="st-chip" data-k="Choque y vibración">Choque y vibración</button>
            <button type="button" class="st-chip" data-k="Cumplimiento">Cumplimiento</button>
            <button type="button" class="st-chip" data-k="Farmacéutico y médico">Farmacéutico y médico</button>
            <button type="button" class="st-chip" data-k="Guías de selección">Guías de selección</button>
            <button type="button" class="st-chip" data-k="Mapeo y validación">Mapeo y validación</button>
            <button type="button" class="st-chip" data-k="Presión">Presión</button>
            <button type="button" class="st-chip" data-k="Software y Cloud">Software y Cloud</button>
        </div>

        <div class="products-grid" id="stArts">
            <article class="product-card st-art" data-c="Cumplimiento">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2026/06/Reduccion-del-error-humano-Reemplazando-los-registros-manuales-con-monitoreo-automatizado-scaled.jpg" alt="Reducción del error humano: reemplazando los registros manuales" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Cumplimiento</span>
                    <span class="tag-badge">Jun 2026</span>
                </div>
                <h3>Reducción del error humano: reemplazando los registros manuales</h3>
                <p>Elimina fallas de captura manual y mejora la integridad de los datos en entornos regulados.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/reduccion-del-error-humano-reemplazando-los-registros-manuales-con-monitoreo-automatizado/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Mapeo y validación">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2026/06/%C2%BFQue-es-el-mapeo-de-temperatura-Una-guia-paso-a-paso-scaled.jpg" alt="¿Qué es el mapeo de temperatura? Una guía paso a paso" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Mapeo y validación</span>
                    <span class="tag-badge">Jun 2026</span>
                </div>
                <h3>¿Qué es el mapeo de temperatura? Una guía paso a paso</h3>
                <p>Planifica, ejecuta y documenta un estudio de mapeo térmico para detectar puntos críticos.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/que-es-el-mapeo-de-temperatura-una-guia-paso-a-paso/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Alimentos">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2026/06/Monitoreo-del-Rendimiento-de-Congeladores-en-la-Fabricacion-de-Alimentos-Congelados-scaled.jpg" alt="Monitoreo del rendimiento de congeladores en alimentos congelados" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Alimentos</span>
                    <span class="tag-badge">Jun 2026</span>
                </div>
                <h3>Monitoreo del rendimiento de congeladores en alimentos congelados</h3>
                <p>Supervisa congeladores industriales de forma continua para reducir mermas y cuidar la cadena de frío.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/monitoreo-del-rendimiento-de-congeladores-en-la-fabricacion-de-alimentos-congelados/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Software y Cloud">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2025/04/Como-el-Software-de-MadgeTech-Simplifica-el-Analisis-de-Datos-para-Todas-las-Industrias-_1_-scaled.webp" alt="Cómo el software de MadgeTech simplifica el análisis de datos para todas las industrias" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Software y Cloud</span>
                    <span class="tag-badge">Abr 2025</span>
                </div>
                <h3>Cómo el software de MadgeTech simplifica el análisis de datos para todas las industrias</h3>
                <p>Análisis gráfico, alarmas configurables y reportes listos para auditoría en cada sector.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/como-el-software-de-madgetech-simplifica-el-analisis-de-datos-para-todas-las-industrias/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Alimentos">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2025/04/Aprovechando-los-registradores-de-datos-para-una-monitorizacion-eficiente-de-la-refrigeracion-en-la--scaled.webp" alt="Aprovechando los registradores de datos para monitorear la refrigeración en la industria alimentaria" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Alimentos</span>
                    <span class="tag-badge">Abr 2025</span>
                </div>
                <h3>Aprovechando los registradores de datos para monitorear la refrigeración en la industria alimentaria</h3>
                <p>Refrigeración eficiente y protección sanitaria con registro continuo automatizado.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/aprovechando-los-registradores-de-datos-para-una-monitorizacion-eficiente-de-la-refrigeracion-en-la-industria-alimentaria/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Choque y vibración">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2025/03/Como-Utilizar-Registradores-de-Impacto-para-Optimizar-la-Durabilidad-del-Empaque.png" alt="Cómo utilizar registradores de impacto para optimizar el empaque y su durabilidad" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Choque y vibración</span>
                    <span class="tag-badge">Mar 2025</span>
                </div>
                <h3>Cómo utilizar registradores de impacto para optimizar el empaque y su durabilidad</h3>
                <p>Aprovecha datos triaxiales de choque y vibración para validar y mejorar tus empaques.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/como-utilizar-registradores-de-datos-de-impacto-para-optimizar-el-empaque-y-su-durabilidad/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Aplicaciones">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2025/03/Aplicaciones-Reales-de-los-Registradores-de-Datos-MadgeTech-en-Diversas-Industrias.png" alt="Aplicaciones reales de los registradores de datos MadgeTech en diversas industrias" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Aplicaciones</span>
                    <span class="tag-badge">Mar 2025</span>
                </div>
                <h3>Aplicaciones reales de los registradores de datos MadgeTech en diversas industrias</h3>
                <p>Casos prácticos de implementación de data loggers en sectores clave de la industria.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/aplicaciones-reales-de-los-registradores-de-datos-madgetech/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Presión">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2021/05/La-diferencia-entre-presi%C3%B3n-manom%C3%A9trica-y-absoluta.png" alt="Diferencia entre presión manométrica y absoluta" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Presión</span>
                    <span class="tag-badge">Dic 2024</span>
                </div>
                <h3>Diferencia entre presión manométrica y absoluta</h3>
                <p>Entiende cuándo medir presión relativa o absoluta para seleccionar el sensor correcto.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/diferencia-presion-manometrica-absoluta/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Choque y vibración">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2024/03/Comprendiendo-el-Impacto-de-los-Golpes-y-Vibraciones-en-Entornos-Industriales-scaled.png" alt="Comprendiendo el impacto de los golpes y vibraciones en entornos industriales" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Choque y vibración</span>
                    <span class="tag-badge">Mar 2024</span>
                </div>
                <h3>Comprendiendo el impacto de los golpes y vibraciones en entornos industriales</h3>
                <p>Cómo afectan golpes y vibraciones a equipos y mercancía, y cómo registrarlos con precisión.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/comprendiendo-el-impacto-de-los-golpes-y-vibraciones-en-entornos-industriales/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Alimentos">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2024/02/Garantizando-la-vida-util-de-los-productos-alimenticios_-Registro-de-datos-para-el-embalaje-scaled.png" alt="Garantizando la vida útil de los alimentos: registro de datos para el embalaje" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Alimentos</span>
                    <span class="tag-badge">Feb 2024</span>
                </div>
                <h3>Garantizando la vida útil de los alimentos: registro de datos para el embalaje</h3>
                <p>Registro continuo de temperatura y humedad para proteger la vida útil desde el empaque.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/garantizando-la-vida-util-de-los-productos-alimenticios-registro-de-datos-para-el-embalaje/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Alimentos">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2023/12/control-termico-de-alimentos-1.png" alt="Control total en procesos térmicos de alimentos" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Alimentos</span>
                    <span class="tag-badge">Dic 2023</span>
                </div>
                <h3>Control total en procesos térmicos de alimentos</h3>
                <p>Controla tiempos y temperaturas críticas en cocción, pasteurización y enfriamiento.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/control-total-en-procesos-termicos-de-alimentos/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Cadena de frío">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2023/11/Cadena-de-Frio-Descubre-como-maximizar-el-uso-de-los-Data-Logger-%E2%80%94-1.jpg" alt="Cadena de frío: cómo maximizar el uso de los data logger" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Cadena de frío</span>
                    <span class="tag-badge">Nov 2023</span>
                </div>
                <h3>Cadena de frío: cómo maximizar el uso de los data logger</h3>
                <p>Buenas prácticas para monitorear y asegurar la integridad térmica en toda la cadena de frío.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/datalogger/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Guías de selección">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2023/07/Que-es-un-registrador-de-datos-y-como-elegir-el-adecuado.png" alt="Qué es un registrador de datos y cómo elegir el adecuado" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Guías de selección</span>
                    <span class="tag-badge">Jul 2023</span>
                </div>
                <h3>Qué es un registrador de datos y cómo elegir el adecuado</h3>
                <p>Criterios técnicos esenciales para seleccionar el data logger ideal según tu aplicación.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/que-es-un-registrador-de-datos-y-como-elegir-el-adecuado/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Guías de selección">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2023/01/BANNER-54.png" alt="Las 3 razones principales para digitalizarse" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Guías de selección</span>
                    <span class="tag-badge">Ene 2023</span>
                </div>
                <h3>Las 3 razones principales para digitalizarse</h3>
                <p>Por qué migrar del registro en papel a soluciones digitales automatizadas.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/las-3-razones-principales-para-digitalizarse/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Choque y vibración">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2022/12/bbnn-24.png" alt="Todas las aplicaciones donde podrías necesitar UltraShock" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Choque y vibración</span>
                    <span class="tag-badge">Dic 2022</span>
                </div>
                <h3>Todas las aplicaciones donde podrías necesitar UltraShock</h3>
                <p>Usos y ventajas del registrador triaxial de impacto, temperatura, humedad y presión UltraShock.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/todas-las-aplicaciones-donde-podrias-necesitar-ultrashock/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Guías de selección">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2022/06/BANNER-61.png" alt="Conoce nuestro registrador de temperatura con una duración de 10 años" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Guías de selección</span>
                    <span class="tag-badge">Jun 2022</span>
                </div>
                <h3>Conoce nuestro registrador de temperatura con una duración de 10 años</h3>
                <p>Características y beneficios de un data logger diseñado para operación prolongada.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/conoce-nuestro-registrador-de-temperatura-con-una-duracion-de-10-anos/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Guías de selección">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2022/06/Sensores-de-temperatura-Logicbus.jpg" alt="Sensores de temperatura: cómo elegir entre termopares, RTD y termistores" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Guías de selección</span>
                    <span class="tag-badge">Jun 2022</span>
                </div>
                <h3>Sensores de temperatura: cómo elegir entre termopares, RTD y termistores</h3>
                <p>Comparativa técnica de rango, exactitud y tiempo de respuesta de los tres tipos de sensor.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/sensores-temperatura-como-elegir-termopares-rtd-termistores/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Mapeo y validación">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2022/03/BANNER-38.png" alt="Estudios de temperatura: ¿qué es la validación de temperatura?" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Mapeo y validación</span>
                    <span class="tag-badge">Mar 2022</span>
                </div>
                <h3>Estudios de temperatura: ¿qué es la validación de temperatura?</h3>
                <p>Fundamentos y etapas clave para ejecutar una validación térmica confiable.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/que-es-la-validacion-temperatura/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Mapeo y validación">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2022/02/BANNER-73.png" alt="Servicios de mapeo y validación" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Mapeo y validación</span>
                    <span class="tag-badge">Feb 2022</span>
                </div>
                <h3>Servicios de mapeo y validación</h3>
                <p>Qué incluye un estudio profesional de mapeo y validación para cámaras y almacenes.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/servicios-de-mapeo-y-validacion/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Mapeo y validación">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2022/01/BANNER-69-1024x512.png" alt="¿Qué es el perfilado térmico?" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Mapeo y validación</span>
                    <span class="tag-badge">Ene 2022</span>
                </div>
                <h3>¿Qué es el perfilado térmico?</h3>
                <p>Cómo registrar y analizar el perfil de temperatura a lo largo de un proceso industrial.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/que-es-el-perfilado-termico/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Farmacéutico y médico">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2021/12/Portada-Blog-1.jpg" alt="Registradores de datos para autoclaves" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Farmacéutico y médico</span>
                    <span class="tag-badge">Dic 2021</span>
                </div>
                <h3>Registradores de datos para autoclaves</h3>
                <p>Validación de ciclos de esterilización por vapor con data loggers sumergibles de alta temperatura.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/registradores-de-datos-para-autoclaves/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Presión">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2021/04/PR1000IS-blog.jpg" alt="MadgeTech agiliza el monitoreo de presión y temperatura en ubicaciones peligrosas" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Presión</span>
                    <span class="tag-badge">Abr 2021</span>
                </div>
                <h3>MadgeTech agiliza el monitoreo de presión y temperatura en ubicaciones peligrosas</h3>
                <p>Registro intrínsecamente seguro en áreas clasificadas con la serie PR1000IS.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/agiliza-monitoreo-presion-temperatura-en-ubicaciones-peligrosas/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Software y Cloud">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2021/03/MadgeTech-Cloud.png" alt="MadgeTech Cloud ofrece configuración, conveniencia y cumplimiento" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Software y Cloud</span>
                    <span class="tag-badge">Mar 2021</span>
                </div>
                <h3>MadgeTech Cloud ofrece configuración, conveniencia y cumplimiento</h3>
                <p>Servicios en la nube para visualizar tus registradores y recibir alertas 24/7.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/madgetech-cloud/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Cumplimiento">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2021/03/MadgeTech-Cloud.png" alt="Registradores de datos sin papel" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Cumplimiento</span>
                    <span class="tag-badge">Mar 2021</span>
                </div>
                <h3>Registradores de datos sin papel</h3>
                <p>Ventajas de pasar de bitácoras impresas al registro electrónico seguro y auditable.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/registradores-de-datos-sin-papel/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Guías de selección">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2020/04/BANNER-30-scaled.png" alt="Cómo los registradores de datos te permiten ahorrar dinero" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Guías de selección</span>
                    <span class="tag-badge">Abr 2020</span>
                </div>
                <h3>Cómo los registradores de datos te permiten ahorrar dinero</h3>
                <p>El retorno de inversión al prevenir pérdidas de producto y fallas de proceso con datos continuos.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/registradores-de-datos/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Cadena de frío">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2019/12/ads-1.jpg" alt="¡No permitas que tu cena de fin de año sea estropeada!" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Cadena de frío</span>
                    <span class="tag-badge">Dic 2019</span>
                </div>
                <h3>¡No permitas que tu cena de fin de año sea estropeada!</h3>
                <p>Cómo proteger la calidad e inocuidad de los alimentos con registro preciso de temperatura.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/cena-estropeada-2019/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Alimentos">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2019/11/PORTADA.jpg" alt="¿Cómo los dataloggers desempeñan un papel importante en la creación de vino?" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Alimentos</span>
                    <span class="tag-badge">Nov 2019</span>
                </div>
                <h3>¿Cómo los dataloggers desempeñan un papel importante en la creación de vino?</h3>
                <p>El papel del monitoreo de temperatura en la fermentación y guarda vitivinícola.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/registrador-datos-madgetech/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>

            <article class="product-card st-art" data-c="Guías de selección">
                <div class="product-img-box cover">
                    <span>Imagen del artículo</span>
                    <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2019/10/Madgetech-blog2.jpg" alt="¿Necesitas medir, monitorear o registrar datos de temperatura o humedad?" width="380" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                </div>
                <div class="tags-container">
                    <span class="area-badge">Guías de selección</span>
                    <span class="tag-badge">Oct 2019</span>
                </div>
                <h3>¿Necesitas medir, monitorear o registrar datos de temperatura o humedad?</h3>
                <p>Guía inicial para elegir e implementar un sistema de registro de temperatura o humedad.</p>
                <a class="btn-circle btn-full mt-auto" href="https://www.logicbus.com.mx/blog/necesitas-medir-monitorear-o-registrar-datos-de-temperatura-o-humedad/" target="_blank" rel="noopener noreferrer">Leer artículo</a>
            </article>
        </div>

        <nav class="st-pager" id="stPager" aria-label="Paginación de artículos"></nav>

        <div class="text-center mt-4">
            <a class="btn-pill-solid" href="https://www.logicbus.com.mx/blog/" target="_blank" rel="noopener noreferrer">Ver todos los artículos del blog</a>
        </div>
    </section>

    <!-- Cómo Funciona un Sistema MadgeTech -->
    <section class="my-5 py-3">
        <div class="container text-center" id="funcionamiento">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">Cómo funciona un sistema MadgeTech</h2>
            <p class="st-sub">Del registrador al reporte de auditoría en cuatro pasos.</p>
        </div>

        <div class="st-pipe">
            <article class="st-stg">
                <div class="num">1</div>
                <div class="st-art2 a1">
                    <div class="m">
                        <div class="c"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 14.8V4a2 2 0 0 0-4 0v10.8a4 4 0 1 0 4 0z"/><path d="M12 8v8"/></svg></div>
                        <small>Temp.</small>
                    </div>
                    <div class="m">
                        <div class="c"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z"/><path d="M9 14a3 3 0 0 0 3 3"/></svg></div>
                        <small>Humedad</small>
                    </div>
                    <div class="m">
                        <div class="c"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M4 18a8 8 0 1 1 16 0"/><path class="needle" d="M12 18l4-6"/><circle cx="12" cy="18" r="1"/></svg></div>
                        <small>Presión</small>
                    </div>
                    <div class="m">
                        <div class="c"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12h4l3-8 4 16 3-8h6"/></svg></div>
                        <small>Choque</small>
                    </div>
                </div>
                <h3>Registrador</h3>
                <p>Elige el modelo según lo que necesitas medir y dónde lo vas a instalar.</p>
                <div class="st-th">
                    <figure><span><img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/LynxPro.jpg" alt="LynxPro" width="40" height="40" onerror="this.parentNode.setAttribute('data-miss','1')"></span></figure>
                    <figure><span><img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Serie-HiTemp140.jpg" alt="HiTemp140" width="40" height="40" onerror="this.parentNode.setAttribute('data-miss','1')"></span></figure>
                    <figure><span><img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/UltraShock-y-Shock300.jpg" alt="UltraShock" width="40" height="40" onerror="this.parentNode.setAttribute('data-miss','1')"></span></figure>
                    <figure><span><img loading="lazy" src="https://www.logicbus.com.mx/images/madgetech/Temperatura-por-radiofrecuencia.jpg" alt="RFTemp2000A" width="40" height="40" onerror="this.parentNode.setAttribute('data-miss','1')"></span></figure>
                </div>
            </article>

            <div class="st-va st-vb" aria-hidden="true"><i></i><u></u></div>

            <article class="st-stg">
                <div class="num">2</div>
                <div class="st-art2 a2">
                    <div class="m">
                        <div class="c"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v14M12 17a2.5 2.5 0 1 0 .01 0M12 9l4 2v3M12 13l-4-2V8"/><circle cx="16" cy="15" r="1.2"/><rect x="6.5" y="6" width="3" height="3"/></svg></div>
                        <small>USB</small>
                    </div>
                    <div class="m">
                        <div class="c"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 7l10 10-5 5V2l5 5L7 17"/></svg></div>
                        <small>Bluetooth</small>
                    </div>
                    <div class="m">
                        <div class="c"><svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="2"/><path d="M8 8a6 6 0 0 0 0 8M16 8a6 6 0 0 1 0 8M5 5a10 10 0 0 0 0 14M19 5a10 10 0 0 1 0 14"/></svg></div>
                        <small>RF</small>
                    </div>
                    <div class="m">
                        <div class="c"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 9a15 15 0 0 1 20 0M5 13a10 10 0 0 1 14 0M8.5 16.5a5 5 0 0 1 7 0"/><circle cx="12" cy="20" r="1"/></svg></div>
                        <small>WiFi</small>
                    </div>
                </div>
                <h3>Conexión</h3>
                <p>Descarga los datos por la vía que mejor se adapte a tu instalación.</p>
                <div class="st-cp">
                    <span>Cable USB</span>
                    <span>Bluetooth con app</span>
                    <span>Radiofrecuencia</span>
                    <span>WiFi</span>
                </div>
            </article>

            <div class="st-va st-vb" aria-hidden="true"><i></i><u></u></div>

            <article class="st-stg">
                <div class="num">3</div>
                <div class="st-art2 a3">
                    <svg viewBox="0 0 200 120" role="img" aria-label="Gráfica de monitoreo en software y nube MadgeTech">
                        <rect x="30" y="14" width="140" height="88" rx="8" fill="#fff" stroke="#22527A" stroke-width="3"/>
                        <path d="M20 108h160" stroke="#22527A" stroke-width="3" stroke-linecap="round"/>
                        <path d="M44 40h112M44 62h112M44 84h112" stroke="#e3eaf1" stroke-width="1.5"/>
                        <path d="M44 52h112" stroke="#d64545" stroke-width="1.5" stroke-dasharray="4 3"/>
                        <path class="ln" d="M44 86L70 70 92 78 116 46 138 58 156 38" fill="none" stroke="#ff7e00" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                        <g transform="translate(138 -4) scale(1.6)" fill="#fff" stroke="#22527A" stroke-width="1.3"><path d="M7 18a4 4 0 0 1-.5-7.97A6 6 0 0 1 18 9a4.5 4.5 0 0 1-.5 9z"/></g>
                    </svg>
                </div>
                <h3>Software y Cloud</h3>
                <p>Visualiza curvas, define límites y recibe alarmas en cuanto algo sale de rango.</p>
                <div class="st-cp">
                    <span>MadgeTech 4 Standard</span>
                    <span>MadgeTech 4 Secure</span>
                    <span>Cloud Services</span>
                    <span>MadgeTech App</span>
                </div>
            </article>

            <div class="st-va st-vb" aria-hidden="true"><i></i><u></u></div>

            <article class="st-stg">
                <div class="num">4</div>
                <div class="st-art2 a4">
                    <svg viewBox="0 0 200 120" role="img" aria-label="Generación de reporte PDF con pista de auditoría">
                        <rect x="62" y="8" width="76" height="104" rx="6" fill="#fff" stroke="#22527A" stroke-width="3"/>
                        <path d="M74 28h52M74 40h52M74 52h34" stroke="#c9d5df" stroke-width="3" stroke-linecap="round"/>
                        <path d="M74 66h52v26H74z" fill="#eef3f8"/>
                        <path class="ln" d="M78 86L90 78 102 82 114 70 122 74" fill="none" stroke="#ff7e00" stroke-width="2.5" stroke-linecap="round"/>
                        <circle cx="138" cy="96" r="17" fill="#ff7e00"/>
                        <path class="tk" d="M129 96l6 6 11-12" fill="none" stroke="#fff" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3>Reporte</h3>
                <p>Genera reportes listos para auditoría y análisis de tus datos.</p>
                <div class="st-cp">
                    <span>Reporte en PDF</span>
                    <span>Pista de auditoría</span>
                    <span>Análisis de datos</span>
                </div>
            </article>
        </div>
    </section>

    <!-- Contacto -->
    <section class="section-blue text-center py-5 mt-5 st-contact-section" id="contacto">
        <div class="container mb-5">
            <h2 class="title text-white mb-3 text-uppercase">¿Necesitas asesoría técnica especializada?</h2>
            <p class="paragraph text-white text-max-800 mx-auto st-contact-lead">
                Nuestros ingenieros están listos para ayudarte a elegir el sistema de registro de datos MadgeTech perfecto para tu aplicación.
            </p>
            <div class="d-flex justify-content-center flex-wrap mt-4 gap-15">
                <a href="https://tienda.logicbus.com.mx/MadgeTech_bymfg_15-0-1.html" target="_blank" rel="noopener noreferrer" class="btn-pill-solid">Ver catálogo en tienda</a>
                <a href="https://www.logicbus.com.mx/documentos?clave=&tagArray%5B%5D=madgetech" target="_blank" rel="noopener noreferrer" class="btn-pill-outline">Documentación oficial</a>
            </div>
        </div>

        <div class="container">
            <div class="card shadow-lg border-0 st-contact-card">
                <iframe loading="lazy" title="Atención a clientes Logicbus - Cotizar MadgeTech" src="https://tienda.logicbus.mx/atencion-a-clientes" allowfullscreen class="st-contact-iframe"></iframe>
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

    <!-- Scripts Interactivos de la Página -->
    <script>
        (function () {
            'use strict';

            /* ==========================================
1. FILTRADO DE LÍNEA DE PRODUCTOS
               ========================================== */
            var tech = 'todos';
            var mag = 'todos';
            var magLabel = '';
            var prodCards = Array.prototype.slice.call(document.querySelectorAll('#stProds .product-card'));
            var magLinks = Array.prototype.slice.call(document.querySelectorAll('#stMagNav a'));
            var techBtns = Array.prototype.slice.call(document.querySelectorAll('#stTech .st-chip'));
            var magState = document.getElementById('stMagState');
            var magClear = document.getElementById('stMagClear');
            var emptyBox = document.getElementById('stProdsEmpty');
            var resetBtn = document.getElementById('stProdsReset');

            function renderProds() {
                var visible = 0;

                prodCards.forEach(function (card) {
                    var show = (tech === 'todos' || card.dataset.tech === tech) && (mag === 'todos' || card.dataset.mag === mag);
                    card.style.display = show ? '' : 'none';
                    if (show) visible++;
                });

                magLinks.forEach(function (link) {
                    link.classList.toggle('active', link.dataset.mag === mag);
                });

                if (magState && magClear) {
                    if (mag === 'todos') {
                        magState.style.display = 'none';
                    } else {
                        magClear.textContent = 'Mostrando: ' + magLabel + ' · quitar filtro ×';
                        magState.style.display = 'flex';
                    }
                }

                if (emptyBox) {
                    emptyBox.style.display = visible === 0 ? 'block' : 'none';
                }
            }

            magLinks.forEach(function (link) {
                link.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (mag === link.dataset.mag) {
                        mag = 'todos';
                        magLabel = '';
                    } else {
                        mag = link.dataset.mag;
                        magLabel = link.dataset.label || link.dataset.mag;
                        var techBar = document.getElementById('stTech');
                        if (techBar) {
                            techBar.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                        }
                    }
                    renderProds();
                });
            });

            techBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    tech = btn.dataset.t;
                    techBtns.forEach(function (item) {
                        item.classList.toggle('on', item === btn);
                    });
                    renderProds();
                });
            });

            if (magClear) {
                magClear.addEventListener('click', function () {
                    mag = 'todos';
                    magLabel = '';
                    renderProds();
                });
            }

            if (resetBtn) {
                resetBtn.addEventListener('click', function () {
                    mag = 'todos';
                    magLabel = '';
                    tech = 'todos';
                    techBtns.forEach(function (item) {
                        item.classList.toggle('on', item.dataset.t === 'todos');
                    });
                    renderProds();
                });
            }

            /* ==========================================
2. PESTAÑAS DE APLICACIONES POR INDUSTRIA
               ========================================== */
            var appBtns = Array.prototype.slice.call(document.querySelectorAll('#stApps .st-chip'));
            var appPanels = Array.prototype.slice.call(document.querySelectorAll('.st-app'));

            appBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var target = 'app-' + btn.dataset.a;
                    appBtns.forEach(function (item) {
                        var active = item === btn;
                        item.classList.toggle('on', active);
                        item.setAttribute('aria-selected', active ? 'true' : 'false');
                    });
                    appPanels.forEach(function (panel) {
                        panel.classList.toggle('on', panel.id === target);
                    });
                });
            });

            /* ==========================================
3. FILTRADO Y PAGINACIÓN DEL BLOG
               ========================================== */
            var cat = 'Todos';
            var page = 1;
            var per = 6;
            var allArts = Array.prototype.slice.call(document.querySelectorAll('#stArts .st-art'));
            var knBtns = Array.prototype.slice.call(document.querySelectorAll('#stKn .st-chip'));
            var pager = document.getElementById('stPager');

            function renderArts(scrollTop) {
                var filtered = allArts.filter(function (card) {
                    return cat === 'Todos' || card.dataset.c === cat;
                });

                allArts.forEach(function (card) {
                    card.style.display = 'none';
                });

                var pages = Math.max(1, Math.ceil(filtered.length / per));
                if (page > pages) page = 1;

                filtered.forEach(function (card, index) {
                    if (index >= (page - 1) * per && index < page * per) {
                        card.style.display = '';
                    }
                });

                if (pager) {
                    pager.innerHTML = '';
                    if (pages > 1) {
                        for (var i = 1; i <= pages; i++) {
                            (function (num) {
                                var btn = document.createElement('button');
                                btn.type = 'button';
                                btn.textContent = num;
                                btn.setAttribute('aria-label', 'Ir a página ' + num);
                                if (num === page) {
                                    btn.className = 'on';
                                    btn.setAttribute('aria-current', 'page');
                                }
                                btn.addEventListener('click', function () {
                                    page = num;
                                    renderArts(true);
                                });
                                pager.appendChild(btn);
                            })(i);
                        }
                    }
                }

                if (scrollTop) {
                    var artSec = document.getElementById('articulos');
                    if (artSec) {
                        artSec.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }
            }

            knBtns.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    cat = btn.dataset.k;
                    page = 1;
                    knBtns.forEach(function (item) {
                        item.classList.toggle('on', item === btn);
                    });
                    renderArts(false);
                });
            });

            renderArts(false);
        })();
    </script>

    <?php echo isset($var_footer) ? $var_footer : ''; ?>
</body>
</html>