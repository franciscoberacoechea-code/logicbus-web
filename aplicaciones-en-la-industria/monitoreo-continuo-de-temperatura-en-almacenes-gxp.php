<?php
require("../admin/config.php");
if (file_exists("../libreria/libreria.php")) {
    include_once("../libreria/libreria.php");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Monitoreo continuo de temperatura en almacenes GxP | Logicbus</title>
    <meta name="description" content="Monitoreo continuo de temperatura y humedad en almacenes GxP con sensores inalámbricos MadgeTech, MadgeTech Cloud validado y alertas por correo o SMS en tiempo real.">
    <meta name="keywords" content="monitoreo de temperatura almacenes GxP, cadena de frio farmaceutica, sensores inalambricos temperatura humedad, MadgeTech RFRHTemp2000A, RFC1000 Cloud Relay, MadgeTech Cloud, Panel PC acero inoxidable 316, PPC-Z217RW-B62A1, Arestech, buenas practicas de almacenamiento, monitoreo camaras frias 2 a 8 grados, Logicbus">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.logicbus.com.mx/aplicaciones-en-la-industria/monitoreo-continuo-de-temperatura-en-almacenes-gxp">

    <!-- Open Graph / Social -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Monitoreo continuo de temperatura en almacenes GxP | Logicbus">
    <meta property="og:description" content="Monitoreo continuo de temperatura y humedad en almacenes GxP con sensores inalámbricos MadgeTech, MadgeTech Cloud validado y alertas por correo o SMS en tiempo real.">
    <meta property="og:url" content="https://www.logicbus.com.mx/aplicaciones-en-la-industria/monitoreo-continuo-de-temperatura-en-almacenes-gxp">
    <meta property="og:locale" content="es_MX">
    <meta property="og:image" content="https://tienda.logicbus.com.mx/assets/images/rfrhtemp2000a.jpg">

    <!-- Schema.org JSON-LD -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "BreadcrumbList",
        "itemListElement": [
            {
                "@type": "ListItem",
                "position": 1,
                "name": "Inicio",
                "item": "https://www.logicbus.com.mx/"
            },
            {
                "@type": "ListItem",
                "position": 2,
                "name": "Aplicaciones en la Industria",
                "item": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/"
            },
            {
                "@type": "ListItem",
                "position": 3,
                "name": "Monitoreo continuo de temperatura en almacenes GxP",
                "item": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/monitoreo-continuo-de-temperatura-en-almacenes-gxp"
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "HowTo",
        "name": "Cómo funciona el monitoreo continuo de temperatura en almacenes GxP",
        "step": [
            {
                "@type": "HowToStep",
                "position": 1,
                "name": "Monitoreo con RFRHTemp2000A",
                "text": "Se instalan registradores inalámbricos MadgeTech RFRHTemp2000A en las zonas críticas del almacén. Miden temperatura y humedad con alta precisión y transmiten los datos en tiempo real al RFC1000 Cloud Relay, que funge como puente hacia la nube."
            },
            {
                "@type": "HowToStep",
                "position": 2,
                "name": "Registro validado en MadgeTech Cloud",
                "text": "Los datos se almacenan automáticamente en MadgeTech Cloud, una plataforma validada para entornos GxP que permite el acceso remoto y la trazabilidad completa."
            },
            {
                "@type": "HowToStep",
                "position": 3,
                "name": "Alertas automáticas ante desviaciones",
                "text": "Cuando las lecturas exceden los umbrales definidos, por ejemplo entre 2 °C y 8 °C en refrigeración, el sistema envía alertas por correo electrónico o SMS a los responsables."
            },
            {
                "@type": "HowToStep",
                "position": 4,
                "name": "Visualización local con Panel PC",
                "text": "La PC industrial PPC-Z217RW-B62A1 en acero inoxidable 316 se usa como estación de monitoreo local. Con un navegador, el personal ve datos en tiempo real, genera reportes y consulta gráficos históricos o mapas térmicos."
            },
            {
                "@type": "HowToStep",
                "position": 5,
                "name": "Almacenamiento en la nube",
                "text": "Toda la información está respaldada en servidores seguros en la nube."
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "FAQPage",
        "mainEntity": [
            {
                "@type": "Question",
                "name": "¿Qué significa GxP?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "GxP significa Good x Practice, es decir, buenas prácticas regulatorias. Aplica a almacenes y procesos farmacéuticos, biotecnológicos y alimentarios donde se debe controlar el ambiente para mantener la integridad del producto."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué temperatura se monitorea en refrigeración?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Un ejemplo típico es el rango de 2 °C a 8 °C. Los umbrales son configurables y, cuando una lectura los excede, el sistema envía alertas por correo o SMS."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué mide el registrador RFRHTemp2000A?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Temperatura de -20 a 60 °C y humedad de 0 a 95 %, con pantalla LCD de dos vías, y transmite los datos de forma inalámbrica."
                }
            },
            {
                "@type": "Question",
                "name": "¿Necesito cablear los sensores?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "No. Los registradores se comunican de forma inalámbrica con el RFC1000 Cloud Relay, por lo que puedes agregar sensores o áreas sin cableado adicional."
                }
            },
            {
                "@type": "Question",
                "name": "¿Dónde se guardan los datos?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "En MadgeTech Cloud, una plataforma validada para entornos GxP con acceso remoto y trazabilidad completa, respaldada en servidores seguros."
                }
            },
            {
                "@type": "Question",
                "name": "¿Puedo ver los datos en sitio?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Sí. El Panel PC industrial de acero inoxidable se usa como estación local para ver datos en tiempo real, generar reportes y consultar gráficos históricos o mapas térmicos."
                }
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "Monitoreo continuo de temperatura en almacenes GxP",
        "description": "Sensores inalámbricos MadgeTech, MadgeTech Cloud y Panel PC para monitoreo de temperatura en almacenes regulados GxP.",
        "mainEntityOfPage": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/monitoreo-continuo-de-temperatura-en-almacenes-gxp",
        "publisher": {
            "@type": "Organization",
            "name": "Logicbus",
            "url": "https://www.logicbus.com.mx/"
        }
    }
    </script>

    <!-- Hojas de Estilo Globales (RESPETAR ESTE ORDEN EXACTO) -->
    <?php echo isset($favicon) ? $favicon : ''; ?>
    <?php echo isset($boostrap_css) ? $boostrap_css : '<link href="../libreria/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">'; ?>
    <?php echo isset($own_file_css) ? $own_file_css : '<link rel="stylesheet" type="text/css" href="../libreria/estilos.css">'; ?>
    <?php echo isset($subcategorias) ? $subcategorias : ''; ?>
    <?php echo isset($menu) ? $menu : ''; ?>
    <?php echo isset($estilos) ? $estilos : '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">'; ?>
    <?php echo isset($footer_css) ? $footer_css : ''; ?>
    <?php echo isset($flickity_css) ? $flickity_css : ''; ?>

    <!-- Plantilla Global de Marcas y Soluciones (SIEMPRE debajo de $estilos y $footer_css) -->
    <link rel="stylesheet" href="../libreria/plantilla-marcas.css?v=<?php echo file_exists('../libreria/plantilla-marcas.css') ? filemtime('../libreria/plantilla-marcas.css') : '1'; ?>">

    <!-- Estilos exclusivos del diagrama SVG interactivo de almacén GxP y simulador térmico -->
    <style>
        .gx-wrap {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 4px 22px rgba(20, 40, 60, 0.1);
            padding: 20px;
        }
        .gx-canvas {
            position: relative;
            aspect-ratio: 1000 / 560;
            width: 100%;
        }
        .gx-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }
        .gx-z {
            font: 800 11px 'Segoe UI', Arial, sans-serif;
            letter-spacing: 0.14em;
            fill: #6b7c8d;
        }
        .gx-lines path {
            transition: opacity 0.3s ease;
        }
        .gx-al,
        .gx-ad {
            opacity: 0;
        }
        .gx-alarm .gx-al,
        .gx-alarm .gx-ad {
            opacity: 1;
        }
        .gx-alarm .gx-lines path:not(.gx-al) {
            filter: drop-shadow(0 0 4px rgba(229, 56, 59, 0.6));
        }
        .gx-d {
            fill: #ffffff;
            stroke: rgba(0, 0, 0, 0.25);
            stroke-width: 1;
        }
        .gx-alarm .gx-d:not(.gx-ad) {
            fill: #ffd6d6;
        }
        .gx-n {
            all: unset;
            box-sizing: border-box;
            cursor: pointer;
            position: absolute;
            left: calc(var(--x) * 1%);
            top: calc(var(--y) * 1%);
            transform: translate(-50%, -50%);
            width: 17%;
            min-width: 112px;
            text-align: center;
            background: rgba(255, 255, 255, 0.96);
            border: 2px solid #dfe8f1;
            border-radius: 16px;
            padding: 8px 6px;
            box-shadow: 0 3px 12px rgba(20, 40, 60, 0.12);
            transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
            z-index: 2;
        }
        .gxn-s { --x: 74; --y: 27; }
        .gxn-r { --x: 74; --y: 78; }
        .gxn-t { --x: 52; --y: 78; }
        .gxn-c { --x: 30; --y: 78; }
        .gxn-p { --x: 30; --y: 27; }
        .gxn-a { --x: 8; --y: 78; }
        .gx-n:hover {
            transform: translate(-50%, -50%) scale(1.04);
            border-color: #9fb8cf;
        }
        .gx-n:focus-visible {
            outline: 3px solid var(--lb-primary, #22527A);
            outline-offset: 2px;
        }
        .gx-n.on {
            border-color: var(--lb-accent, #ff7e00);
            box-shadow: 0 6px 22px rgba(255, 126, 0, 0.35);
        }
        .gx-m {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 64px;
            position: relative;
        }
        .gx-m img {
            max-width: 100%;
            max-height: 64px;
            object-fit: contain;
        }
        .gx-m img[data-miss] {
            display: none;
        }
        .gx-m svg {
            width: 56px;
            height: 56px;
        }
        .gx-n b {
            display: block;
            color: var(--lb-primary, #22527A);
            font-size: 0.86rem;
            line-height: 1.15;
            margin-top: 4px;
        }
        .gx-n small {
            display: block;
            color: #6b7c8d;
            font-size: 0.72rem;
            line-height: 1.25;
        }
        .gx-lcd {
            position: absolute;
            right: 0;
            bottom: 0;
            background: #0f2a1d;
            color: #7dffb2;
            font: 700 0.7rem/1 monospace;
            padding: 3px 5px;
            border-radius: 5px;
        }
        .gx-alarm .gxn-s {
            border-color: var(--lb-accent, #ff7e00);
            animation: gxBlink 0.9s infinite;
        }
        .gx-alarm .gx-lcd {
            background: #4a0d10;
            color: #ff8d8f;
        }
        .gx-alarm .gxn-a {
            border-color: #e5383b;
            animation: gxBlink 0.9s infinite;
        }
        @keyframes gxBlink {
            50% {
                box-shadow: 0 0 0 10px rgba(229, 56, 59, 0.18);
            }
        }
        .gx-cn {
            display: none;
        }
        .gx-leg {
            display: flex;
            flex-wrap: wrap;
            gap: 18px;
            justify-content: center;
            margin: 14px 0 4px;
            font-size: 0.88rem;
            color: #42505e;
            font-weight: 600;
        }
        .gx-leg-bar {
            display: inline-block;
            width: 34px;
            height: 6px;
            border-radius: 3px;
            vertical-align: middle;
            margin-right: 6px;
        }
        .gx-leg-bar--w {
            background: #4fd8e8;
        }
        .gx-leg-bar--e {
            background: #1f78c1;
        }
        .gx-leg-bar--a {
            background: repeating-linear-gradient(90deg, #e5383b 0 4px, transparent 4px 8px);
        }
        .gx-detail {
            display: none;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 4px 22px rgba(20, 40, 60, 0.1);
            padding: 24px;
            border-left: 6px solid var(--lb-accent, #ff7e00);
            grid-template-columns: 1fr;
            gap: 24px;
            align-items: center;
        }
        .gx-detail--split {
            grid-template-columns: 1.4fr 1fr;
        }
        .gx-detail.on {
            display: grid;
            animation: gxFade 0.28s ease;
        }
        @keyframes gxFade {
            from {
                opacity: 0;
                transform: translateY(6px);
            }
            to {
                opacity: 1;
                transform: none;
            }
        }
        .gx-dt-step {
            display: block;
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--lb-accent, #ff7e00);
        }
        .gx-dt h3 {
            font-size: 1.45rem;
            font-weight: 800;
            color: var(--lb-primary, #22527A);
            margin: 4px 0 10px;
        }
        .gx-dt p {
            color: #42505e;
            line-height: 1.65;
            margin: 0 0 10px;
        }
        .gx-ex {
            background: #f1f6fb;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.9rem;
            margin-bottom: 0;
        }
        .gx-mini-label {
            font-size: 0.76rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #6b7c8d;
            margin: 0 0 8px;
        }
        .gx-mini-prod {
            display: block;
            background: #f6f9fc;
            border: 2px solid #e3eaf1;
            border-radius: 14px;
            padding: 12px;
            text-decoration: none !important;
            text-align: center;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }
        .gx-mini-prod:hover {
            border-color: var(--lb-accent, #ff7e00);
            transform: translateY(-2px);
        }
        .gx-mini-prod img {
            width: 100%;
            height: 96px;
            object-fit: contain;
            background: #ffffff;
            border-radius: 8px;
            margin-bottom: 8px;
        }
        .gx-mini-prod img[data-miss] {
            visibility: hidden;
        }
        .gx-mini-prod strong {
            display: block;
            color: var(--lb-primary, #22527A);
            font-size: 0.92rem;
            line-height: 1.2;
        }
        .gx-mini-prod small {
            display: block;
            color: #6b7c8d;
            font-size: 0.78rem;
            margin: 4px 0 6px;
        }
        .gx-mini-cta {
            color: var(--lb-accent, #ff7e00);
            font-weight: 700;
            font-size: 0.85rem;
        }
        .gx-sim {
            display: grid;
            grid-template-columns: 1fr 1.3fr;
            gap: 20px;
            margin-top: 22px;
            background: #f1f6fb;
            border-radius: 16px;
            padding: 20px;
        }
        .gx-sim h3 {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--lb-primary, #22527A);
            margin: 0 0 6px;
        }
        .gx-sim p {
            color: #42505e;
            font-size: 0.92rem;
            line-height: 1.5;
            margin: 0 0 12px;
        }
        .gx-sim input[type="range"] {
            width: 100%;
            accent-color: var(--lb-accent, #ff7e00);
            cursor: pointer;
        }
        .gx-val {
            font-size: 2rem;
            font-weight: 800;
            color: var(--lb-primary, #22527A);
        }
        .gx-val.bad {
            color: #e5383b;
        }
        .gx-st {
            display: inline-block;
            font-size: 0.8rem;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 999px;
            background: #d8f5e3;
            color: #126b3a;
            margin-left: 8px;
            vertical-align: middle;
        }
        .gx-st.bad {
            background: #ffdcdc;
            color: #a31419;
        }
        .gx-sim-chips {
            justify-content: flex-start;
            margin-top: 12px;
            margin-bottom: 0;
        }
        .gx-chart {
            background: #ffffff;
            border-radius: 12px;
            padding: 10px;
            border: 1px solid #dfe8f1;
        }
        .gx-chart svg {
            width: 100%;
            height: 150px;
            display: block;
        }
        .gx-chart small {
            display: block;
            color: #6b7c8d;
            font-size: 0.75rem;
            margin-top: 4px;
        }
        .gx-toast {
            display: none;
            margin-top: 12px;
            background: #ffdcdc;
            border-left: 5px solid #e5383b;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 0.88rem;
            color: #7a1014;
            font-weight: 600;
        }
        .gx-alarm .gx-toast {
            display: block;
        }
        @media (max-width: 980px) {
            .gx-detail--split {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 720px) {
            .gx-canvas {
                aspect-ratio: auto;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0;
            }
            .gx-svg {
                display: none;
            }
            .gx-n {
                position: static;
                transform: none;
                width: 100%;
                max-width: 340px;
                min-width: 0;
                display: flex;
                align-items: center;
                gap: 12px;
                text-align: left;
                padding: 10px 14px;
            }
            .gx-n:hover {
                transform: none;
            }
            .gx-m {
                flex: 0 0 72px;
                height: 56px;
            }
            .gx-n .gxt {
                flex: 1;
            }
            .gx-cn {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 6px;
                height: 44px;
                border-radius: 3px;
                position: relative;
                margin: 2px 0;
            }
            .gx-cn--w {
                background: repeating-linear-gradient(180deg, #4fd8e8 0 8px, #bff1f7 8px 14px);
                animation: gxVertFlow 1s linear infinite;
            }
            .gx-cn--e {
                background: repeating-linear-gradient(180deg, #1f78c1 0 8px, #7db4e0 8px 14px);
                animation: gxVertFlow 1s linear infinite;
            }
            @keyframes gxVertFlow {
                to {
                    background-position: 0 14px;
                }
            }
            .gx-cn em {
                position: absolute;
                left: 16px;
                font-style: normal;
                font-size: 0.72rem;
                font-weight: 700;
                color: #42505e;
                white-space: nowrap;
            }
            .gxn-a {
                order: 99;
                margin-top: 18px;
            }
            .gx-sim {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body onload="if (typeof menu_actual === 'function') menu_actual();">
    <?php echo isset($var_body) ? $var_body : ''; ?>
    <?php if (file_exists("../libreria/header.view.php")) require("../libreria/header.view.php"); ?>

    <!-- Breadcrumb -->
    <nav class="container mt-4 mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-transparent">
            <li class="breadcrumb-item"><a href="../" class="blue link-orange">Inicio</a></li>
            <li class="breadcrumb-item"><a href="./" class="blue link-orange">Aplicaciones en la Industria</a></li>
            <li class="breadcrumb-item active" aria-current="page">Monitoreo continuo de temperatura en almacenes GxP</li>
        </ol>
    </nav>

    <!-- Banner Hero -->
    <section class="banner-container mb-5 st-banner">
        <div class="st-banner-inner">
            <span class="st-eyebrow">APLICACIONES EN LA INDUSTRIA &middot; FARMACÉUTICA Y ALIMENTARIA</span>
            <h1 class="st-banner-title">Monitoreo continuo de temperatura en almacenes GxP</h1>
            <p class="st-banner-sub">
                Controla el ambiente de tus almacenes regulados con sensores inalámbricos de alta precisión, conectividad IoT y registro validado en la nube. Visualiza, registra y recibe alertas de cualquier desviación térmica en tiempo real, para proteger la integridad de tus productos.
            </p>
            <div class="d-flex flex-wrap gap-15">
                <a href="#diagrama" class="btn-pill-solid">Ver cómo funciona</a>
                <a href="#contacto" class="btn-pill-outline">Cotizar mi proyecto</a>
            </div>
        </div>
    </section>

    <main>
        <!-- Diagrama Interactivo y Simulador Térmico -->
        <section class="container mb-5" id="diagrama">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">ASÍ SE CONECTA TU ALMACÉN</h2>
            <p class="st-sub">
                Toca cualquier equipo para ver qué hace, o mueve la temperatura del simulador para ver cómo reacciona el sistema.
            </p>

            <div class="gx-wrap" id="gxW">
                <div class="gx-canvas" id="gxC">
                    <svg class="gx-svg" viewBox="0 0 1000 560" preserveAspectRatio="none" aria-hidden="true">
                        <defs>
                            <pattern id="gxsh" width="46" height="46" patternUnits="userSpaceOnUse">
                                <rect width="46" height="46" fill="none"></rect>
                                <rect x="2" y="2" width="42" height="18" rx="3" fill="#cfdbe6"></rect>
                                <rect x="2" y="26" width="42" height="18" rx="3" fill="#cfdbe6"></rect>
                            </pattern>
                        </defs>
                        <rect x="15" y="15" width="465" height="285" rx="22" fill="#f3f7fb" stroke="#d6e2ed" stroke-width="2"></rect>
                        <rect x="520" y="15" width="465" height="285" rx="22" fill="url(#gxsh)" stroke="#9fc3e6" stroke-width="2" opacity="0.55"></rect>
                        <rect x="15" y="330" width="970" height="215" rx="22" fill="#eef4fa" stroke="#d6e2ed" stroke-width="2" stroke-dasharray="8 8"></rect>
                        <text x="38" y="46" class="gx-z">ESTACIÓN DE MONITOREO LOCAL</text>
                        <text x="545" y="46" class="gx-z">ALMACÉN GxP &middot; ZONA CRÍTICA</text>
                        <text x="38" y="360" class="gx-z">RED E INTERNET</text>
                        <g class="gx-lines" fill="none" stroke-linecap="round">
                            <path id="gp1" d="M740 151V437" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp2" d="M740 437H520" stroke="#1f78c1" stroke-width="6"></path>
                            <path id="gp3" d="M520 437H300" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp4" d="M300 437V151" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp5" class="gx-al" d="M300 437H80" stroke="#e5383b" stroke-width="6" stroke-dasharray="3 12"></path>
                        </g>
                        <g class="gx-pk">
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="0s"><mpath href="#gp1"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.3s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.3s"><mpath href="#gp1"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.4s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="0.4s"><mpath href="#gp2"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.8s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="0.8s"><mpath href="#gp3"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="2.1s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="2.1s"><mpath href="#gp3"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.2s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.2s"><mpath href="#gp4"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="2.5s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="2.5s"><mpath href="#gp4"></mpath></animateMotion>
                            </circle>
                            <circle r="7" class="gx-d gx-ad">
                                <animateMotion dur="1.8s" repeatCount="indefinite"><mpath href="#gp5"></mpath></animateMotion>
                            </circle>
                        </g>
                    </svg>

                    <button type="button" class="gx-n gxn-s" data-n="s" aria-pressed="true">
                        <span class="gx-m">
                            <img src="https://tienda.logicbus.com.mx/assets/images/rfrhtemp2000a.jpg" alt="Registrador inalámbrico RFRHTemp2000A" width="64" height="64" onerror="this.setAttribute('data-miss','1')">
                            <span class="gx-lcd" id="gxLcd">5.0 &deg;C</span>
                        </span>
                        <span class="gxt">
                            <b>RFRHTemp2000A</b>
                            <small>Sensor inalámbrico</small>
                        </span>
                    </button>

                    <span class="gx-cn gx-cn--w" aria-hidden="true"><em>Inalámbrico</em></span>

                    <button type="button" class="gx-n gxn-r" data-n="r" aria-pressed="false">
                        <span class="gx-m">
                            <img src="https://tienda.logicbus.com.mx/assets/images/09/RFC1000CloudRelay.jpg" alt="Puente RFC1000 Cloud Relay" width="64" height="64" onerror="this.setAttribute('data-miss','1')">
                        </span>
                        <span class="gxt">
                            <b>RFC1000 Cloud Relay</b>
                            <small>Puente a la nube</small>
                        </span>
                    </button>

                    <span class="gx-cn gx-cn--e" aria-hidden="true"><em>Ethernet</em></span>

                    <button type="button" class="gx-n gxn-t" data-n="t" aria-pressed="false">
                        <span class="gx-m">
                            <svg viewBox="0 0 48 48" aria-hidden="true">
                                <circle cx="24" cy="24" r="17" fill="#1f78c1"></circle>
                                <path d="M24 10v28M10 24h28M24 10l-4 4M24 10l4 4M24 38l-4-4M24 38l4-4M10 24l4-4M10 24l4 4M38 24l-4-4M38 24l-4 4" stroke="#ffffff" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                        <span class="gxt">
                            <b>Router</b>
                            <small>Tu red de planta</small>
                        </span>
                    </button>

                    <span class="gx-cn gx-cn--w" aria-hidden="true"><em>Inalámbrico</em></span>

                    <button type="button" class="gx-n gxn-c" data-n="c" aria-pressed="false">
                        <span class="gx-m">
                            <svg viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M12 34a8 8 0 0 1-1-15.9A11 11 0 0 1 32 15a9 9 0 0 1 4 17.5V34z" fill="#2f5fd0"></path>
                                <path d="M12 34a8 8 0 0 0 7.5 3H36a7 7 0 0 0 1-4.5H18z" fill="#e5383b"></path>
                            </svg>
                        </span>
                        <span class="gxt">
                            <b>MadgeTech Cloud</b>
                            <small>Registro validado GxP</small>
                        </span>
                    </button>

                    <span class="gx-cn gx-cn--w" aria-hidden="true"><em>Inalámbrico</em></span>

                    <button type="button" class="gx-n gxn-p" data-n="p" aria-pressed="false">
                        <span class="gx-m">
                            <img src="https://tienda.logicbus.com.mx/assets/images/PPC-Z217PW-B61A1-1.jpg" alt="Panel PC industrial PPC-Z217RW-B62A1" width="64" height="64" onerror="this.setAttribute('data-miss','1')">
                        </span>
                        <span class="gxt">
                            <b>PPC-Z217RW-B62A1</b>
                            <small>Estación local</small>
                        </span>
                    </button>

                    <button type="button" class="gx-n gxn-a" data-n="a" aria-pressed="false">
                        <span class="gx-m">
                            <svg viewBox="0 0 48 48" aria-hidden="true">
                                <circle cx="24" cy="24" r="19" fill="#e5383b"></circle>
                                <path d="M24 12a8 8 0 0 0-8 8v6l-3 4h22l-3-4v-6a8 8 0 0 0-8-8zM21 33a3 3 0 0 0 6 0" stroke="#ffffff" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </span>
                        <span class="gxt">
                            <b>Alertas</b>
                            <small>Correo y SMS</small>
                        </span>
                    </button>
                </div>

                <div class="gx-leg">
                    <span><i class="gx-leg-bar gx-leg-bar--w" aria-hidden="true"></i>Inalámbrico</span>
                    <span><i class="gx-leg-bar gx-leg-bar--e" aria-hidden="true"></i>Ethernet</span>
                    <span><i class="gx-leg-bar gx-leg-bar--a" aria-hidden="true"></i>Alerta</span>
                </div>
            </div>

            <!-- Controles de recorrido usando chips de plantilla-marcas.css -->
            <div class="st-chips mt-4 mb-3">
                <button type="button" class="st-chip on" id="ioPlay">&#9654; Recorrer el flujo</button>
                <button type="button" class="st-chip" id="ioPrev">Anterior</button>
                <button type="button" class="st-chip" id="ioNext">Siguiente</button>
            </div>

            <!-- Paneles de detalle por nodo -->
            <div id="ioDet" aria-live="polite">
                <div class="gx-detail gx-detail--split on" data-n="s" role="region" aria-label="RFRHTemp2000A">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 1</span>
                        <h3>RFRHTemp2000A</h3>
                        <p>
                            Se instalan registradores inalámbricos MadgeTech RFRHTemp2000A en las zonas críticas del almacén: cámaras frías, pasillos y puntos cercanos a entradas o salidas de aire. Miden temperatura (-20 a 60 &deg;C) y humedad (0 a 95 %) con alta precisión, tienen pantalla LCD de dos vías y transmiten los datos en tiempo real al RFC1000 Cloud Relay.
                        </p>
                        <p class="gx-ex">Conexión: inalámbrica (cian).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/RFRHTEMP2000A_p_6664.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/rfrhtemp2000a.jpg" alt="RFRHTemp2000A" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>RFRHTemp2000A</strong>
                            <small>Registrador inalámbrico de temperatura y humedad</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="r" role="region" aria-label="RFC1000 Cloud Relay">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 2</span>
                        <h3>RFC1000 Cloud Relay</h3>
                        <p>
                            Recibe los datos de los registradores y funge como puente hacia la nube. Es el centro de registro de datos de MadgeTech Cloud Services para usar con las series RFOT y RF2000A.
                        </p>
                        <p class="gx-ex">Conexión: inalámbrica con los sensores (cian) y Ethernet hacia el router (azul).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/RFC1000-Cloud-Relay_p_19399.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/09/RFC1000CloudRelay.jpg" alt="RFC1000 Cloud Relay" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>RFC1000 Cloud Relay</strong>
                            <small>Puente hacia MadgeTech Cloud</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail" data-n="t" role="region" aria-label="Router">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 3</span>
                        <h3>Router</h3>
                        <p>
                            El relay se conecta por Ethernet al router de tu red, que da salida a internet sin necesidad de cableado adicional hacia los sensores.
                        </p>
                        <p class="gx-ex">Conexión: Ethernet (azul) con el relay.</p>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="c" role="region" aria-label="MadgeTech Cloud">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 4</span>
                        <h3>MadgeTech Cloud</h3>
                        <p>
                            Los datos se almacenan automáticamente en MadgeTech Cloud, una plataforma validada para entornos GxP que permite acceso remoto y trazabilidad completa. Toda la información queda respaldada en servidores seguros en la nube.
                        </p>
                        <p class="gx-ex">Disponible desde cualquier parte del mundo, 24/7.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Software relacionado</p>
                        <a class="gx-mini-prod" href="../madgetech-cloud-services">
                            <strong>MadgeTech Cloud Services</strong>
                            <small>Plataforma validada en la nube con acceso remoto y trazabilidad GxP</small>
                            <span class="gx-mini-cta">Conocer plataforma &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="p" role="region" aria-label="PPC-Z217RW-B62A1">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 5</span>
                        <h3>PPC-Z217RW-B62A1</h3>
                        <p>
                            La PC industrial se usa como estación de monitoreo local. Desde ella se accede a MadgeTech Cloud con un navegador para ver en tiempo real los datos ambientales, generar reportes y consultar gráficos históricos o mapas térmicos. El Panel PC es de acero inoxidable 316, apto para uso alimentario y resistente a la corrosión.
                        </p>
                        <p class="gx-ex">Conexión: inalámbrica con la nube (cian).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/PPC-Z217RW-B62A1_p_31731.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/PPC-Z217PW-B61A1-1.jpg" alt="PPC-Z217RW-B62A1" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>PPC-Z217RW-B62A1</strong>
                            <small>Panel PC de acero inoxidable 316</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail" data-n="a" role="region" aria-label="Alertas">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Alertas</span>
                        <h3>Alertas</h3>
                        <p>
                            Cuando las lecturas exceden los umbrales definidos, por ejemplo entre 2 &deg;C y 8 &deg;C en refrigeración, el sistema envía alertas por correo electrónico o SMS a los responsables para actuar de inmediato y proteger la integridad de los productos.
                        </p>
                        <p class="gx-ex">Prueba el simulador para ver cómo se dispara una alerta.</p>
                    </div>
                </div>
            </div>

            <!-- Simulador Térmico -->
            <div class="gx-sim">
                <div>
                    <h3>Simulador de temperatura</h3>
                    <p>
                        Mueve el control para simular la lectura del sensor en una cámara de refrigeración. El rango permitido en este ejemplo es de 2 &deg;C a 8 &deg;C.
                    </p>
                    <div class="mb-2">
                        <span class="gx-val" id="gxV">5.0 &deg;C</span>
                        <span class="gx-st" id="gxS">En rango</span>
                    </div>
                    <input type="range" id="gxR" min="-4" max="14" step="0.1" value="5" aria-label="Temperatura simulada en grados Celsius">
                    <div class="st-chips gx-sim-chips">
                        <button type="button" class="st-chip on" id="gxOk">Condición normal</button>
                        <button type="button" class="st-chip" id="gxBad">Simular excursión</button>
                    </div>
                    <div class="gx-toast" id="gxT" role="alert">
                        Alerta enviada por correo y SMS a los responsables. Revisa la cámara de inmediato.
                    </div>
                </div>
                <div class="gx-chart">
                    <svg viewBox="0 0 400 150" preserveAspectRatio="none" aria-label="Gráfica de temperatura simulada">
                        <rect x="0" y="0" width="400" height="150" fill="#ffffff"></rect>
                        <rect id="gxBand" x="0" y="0" width="400" height="0" fill="#d8f5e3"></rect>
                        <polyline id="gxLine" fill="none" stroke="#1f78c1" stroke-width="2.5" points=""></polyline>
                    </svg>
                    <small>Vista de la estación local: lectura simulada con banda permitida de 2 a 8 &deg;C.</small>
                </div>
            </div>

            <!-- Píldoras de Integración y Cumplimiento -->
            <div class="d-flex flex-wrap justify-content-center mt-4 st-sec-badges">
                <span class="st-case-sector st-sec-pill">Buenas Prácticas GxP (GMP / GDP)</span>
                <span class="st-case-sector st-sec-pill">Plataforma Validada MadgeTech Cloud</span>
                <span class="st-case-sector st-sec-pill">Medición: -20 &deg;C a 60 &deg;C / 0 a 95 % HR</span>
                <span class="st-case-sector st-sec-pill">Panel PC Acero Inoxidable SUS316</span>
                <span class="st-case-sector st-sec-pill">Alertas Automáticas Correo y SMS</span>
            </div>
        </section>

        <!-- ¿Cómo funciona? (Variante A: Tarjetas con número flotante) -->
        <section class="container py-4 mb-5" id="como-funciona">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">¿CÓMO FUNCIONA?</h2>
            <p class="st-sub">
                Cinco etapas integradas para supervisar, respaldar y auditar las condiciones ambientales de tu almacén.
            </p>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">1</div>
                        <h3 class="mt-3 st-step-title">Monitoreo con RFRHTemp2000A</h3>
                        <p class="mb-0 text-muted st-step-text">
                            Se instalan registradores inalámbricos MadgeTech <a href="https://tienda.logicbus.com.mx/RFRHTEMP2000A_p_6664.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">RFRHTemp2000A</a> en las zonas críticas del almacén. Miden temperatura y humedad con alta precisión y transmiten los datos en tiempo real al <a href="https://tienda.logicbus.com.mx/RFC1000-Cloud-Relay_p_19399.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">RFC1000 Cloud Relay</a>, que funge como puente hacia la nube.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">2</div>
                        <h3 class="mt-3 st-step-title">Registro validado en MadgeTech Cloud</h3>
                        <p class="mb-0 text-muted st-step-text">
                            Los datos se almacenan automáticamente en <strong>MadgeTech Cloud</strong>, una plataforma validada para entornos GxP que permite el acceso remoto y la trazabilidad completa.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">3</div>
                        <h3 class="mt-3 st-step-title">Alertas automáticas ante desviaciones</h3>
                        <p class="mb-0 text-muted st-step-text">
                            Cuando las lecturas exceden los umbrales definidos, por ejemplo entre 2 &deg;C y 8 &deg;C en refrigeración, el sistema envía alertas por correo electrónico o SMS a los responsables.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">4</div>
                        <h3 class="mt-3 st-step-title">Visualización local con Panel PC</h3>
                        <p class="mb-0 text-muted st-step-text">
                            La PC industrial <a href="https://tienda.logicbus.com.mx/PPC-Z217RW-B62A1_p_31731.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">PPC-Z217RW-B62A1</a> se usa como estación de monitoreo local. Con un navegador, el personal ve datos en tiempo real, genera reportes y consulta gráficos históricos o mapas térmicos.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">5</div>
                        <h3 class="mt-3 st-step-title">Almacenamiento en la nube</h3>
                        <p class="mb-0 text-muted st-step-text">
                            Toda la información está respaldada en servidores seguros en la nube.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Ventajas de la Aplicación -->
        <section class="container mb-5" id="ventajas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">VENTAJAS DE LA APLICACIÓN</h2>
            <p class="st-sub">
                Beneficios clave para proteger productos regulados y simplificar el escalamiento del monitoreo ambiental.
            </p>

            <div class="st-cases-grid">
                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Prevención</span>
                    </div>
                    <h4>Detección proactiva de riesgos</h4>
                    <p>
                        Las alertas automáticas permiten actuar antes de que ocurran pérdidas o se comprometa la calidad.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Protección de inventario</span>
                    </div>
                    <h4>Reducción de pérdidas</h4>
                    <p>
                        El monitoreo permanente evita desviaciones prolongadas que puedan afectar los productos almacenados.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Sin cableado adicional</span>
                    </div>
                    <h4>Escalabilidad modular</h4>
                    <p>
                        Se expande agregando sensores o áreas de monitoreo, sin cableado adicional.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Supervisión continua</span>
                    </div>
                    <h4>Acceso local y remoto 24/7</h4>
                    <p>
                        Control en sitio con el Panel PC y supervisión desde cualquier parte con MadgeTech Cloud.
                    </p>
                </div>
            </div>
        </section>

        <!-- Equipos Recomendados -->
        <section class="container mb-5" id="equipos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">EQUIPOS RECOMENDADOS</h2>
            <p class="st-sub">
                Instrumentación inalámbrica, pasarela a la nube y estación local en acero inoxidable que conforman la solución.
            </p>

            <div class="products-grid">
                <article class="product-card">
                    <span class="area-badge">MadgeTech</span>
                    <div class="product-img-box">
                        <span>RFRHTemp2000A</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/rfrhtemp2000a.jpg" alt="Registrador inalámbrico MadgeTech RFRHTemp2000A" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">-20 a 60 &deg;C</span>
                        <span class="tag-badge">0 a 95 % HR</span>
                        <span class="tag-badge">LCD 2 vías</span>
                    </div>
                    <h3>RFRHTemp2000A</h3>
                    <p>
                        Registrador inalámbrico de temperatura y humedad con pantalla LCD de dos vías y transmisión continua en tiempo real.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/RFRHTEMP2000A_p_6664.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">MadgeTech</span>
                    <div class="product-img-box">
                        <span>RFC1000 Cloud Relay</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/09/RFC1000CloudRelay.jpg" alt="Concentrador MadgeTech RFC1000 Cloud Relay" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Puente Ethernet</span>
                        <span class="tag-badge">Series RF2000A / RFOT</span>
                        <span class="tag-badge">Cloud IoT</span>
                    </div>
                    <h3>RFC1000 Cloud Relay</h3>
                    <p>
                        Puente hacia MadgeTech Cloud Services para enlazar múltiples registradores inalámbricos directamente a internet.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/RFC1000-Cloud-Relay_p_19399.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Arestech</span>
                    <div class="product-img-box">
                        <span>PPC-Z217RW-B62A1</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/PPC-Z217PW-B61A1-1.jpg" alt="Panel PC de acero inoxidable Arestech PPC-Z217RW-B62A1" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Acero Inox 316</span>
                        <span class="tag-badge">Grado Higiénico</span>
                        <span class="tag-badge">Estación Local</span>
                    </div>
                    <h3>PPC-Z217RW-B62A1</h3>
                    <p>
                        Panel PC de acero inoxidable 316 serie PPC-Z, apto para uso alimentario y farmacéutico con alta resistencia a la corrosión.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/PPC-Z217RW-B62A1_p_31731.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>
            </div>
        </section>

        <!-- Marcas Recomendadas -->
        <section class="container mb-5" id="marcas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">MARCAS RECOMENDADAS</h2>
            <p class="st-sub">
                Fabricantes especializados en registro ambiental validado y cómputo industrial sanitario distribuidos por Logicbus.
            </p>

            <div class="row justify-content-center">
                <div class="col-sm-6 col-md-5 col-lg-4 mb-4">
                    <article class="product-card h-100 text-center">
                        <div class="product-img-box">
                            <span>MadgeTech</span>
                            <img loading="lazy" src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/madgetech.webp" alt="MadgeTech" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                        </div>
                        <h3>MadgeTech</h3>
                        <p>
                            Registradores de datos inalámbricos, validación térmica y plataforma en la nube para entornos regulados GxP.
                        </p>
                        <a href="../madgetech" class="btn-circle btn-full mt-auto">Ver marca MadgeTech</a>
                    </article>
                </div>

                <div class="col-sm-6 col-md-5 col-lg-4 mb-4">
                    <article class="product-card h-100 text-center">
                        <div class="product-img-box">
                            <span>Arestech</span>
                            <img loading="lazy" src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/arestech.webp" alt="Arestech" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                        </div>
                        <h3>Arestech</h3>
                        <p>
                            Panel PCs en acero inoxidable 316 y sistemas embebidos para cuartos limpios, industria alimentaria y farmacéutica.
                        </p>
                        <a href="../arestech" class="btn-circle btn-full mt-auto">Ver marca Arestech</a>
                    </article>
                </div>
            </div>
        </section>

        <!-- Preguntas Frecuentes (Acordeón Bootstrap 4) -->
        <section class="container mb-5" id="faq">
            <h2 class="section-title text-center mx-auto st-faq-heading">PREGUNTAS FRECUENTES</h2>

            <div class="accordion text-max-800 mx-auto" id="accordionFAQs">
                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading1">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse1" role="button" aria-expanded="true" aria-controls="collapse1">
                            <span>1. ¿Qué significa GxP?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse1" class="collapse show" aria-labelledby="heading1" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            GxP significa Good x Practice, es decir, buenas prácticas regulatorias. Aplica a almacenes y procesos farmacéuticos, biotecnológicos y alimentarios donde se debe controlar el ambiente para mantener la integridad del producto.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading2">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse2" role="button" aria-expanded="false" aria-controls="collapse2">
                            <span>2. ¿Qué temperatura se monitorea en refrigeración?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse2" class="collapse" aria-labelledby="heading2" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Un ejemplo típico es el rango de 2 &deg;C a 8 &deg;C. Los umbrales son configurables y, cuando una lectura los excede, el sistema envía alertas por correo o SMS.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading3">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse3" role="button" aria-expanded="false" aria-controls="collapse3">
                            <span>3. ¿Qué mide el registrador RFRHTemp2000A?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse3" class="collapse" aria-labelledby="heading3" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Temperatura de -20 a 60 &deg;C y humedad de 0 a 95 %, con pantalla LCD de dos vías, y transmite los datos de forma inalámbrica.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading4">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse4" role="button" aria-expanded="false" aria-controls="collapse4">
                            <span>4. ¿Necesito cablear los sensores?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse4" class="collapse" aria-labelledby="heading4" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            No. Los registradores se comunican de forma inalámbrica con el RFC1000 Cloud Relay, por lo que puedes agregar sensores o áreas sin cableado adicional.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading5">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse5" role="button" aria-expanded="false" aria-controls="collapse5">
                            <span>5. ¿Dónde se guardan los datos?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse5" class="collapse" aria-labelledby="heading5" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            En MadgeTech Cloud, una plataforma validada para entornos GxP con acceso remoto y trazabilidad completa, respaldada en servidores seguros.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading6">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse6" role="button" aria-expanded="false" aria-controls="collapse6">
                            <span>6. ¿Puedo ver los datos en sitio?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse6" class="collapse" aria-labelledby="heading6" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Sí. El Panel PC industrial de acero inoxidable se usa como estación local para ver datos en tiempo real, generar reportes y consultar gráficos históricos o mapas térmicos.
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Sección Final de Contacto (Formulario Odoo) -->
    <section class="section-blue text-center py-5 mt-5 st-contact-section" id="contacto">
        <div class="container mb-5">
            <h2 class="title text-white mb-3 text-uppercase">¿Necesitas ayuda con tu proyecto?</h2>
            <p class="paragraph text-white text-max-800 mx-auto st-contact-lead">
                Cuéntanos las dimensiones de tu almacén o cámara fría, el rango de temperatura y humedad a controlar y la cantidad de zonas críticas, y nuestros ingenieros te ayudarán a configurar la solución MadgeTech adecuada.
            </p>
            <div class="d-flex justify-content-center flex-wrap mt-4 gap-15">
                <a href="#equipos" class="btn-pill-solid">Ver equipos recomendados</a>
                <a href="https://api.whatsapp.com/send?phone=525554316718&amp;text=Hola%20Logicbus,%20me%20gustar%C3%ADa%20cotizar%20un%20sistema%20de%20monitoreo%20continuo%20de%20temperatura%20para%20almac%C3%A9n%20GxP" target="_blank" rel="noopener noreferrer" class="btn-pill-outline">Cotizar por WhatsApp</a>
            </div>
        </div>
        <div class="container">
            <div class="card shadow-lg border-0 st-contact-card">
                <iframe loading="lazy" title="Atención a clientes Logicbus - Cotizar Monitoreo de Almacenes GxP" src="https://tienda.logicbus.mx/atencion-a-clientes" allowfullscreen class="st-contact-iframe"></iframe>
            </div>
        </div>
    </section>

    <!-- Footer y Scripts Globales -->
    <?php echo isset($google_analytics) ? $google_analytics : ''; ?>
    <?php echo isset($var_headers) ? $var_headers : ''; ?>
    <?php if (file_exists("../libreria/footer.view.php")) require("../libreria/footer.view.php"); ?>

    <?php echo isset($jquery_js) ? $jquery_js : '<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>'; ?>
    <?php echo isset($popper_js) ? $popper_js : ''; ?>
    <?php echo isset($bootstrap_js) ? $bootstrap_js : '<script src="../libreria/bootstrap/dist/js/bootstrap.bundle.min.js"></script>'; ?>
    <?php echo isset($own_file_js) ? $own_file_js : ''; ?>
    <?php echo isset($flickity_js) ? $flickity_js : ''; ?>

    <!-- Interactividad del diagrama de almacén GxP y simulador térmico -->
    <script>
        (function () {
            'use strict';

            var wrap = document.getElementById('gxW');
            if (!wrap) {
                return;
            }

            var order = ['s', 'r', 't', 'c', 'p', 'a'];
            var cur = 0;
            var tourTimer = null;

            var nodes = Array.prototype.slice.call(document.querySelectorAll('.gx-n'));
            var details = Array.prototype.slice.call(document.querySelectorAll('#ioDet .gx-detail'));
            var btnPlay = document.getElementById('ioPlay');
            var btnPrev = document.getElementById('ioPrev');
            var btnNext = document.getElementById('ioNext');

            function selectNode(id) {
                var idx = order.indexOf(id);
                if (idx !== -1) {
                    cur = idx;
                }
                nodes.forEach(function (btn) {
                    var isMatch = btn.getAttribute('data-n') === id;
                    btn.classList.toggle('on', isMatch);
                    btn.setAttribute('aria-pressed', isMatch ? 'true' : 'false');
                });
                details.forEach(function (panel) {
                    panel.classList.toggle('on', panel.getAttribute('data-n') === id);
                });
            }

            function stopTour() {
                if (tourTimer) {
                    clearInterval(tourTimer);
                    tourTimer = null;
                }
                if (btnPlay) {
                    btnPlay.innerHTML = '&#9654; Recorrer el flujo';
                }
            }

            nodes.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    stopTour();
                    selectNode(btn.getAttribute('data-n'));
                });
            });

            if (btnPlay) {
                btnPlay.addEventListener('click', function () {
                    if (tourTimer) {
                        stopTour();
                        return;
                    }
                    btnPlay.innerHTML = '&#10074;&#10074; Pausar';
                    selectNode(order[cur]);
                    tourTimer = setInterval(function () {
                        cur = (cur + 1) % order.length;
                        selectNode(order[cur]);
                    }, 3800);
                });
            }

            if (btnNext) {
                btnNext.addEventListener('click', function () {
                    stopTour();
                    selectNode(order[(cur + 1) % order.length]);
                });
            }

            if (btnPrev) {
                btnPrev.addEventListener('click', function () {
                    stopTour();
                    selectNode(order[(cur + order.length - 1) % order.length]);
                });
            }

            /* Simulador de temperatura (rango permitido: 2.0 °C a 8.0 °C) */
            var baseTemp = 5;
            var historyVals = [];
            var MAX_POINTS = 40;
            var LIMIT_LOW = 2;
            var LIMIT_HIGH = 8;
            var Y_MIN = -6;
            var Y_MAX = 16;

            var elBand = document.getElementById('gxBand');
            var elLine = document.getElementById('gxLine');
            var elVal = document.getElementById('gxV');
            var elState = document.getElementById('gxS');
            var elLcd = document.getElementById('gxLcd');
            var elRange = document.getElementById('gxR');
            var btnOk = document.getElementById('gxOk');
            var btnBad = document.getElementById('gxBad');

            function mapY(temp) {
                return 150 - ((temp - Y_MIN) / (Y_MAX - Y_MIN)) * 150;
            }

            if (elBand) {
                elBand.setAttribute('y', mapY(LIMIT_HIGH).toFixed(1));
                elBand.setAttribute('height', (mapY(LIMIT_LOW) - mapY(LIMIT_HIGH)).toFixed(1));
            }

            function syncPresetButtons(temp) {
                var isOut = temp < LIMIT_LOW || temp > LIMIT_HIGH;
                if (btnOk) {
                    btnOk.classList.toggle('on', !isOut);
                }
                if (btnBad) {
                    btnBad.classList.toggle('on', isOut);
                }
            }

            function renderTemp(temp) {
                var isAlarm = temp < LIMIT_LOW || temp > LIMIT_HIGH;
                var formatted = temp.toFixed(1) + ' \u00b0C';

                wrap.classList.toggle('gx-alarm', isAlarm);

                if (elVal) {
                    elVal.textContent = formatted;
                    elVal.classList.toggle('bad', isAlarm);
                }
                if (elState) {
                    elState.textContent = isAlarm ? 'Fuera de rango' : 'En rango';
                    elState.classList.toggle('bad', isAlarm);
                }
                if (elLcd) {
                    elLcd.textContent = formatted;
                }

                historyVals.push(temp);
                if (historyVals.length > MAX_POINTS) {
                    historyVals.shift();
                }

                if (elLine) {
                    var pts = historyVals.map(function (val, idx) {
                        var xPos = (idx * (400 / (MAX_POINTS - 1))).toFixed(1);
                        var yPos = mapY(val).toFixed(1);
                        return xPos + ',' + yPos;
                    }).join(' ');
                    elLine.setAttribute('points', pts);
                    elLine.setAttribute('stroke', isAlarm ? '#e5383b' : '#1f78c1');
                }
            }

            for (var i = 0; i < MAX_POINTS; i += 1) {
                historyVals.push(baseTemp);
            }

            if (elRange) {
                elRange.addEventListener('input', function () {
                    baseTemp = parseFloat(elRange.value);
                    syncPresetButtons(baseTemp);
                    renderTemp(baseTemp);
                });
            }

            if (btnOk) {
                btnOk.addEventListener('click', function () {
                    baseTemp = 5;
                    if (elRange) {
                        elRange.value = '5';
                    }
                    syncPresetButtons(baseTemp);
                    renderTemp(baseTemp);
                });
            }

            if (btnBad) {
                btnBad.addEventListener('click', function () {
                    baseTemp = 11;
                    if (elRange) {
                        elRange.value = '11';
                    }
                    syncPresetButtons(baseTemp);
                    renderTemp(baseTemp);
                });
            }

            setInterval(function () {
                if (document.hidden) {
                    return;
                }
                var jitter = baseTemp + (Math.random() - 0.5) * 0.5;
                renderTemp(Math.round(jitter * 10) / 10);
            }, 1400);

            selectNode('s');
            syncPresetButtons(baseTemp);
            renderTemp(baseTemp);
        })();
    </script>

    <?php echo isset($var_footer) ? $var_footer : ''; ?>
</body>
</html>