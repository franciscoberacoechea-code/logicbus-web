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
    <title>Control del torque en un servomotor | Logicbus</title>
    <meta name="description" content="Control de torque en un servomotor con el sensor de par de reacción FUTEK TFF500 y el amplificador IAA: medición directa del par de salida y lazo cerrado con PLC. Diagrama interactivo.">
    <meta name="keywords" content="control de torque servomotor, sensor de par de reaccion, FUTEK TFF500, amplificador IAA, IAA105, NEMA 17, CGI Prime 017PLX, lazo cerrado PLC, medicion directa de torque, Logicbus">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.logicbus.com.mx/aplicaciones-en-la-industria/control-del-torque-en-un-servomotor">
    <link rel="alternate" href="https://www.logicbus.com.mx/" hreflang="es-mx">
    <link rel="alternate" href="https://www.logicbus.com.mx/" hreflang="en-us">

    <!-- Open Graph / Social -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Control del torque en un servomotor | Logicbus">
    <meta property="og:description" content="Control de torque en un servomotor con el sensor de par de reacción FUTEK TFF500 y el amplificador IAA: medición directa del par de salida y lazo cerrado con PLC. Diagrama interactivo.">
    <meta property="og:url" content="https://www.logicbus.com.mx/aplicaciones-en-la-industria/control-del-torque-en-un-servomotor">
    <meta property="og:locale" content="es_MX">
    <meta property="og:image" content="https://www.logicbus.com.mx/aplicaciones-en-la-industria/img/servomotor.png">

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
                "name": "Control del torque en un servomotor",
                "item": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/control-del-torque-en-un-servomotor"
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
                "name": "¿Por qué medir el par con un sensor en lugar de estimarlo?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Estimar el par de un servomotor de CC con potencia, voltaje y corriente de entrada es un método indirecto. Un sensor de par de reacción mide directamente el par de salida con más precisión."
                }
            },
            {
                "@type": "Question",
                "name": "¿Cómo funciona un sensor de par de reacción?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Se monta de forma que evita que el estator gire y mide ese par. Se cumple Treaction = -Tmotor, donde Tmotor es el par del motor más la caja de cambios."
                }
            },
            {
                "@type": "Question",
                "name": "¿Con qué reductores es compatible el TFF500?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Con cualquier reductor con patrón de montaje NEMA 17: 4 orificios para tornillos 4-40 en un BCD de 1.725 in. La caja debe tener orificios de paso, no roscas hembra. Hay personalización bajo pedido."
                }
            },
            {
                "@type": "Question",
                "name": "¿Para qué sirve el amplificador IAA?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Amplifica la señal del TFF500 para enviarla a un PLC y lograr control de torque en lazo cerrado."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué reductor se usa en el ejemplo?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "El ejemplo usa un reductor de ángulo planetario CGI Prime 017PLX con patrón NEMA 17."
                }
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "HowTo",
        "name": "Cómo controlar el torque de un servomotor con un sensor de reacción",
        "step": [
            {
                "@type": "HowToStep",
                "position": 1,
                "name": "Montaje del sensor",
                "text": "El sensor de par de reacción TFF500 de FUTEK se monta entre un reductor de ángulo planetario CGI Prime 017PLX y la ubicación de montaje del reductor."
            },
            {
                "@type": "HowToStep",
                "position": 2,
                "name": "Medición del par",
                "text": "Mientras el servomotor opera, el TFF500 mide el par transmitido a través del reductor NEMA 17."
            },
            {
                "@type": "HowToStep",
                "position": 3,
                "name": "Amplificación y control",
                "text": "El amplificador analógico IAA amplifica la señal del TFF500 para enviarla a un PLC y lograr control de torque en lazo cerrado."
            },
            {
                "@type": "HowToStep",
                "position": 4,
                "name": "Interpretación de la medición",
                "text": "Tmotor es el par del motor más la caja de cambios, y Treaction es el par medido por el sensor, que evita que el estator gire. Se cumple Treaction = -Tmotor."
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "Control del torque en un servomotor",
        "description": "Control de torque en un servomotor con el sensor de par de reacción FUTEK TFF500 y el amplificador IAA: medición directa del par de salida y lazo cerrado con PLC. Diagrama interactivo.",
        "mainEntityOfPage": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/control-del-torque-en-un-servomotor",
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

    <!-- Estilos exclusivos del Hero, diagrama SVG interactivo y simulador de torque -->
    <style>
        .st-banner.st-banner--servo {
            background-image: linear-gradient(100deg, rgba(14, 36, 58, 0.94) 0%, rgba(34, 82, 122, 0.86) 55%, rgba(20, 50, 80, 0.72) 100%), url("https://www.logicbus.com.mx/aplicaciones-en-la-industria/img/servomotor.png");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .srv-banner-in {
            min-height: 240px;
        }
        .srv-banner-txt {
            flex: 1 1 100%;
            max-width: 860px;
        }
        .srv-kick {
            display: inline-block;
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            color: #ffb066;
            margin-bottom: 12px;
        }
        .srv-banner-title {
            font-size: 2.15rem;
            font-weight: 800;
            line-height: 1.2;
            margin: 0 0 14px;
            color: #fff;
        }
        .srv-banner-lead {
            font-size: 1.08rem;
            line-height: 1.6;
            color: #e3edf6;
            margin: 0 0 20px;
        }
        .srv-adv-icon {
            width: 54px;
            height: 54px;
            border-radius: 50%;
            background: #f1f6fb;
            border: 1px solid #dce6f0;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 14px;
        }
        .srv-adv-icon svg {
            width: 28px;
            height: 28px;
            stroke: var(--lb-primary, #22527A);
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .srv-adv-icon .tick {
            stroke: var(--lb-accent, #ff7e00);
            stroke-width: 2.2;
        }
        .srv-video-card {
            display: flex;
            flex-direction: column;
            text-decoration: none !important;
            color: inherit;
        }
        .srv-video-thumb {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            border-radius: 8px;
            overflow: hidden;
            background: #0f2942;
            margin-bottom: 14px;
        }
        .srv-video-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.3s ease;
        }
        .product-card:hover .srv-video-thumb img {
            transform: scale(1.04);
        }
        .srv-video-play {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 56px;
            height: 56px;
            transform: translate(-50%, -50%);
            border-radius: 50%;
            background: rgba(255, 126, 0, 0.94);
            box-shadow: 0 6px 18px rgba(0, 0, 0, 0.3);
        }
        .srv-video-play::after {
            content: "";
            position: absolute;
            left: 22px;
            top: 16px;
            border-left: 17px solid #fff;
            border-top: 12px solid transparent;
            border-bottom: 12px solid transparent;
        }
        .srv-card-cta {
            margin-top: auto;
        }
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
            font: 800 11px Inter, Arial, sans-serif;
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
        .gx-leg i {
            display: inline-block;
            width: 34px;
            height: 6px;
            border-radius: 3px;
            vertical-align: middle;
            margin-right: 6px;
        }
        .gx-leg-cyan {
            background: #4fd8e8;
        }
        .gx-leg-blue {
            background: #1f78c1;
        }
        .gx-leg-alert {
            background: repeating-linear-gradient(90deg, #e5383b 0 4px, transparent 4px 8px);
        }
        .io-d {
            display: none;
            background: #ffffff;
            border-radius: 18px;
            box-shadow: 0 4px 22px rgba(20, 40, 60, 0.1);
            padding: 26px;
            border-left: 6px solid var(--lb-accent, #ff7e00);
            grid-template-columns: 1.2fr 1.4fr;
            gap: 26px;
        }
        .io-d.on {
            display: grid;
            animation: ioFade 0.3s ease;
        }
        @keyframes ioFade {
            from {
                opacity: 0;
                transform: translateY(8px);
            }
            to {
                opacity: 1;
                transform: none;
            }
        }
        .io-dt > span {
            font-size: 0.75rem;
            font-weight: 800;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--lb-accent, #ff7e00);
        }
        .io-dt h3 {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--lb-primary, #22527A);
            margin: 4px 0 10px;
        }
        .io-dt p {
            color: #42505e;
            line-height: 1.65;
            margin: 0 0 10px;
        }
        .io-ex {
            background: #f1f6fb;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.9rem;
        }
        .io-prs h4 {
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #6b7c8d;
            margin: 0 0 10px;
        }
        .io-prs > div {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 12px;
        }
        .io-pr {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: #f6f9fc;
            border: 2px solid #e3eaf1;
            border-radius: 14px;
            padding: 12px;
            text-decoration: none !important;
            text-align: center;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }
        .io-pr:hover {
            border-color: var(--lb-accent, #ff7e00);
            transform: translateY(-2px);
        }
        .io-pr img {
            width: 100%;
            height: 96px;
            object-fit: contain;
            background: #ffffff;
            border-radius: 8px;
            margin-bottom: 8px;
        }
        .io-pr img[data-miss] {
            visibility: hidden;
        }
        .io-pr b {
            display: block;
            color: var(--lb-primary, #22527A);
            font-size: 0.9rem;
            line-height: 1.2;
        }
        .io-pr small {
            display: block;
            color: #7b8fa2;
            font-size: 0.76rem;
            margin: 4px 0 6px;
        }
        .io-pr i {
            font-style: normal;
            color: var(--lb-accent, #ff7e00);
            font-weight: 700;
            font-size: 0.84rem;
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
            .io-d.on {
                grid-template-columns: 1fr;
            }
        }
        @media (max-width: 720px) {
            .srv-banner-title {
                font-size: 1.65rem;
            }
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
            .gx-cn.w {
                background: repeating-linear-gradient(180deg, #4fd8e8 0 8px, #bff1f7 8px 14px);
                animation: gxVertFlow 1s linear infinite;
            }
            .gx-cn.e {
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
        @media (prefers-reduced-motion: reduce) {
            .gx-cn,
            .gx-alarm .gxn-s,
            .gx-alarm .gxn-a,
            .io-d.on {
                animation: none !important;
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
            <li class="breadcrumb-item active" aria-current="page">Control del torque en un servomotor</li>
        </ol>
    </nav>

    <!-- Banner Hero -->
    <section class="banner-container mb-5 st-banner st-banner--servo">
        <div class="st-banner-inner srv-banner-in">
            <div class="srv-banner-txt">
                <span class="srv-kick">APLICACIONES EN LA INDUSTRIA &middot; CONTROL DE MOVIMIENTO</span>
                <h1 class="srv-banner-title">Control del torque en un servomotor</h1>
                <p class="srv-banner-lead">
                    Mide el par real de salida con un sensor de reacción y cierra el lazo de control en tu PLC, en lugar de estimarlo de forma indirecta con potencia, voltaje y corriente.
                </p>
                <div class="d-flex flex-wrap gap-15">
                    <a href="#diagrama" class="btn-pill-solid">Ver cómo funciona</a>
                    <a href="#contacto" class="btn-pill-outline">Cotizar mi proyecto</a>
                </div>
            </div>
        </div>
    </section>

    <main>
        <!-- Diagrama Interactivo y Simulador -->
        <section class="container mb-5" id="diagrama">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">ASÍ SE MIDE Y CONTROLA EL TORQUE DE TU SERVOMOTOR</h2>
            <p class="st-sub">
                Toca cualquier elemento para ver qué hace, o mueve el par del simulador para ver cómo reacciona el lazo de control.
            </p>

            <div class="gx-wrap" id="gxW">
                <div class="gx-canvas" id="gxC">
                    <svg class="gx-svg" viewBox="0 0 1000 560" preserveAspectRatio="none" aria-hidden="true">
                        <rect x="15" y="15" width="970" height="285" rx="22" fill="#f3f7fb" stroke="#d6e2ed" stroke-width="2"></rect>
                        <rect x="15" y="330" width="970" height="215" rx="22" fill="#eefaf3" stroke="#9fd9b4" stroke-width="2"></rect>
                        <text x="38" y="46" class="gx-z">MEDICIÓN DEL PAR</text>
                        <text x="200" y="361" class="gx-z">CONTROL EN LAZO CERRADO</text>
                        <g class="gx-lines" fill="none" stroke-linecap="round">
                            <path id="gp1" d="M235 151H415" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp2" d="M585 151H765" stroke="#1f78c1" stroke-width="6"></path>
                            <path id="gp3" d="M850 215V373" stroke="#1f78c1" stroke-width="6"></path>
                            <path id="gp4" d="M765 437H150V215" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp9" class="gx-al" d="M850 215V373" stroke="#e5383b" stroke-width="6" stroke-dasharray="3 12"></path>
                        </g>
                        <g class="gx-pk">
                            <circle r="6" class="gx-d" visibility="hidden"><set attributeName="visibility" to="visible" begin="0.0s"></set><animateMotion dur="2.6s" repeatCount="indefinite" begin="0.0s"><mpath href="#gp1"></mpath></animateMotion></circle>
                            <circle r="6" class="gx-d" visibility="hidden"><set attributeName="visibility" to="visible" begin="1.3s"></set><animateMotion dur="2.6s" repeatCount="indefinite" begin="1.3s"><mpath href="#gp1"></mpath></animateMotion></circle>
                            <circle r="6" class="gx-d" visibility="hidden"><set attributeName="visibility" to="visible" begin="0.25s"></set><animateMotion dur="2.6s" repeatCount="indefinite" begin="0.25s"><mpath href="#gp2"></mpath></animateMotion></circle>
                            <circle r="6" class="gx-d" visibility="hidden"><set attributeName="visibility" to="visible" begin="1.55s"></set><animateMotion dur="2.6s" repeatCount="indefinite" begin="1.55s"><mpath href="#gp2"></mpath></animateMotion></circle>
                            <circle r="6" class="gx-d" visibility="hidden"><set attributeName="visibility" to="visible" begin="0.5s"></set><animateMotion dur="2.6s" repeatCount="indefinite" begin="0.5s"><mpath href="#gp3"></mpath></animateMotion></circle>
                            <circle r="6" class="gx-d" visibility="hidden"><set attributeName="visibility" to="visible" begin="1.8s"></set><animateMotion dur="2.6s" repeatCount="indefinite" begin="1.8s"><mpath href="#gp3"></mpath></animateMotion></circle>
                            <circle r="6" class="gx-d" visibility="hidden"><set attributeName="visibility" to="visible" begin="0.75s"></set><animateMotion dur="2.6s" repeatCount="indefinite" begin="0.75s"><mpath href="#gp4"></mpath></animateMotion></circle>
                            <circle r="6" class="gx-d" visibility="hidden"><set attributeName="visibility" to="visible" begin="2.05s"></set><animateMotion dur="2.6s" repeatCount="indefinite" begin="2.05s"><mpath href="#gp4"></mpath></animateMotion></circle>
                            <circle r="7" class="gx-d gx-ad"><animateMotion dur="1.8s" repeatCount="indefinite"><mpath href="#gp9"></mpath></animateMotion></circle>
                        </g>
                    </svg>

                    <button type="button" class="gx-n gxn-m" data-n="m" style="--x:15;--y:27" aria-pressed="false">
                        <span class="gx-m"><svg viewBox="0 0 48 48" aria-hidden="true"><rect x="6" y="14" width="26" height="20" rx="4" fill="#2f5fd0"></rect><rect x="32" y="20" width="10" height="8" fill="#9fb8cf"></rect><path d="M12 20v8M18 20v8M24 20v8" stroke="#fff" stroke-width="2.4" stroke-linecap="round"></path></svg></span>
                        <span class="gxt"><b>Servomotor y reductor</b><small>CGI Prime 017PLX NEMA 17</small></span>
                    </button>
                    <span class="gx-cn w" aria-hidden="true"><em>Par transmitido</em></span>
                    <button type="button" class="gx-n gxn-s" data-n="t" style="--x:50;--y:27" aria-pressed="false">
                        <span class="gx-m"><img src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/TFF500.jpg" alt="TFF500" onerror="this.setAttribute('data-miss','1')"><span class="gx-lcd" id="gxLcd">1.00 N&middot;m</span></span>
                        <span class="gxt"><b>TFF500</b><small>Sensor de par de reacción</small></span>
                    </button>
                    <span class="gx-cn e" aria-hidden="true"><em>Señal del sensor</em></span>
                    <button type="button" class="gx-n gxn-i" data-n="i" style="--x:85;--y:27" aria-pressed="false">
                        <span class="gx-m"><img src="https://tienda.logicbus.com.mx/assets/images/36/fsh04453.jpg" alt="Serie IAA (IAA105)" onerror="this.setAttribute('data-miss','1')"></span>
                        <span class="gxt"><b>Amplificador IAA</b><small>Acondiciona la señal</small></span>
                    </button>
                    <span class="gx-cn e" aria-hidden="true"><em>Señal amplificada</em></span>
                    <button type="button" class="gx-n gxn-a" data-n="p" style="--x:85;--y:78" aria-pressed="false">
                        <span class="gx-m"><svg viewBox="0 0 48 48" aria-hidden="true"><rect x="7" y="8" width="34" height="32" rx="4" fill="#22527a"></rect><rect x="12" y="13" width="24" height="8" rx="2" fill="#4fd8e8"></rect><circle cx="15" cy="30" r="2.5" fill="#fff"></circle><circle cx="24" cy="30" r="2.5" fill="#fff"></circle><circle cx="33" cy="30" r="2.5" fill="#ff7e00"></circle></svg></span>
                        <span class="gxt"><b>PLC</b><small>Control de torque</small></span>
                    </button>
                </div>

                <div class="gx-leg">
                    <span><i class="gx-leg-cyan" aria-hidden="true"></i>Mecánica y corrección</span>
                    <span><i class="gx-leg-blue" aria-hidden="true"></i>Señal de medición</span>
                    <span><i class="gx-leg-alert" aria-hidden="true"></i>Alerta</span>
                </div>
            </div>

            <div class="st-chips mt-4 mb-3">
                <button type="button" class="st-chip on" id="ioPlay">&#9654; Recorrer</button>
                <button type="button" class="st-chip" id="ioPrev">Anterior</button>
                <button type="button" class="st-chip" id="ioNext">Siguiente</button>
            </div>

            <div id="ioDet" aria-live="polite">
                <div class="io-d" data-n="m" role="region" aria-label="Servomotor con reductor planetario">
                    <div class="io-dt">
                        <span>Paso 1</span>
                        <h3>Servomotor con reductor planetario</h3>
                        <p>El servomotor de CC se acopla a un reductor de ángulo planetario CGI Prime 017PLX, con patrón de montaje NEMA 17. El sensor de par se instala entre el reductor y su ubicación de montaje.</p>
                        <p class="io-ex">El motor y el reductor suman el par Tmotor que se quiere controlar.</p>
                    </div>
                    <div class="io-prs"><h4>Equipo recomendado</h4><div></div></div>
                </div>
                <div class="io-d" data-n="t" role="region" aria-label="TFF500: par de reacción">
                    <div class="io-dt">
                        <span>Pasos 1 y 2</span>
                        <h3>TFF500: par de reacción</h3>
                        <p>El sensor de par de reacción TFF500 de FUTEK se monta entre el reductor y su base. Mientras el servomotor opera, mide el par transmitido a través del reductor. Es compatible con cualquier reductor NEMA 17 con 4 orificios para tornillos 4-40 en un BCD de 1.725 in, y la caja debe tener orificios de paso, no roscas hembra. Hay personalización bajo pedido.</p>
                        <p class="io-ex">Prueba el simulador para ver el par medido.</p>
                    </div>
                    <div class="io-prs">
                        <h4>Equipo recomendado</h4>
                        <div>
                            <a class="io-pr" href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-torque-sensor-de-torque-de-reaccion-tff500" target="_blank" rel="noopener noreferrer">
                                <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/TFF500.jpg" alt="TFF500" onerror="this.setAttribute('data-miss','1')">
                                <b>TFF500</b><small>Sensor de torque de reacción</small><i>Ver producto &rarr;</i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="io-d" data-n="i" role="region" aria-label="Amplificador analógico IAA">
                    <div class="io-dt">
                        <span>Paso 3</span>
                        <h3>Amplificador analógico IAA</h3>
                        <p>El amplificador IAA acondiciona y amplifica la señal del TFF500 para enviarla al PLC. Es un amplificador de voltaje analógico configurable digitalmente.</p>
                        <p class="io-ex">Conexión: señal de medición (azul).</p>
                    </div>
                    <div class="io-prs">
                        <h4>Equipo recomendado</h4>
                        <div>
                            <a class="io-pr" href="https://tienda.logicbus.com.mx/FSH04453_p_36735.html" target="_blank" rel="noopener noreferrer">
                                <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/fsh04453.jpg" alt="Serie IAA (IAA105)" onerror="this.setAttribute('data-miss','1')">
                                <b>Serie IAA (IAA105)</b><small>Amplificador de voltaje analógico configurable digitalmente</small><i>Ver producto &rarr;</i>
                            </a>
                        </div>
                    </div>
                </div>
                <div class="io-d" data-n="p" role="region" aria-label="PLC con control en lazo cerrado">
                    <div class="io-dt">
                        <span>Paso 3</span>
                        <h3>PLC con control en lazo cerrado</h3>
                        <p>El PLC recibe la señal amplificada y la compara con el par objetivo para corregir al servomotor. Así se logra control de torque en lazo cerrado con la medición real, no con una estimación.</p>
                        <p class="io-ex">Prueba el simulador para ver cómo se dispara una alerta.</p>
                    </div>
                    <div class="io-prs"><h4>Equipo recomendado</h4><div></div></div>
                </div>
            </div>

            <div class="gx-sim">
                <div>
                    <h3>Simulador de par de reacción</h3>
                    <p>Mueve el control para simular el par que mide el TFF500. El par objetivo de este ejemplo es de 1.00 N&middot;m con tolerancia de 10 % y es solo ilustrativo: en tu aplicación depende del motor y de la carga.</p>
                    <div class="mb-2"><span class="gx-val" id="gxV">1.00 N&middot;m</span><span class="gx-st" id="gxS">En rango</span></div>
                    <input type="range" id="gxR" min="0" max="2" step="0.01" value="1" aria-label="Par simulado en newton metro">
                    <div class="st-chips gx-sim-chips">
                        <button type="button" class="st-chip on" id="gxOk">Condición normal</button>
                        <button type="button" class="st-chip" id="gxBad">Simular desviación</button>
                    </div>
                    <div class="gx-toast" id="gxT" role="alert">Desviación detectada. El PLC corrige la referencia del servomotor para volver al par objetivo.</div>
                </div>
                <div class="gx-chart">
                    <svg viewBox="0 0 400 150" preserveAspectRatio="none" aria-label="Gráfica simulada">
                        <rect x="0" y="0" width="400" height="150" fill="#ffffff"></rect>
                        <rect id="gxBand" x="0" y="0" width="400" height="0" fill="#d8f5e3"></rect>
                        <polyline id="gxLine" fill="none" stroke="#1f78c1" stroke-width="2.5" points=""></polyline>
                    </svg>
                    <small>Vista del sistema de control: par simulado con rango permitido de 0.90 a 1.10 N&middot;m.</small>
                </div>
            </div>
        </section>

        <!-- Proceso Paso a Paso (tarjetas con número flotante) -->
        <section class="container py-4 mb-5" id="como-funciona">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">¿CÓMO FUNCIONA?</h2>
            <p class="st-sub">
                Secuencia de medición y retroalimentación desde el acople del reductor hasta el lazo cerrado en el PLC.
            </p>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-3 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">1</div>
                        <h5 class="mt-3 st-step-title">Montaje del sensor</h5>
                        <p class="mb-0 text-muted st-step-text">El sensor de par de reacción TFF500 de FUTEK se monta entre un reductor de ángulo planetario CGI Prime 017PLX y la ubicación de montaje del reductor.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">2</div>
                        <h5 class="mt-3 st-step-title">Medición del par</h5>
                        <p class="mb-0 text-muted st-step-text">Mientras el servomotor opera, el TFF500 mide el par transmitido a través del reductor NEMA 17.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">3</div>
                        <h5 class="mt-3 st-step-title">Amplificación y control</h5>
                        <p class="mb-0 text-muted st-step-text">El amplificador analógico IAA amplifica la señal del TFF500 para enviarla a un PLC y lograr control de torque en lazo cerrado.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-3 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">4</div>
                        <h5 class="mt-3 st-step-title">Interpretación de la medición</h5>
                        <p class="mb-0 text-muted st-step-text">Tmotor es el par del motor más la caja de cambios, y Treaction es el par medido por el sensor, que evita que el estator gire. Se cumple Treaction = -Tmotor.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Ventajas de la Aplicación -->
        <section class="container mb-5" id="ventajas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">VENTAJAS DE LA APLICACIÓN</h2>
            <p class="st-sub">
                Control de par directo, compatibilidad mecánica y retroalimentación en tiempo real para sistemas servo.
            </p>

            <div class="st-cases-grid">
                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Precisión directa</span>
                    </div>
                    <div class="srv-adv-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path class="tick" d="M7.5 12.5l3 3 6-7"></path></svg>
                    </div>
                    <h4>Medición directa del par de salida</h4>
                    <p>Evitas el método indirecto de estimar el par con potencia, voltaje y corriente de entrada del servomotor de CC.</p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Lazo cerrado</span>
                    </div>
                    <div class="srv-adv-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z"></path><path d="M9 14a3 3 0 0 0 3 3"></path></svg>
                    </div>
                    <h4>Control de torque en lazo cerrado</h4>
                    <p>La señal real del sensor llega al PLC para corregir el par en tiempo real.</p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">NEMA 17</span>
                    </div>
                    <div class="srv-adv-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><path d="M14.7 6.3a4 4 0 0 0 5 5L21 13l-8 8-4-4 8-8zM3 21l4-4"></path></svg>
                    </div>
                    <h4>Compatible con reductores NEMA 17</h4>
                    <p>El TFF500 se adapta a cualquier reductor con el patrón de montaje NEMA 17 indicado.</p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">A medida</span>
                    </div>
                    <div class="srv-adv-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="11" rx="1"></rect><path d="M2 20h20M8 10l2 2 4-4"></path></svg>
                    </div>
                    <h4>Personalización bajo pedido</h4>
                    <p>Si tu reductor o montaje es distinto, el sensor puede adaptarse a tu aplicación.</p>
                </div>
            </div>
        </section>

        <!-- Equipos Recomendados -->
        <section class="container mb-5" id="equipos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">EQUIPOS RECOMENDADOS</h2>
            <p class="st-sub">
                Sensor de par de reacción y amplificador analógico configurable para integrar el lazo de torque.
            </p>

            <div class="products-grid">
                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>TFF500</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/TFF500.jpg" alt="TFF500" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Reacción</span>
                        <span class="tag-badge">NEMA 17</span>
                    </div>
                    <h3>TFF500</h3>
                    <p>Sensor de torque de reacción para medición directa del par transmitido por reductores NEMA 17.</p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-torque-sensor-de-torque-de-reaccion-tff500" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full srv-card-cta">Ver producto</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>Serie IAA (IAA105)</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/fsh04453.jpg" alt="Serie IAA (IAA105)" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Amplificador</span>
                        <span class="tag-badge">Analógico / PLC</span>
                    </div>
                    <h3>Serie IAA (IAA105)</h3>
                    <p>Amplificador de voltaje analógico configurable digitalmente para acondicionar la señal hacia el PLC.</p>
                    <a href="https://tienda.logicbus.com.mx/FSH04453_p_36735.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full srv-card-cta">Ver producto</a>
                </article>
            </div>
        </section>

        <!-- Marca Recomendada -->
        <section class="container mb-5" id="marcas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">MARCA RECOMENDADA</h2>
            <p class="st-sub">
                Fabricante especializado en sensores de par, celdas de carga y acondicionadores para control de movimiento.
            </p>

            <div class="products-grid px-0">
                <article class="product-card h-100 text-center">
                    <div class="product-img-box">
                        <span>FUTEK</span>
                        <img loading="lazy" src="../images/nuestras_marcas/webp/futek.webp" alt="FUTEK" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>FUTEK</h3>
                    <p>Sensores de par de reacción, amplificadores IAA y soluciones de medición de alta precisión.</p>
                    <a href="../futek" class="btn-circle btn-full srv-card-cta">Ver marca FUTEK</a>
                </article>
            </div>
        </section>

        <!-- Videos de la Aplicación -->
        <section class="container mb-5" id="videos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">VIDEOS DE LA APLICACIÓN</h2>
            <p class="st-sub">
                Demostraciones técnicas de FUTEK sobre medición de torque y control de fuerza.
            </p>

            <div class="products-grid">
                <article class="product-card h-100">
                    <span class="area-badge">Video FUTEK 1</span>
                    <a href="https://www.youtube.com/watch?v=j5yf6HRaWSQ" target="_blank" rel="noopener noreferrer" class="srv-video-card h-100">
                        <div class="srv-video-thumb">
                            <img loading="lazy" src="https://img.youtube.com/vi/j5yf6HRaWSQ/hqdefault.jpg" alt="Video FUTEK 1">
                            <em class="srv-video-play" aria-hidden="true"></em>
                        </div>
                        <h3>Video FUTEK 1</h3>
                        <p>Ver demostración en YouTube.</p>
                    </a>
                </article>

                <article class="product-card h-100">
                    <span class="area-badge">Video FUTEK 2</span>
                    <a href="https://www.youtube.com/watch?v=oET32jL106c" target="_blank" rel="noopener noreferrer" class="srv-video-card h-100">
                        <div class="srv-video-thumb">
                            <img loading="lazy" src="https://img.youtube.com/vi/oET32jL106c/hqdefault.jpg" alt="Video FUTEK 2">
                            <em class="srv-video-play" aria-hidden="true"></em>
                        </div>
                        <h3>Video FUTEK 2</h3>
                        <p>Ver demostración en YouTube.</p>
                    </a>
                </article>

                <article class="product-card h-100">
                    <span class="area-badge">Video FUTEK 3</span>
                    <a href="https://www.youtube.com/watch?v=cp9xINRLz1U" target="_blank" rel="noopener noreferrer" class="srv-video-card h-100">
                        <div class="srv-video-thumb">
                            <img loading="lazy" src="https://img.youtube.com/vi/cp9xINRLz1U/hqdefault.jpg" alt="Video FUTEK 3">
                            <em class="srv-video-play" aria-hidden="true"></em>
                        </div>
                        <h3>Video FUTEK 3</h3>
                        <p>Ver demostración en YouTube.</p>
                    </a>
                </article>
            </div>
        </section>

        <!-- Artículos Relacionados -->
        <section class="container mb-5" id="articulos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">ARTÍCULOS RELACIONADOS</h2>
            <p class="st-sub">
                Notas técnicas sobre calibración, instrumentación y control de procesos con celdas de carga y torque.
            </p>

            <div class="products-grid">
                <article class="product-card">
                    <span class="area-badge">Calibración</span>
                    <div class="product-img-box cover">
                        <span>Calibración de celdas</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2024/04/%C2%BFPor-que-es-importante-calibrar-una-celda-de-carga-scaled.jpg" alt="Por qué es importante calibrar las celdas de carga y los sensores de torque" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>Por qué es importante calibrar las celdas de carga y los sensores de torque</h3>
                    <p>Criterios de trazabilidad y exactitud para mantener lecturas confiables en prueba y operación.</p>
                    <a href="https://www.logicbus.com.mx/blog/por-que-es-importante-calibrar-las-celdas-de-carga-y-los-sensores-de-torque/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full srv-card-cta">Leer artículo</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Instrumentación</span>
                    <div class="product-img-box cover">
                        <span>Display exclusivo</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2024/02/Display-exclusivo-para-celdas-de-carga-scaled.png" alt="Display exclusivo para celdas de carga" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>Display exclusivo para celdas de carga</h3>
                    <p>Visualización directa y acondicionamiento para estaciones de prueba y supervisión local.</p>
                    <a href="https://www.logicbus.com.mx/blog/display-exclusivo-para-celdas-de-carga/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full srv-card-cta">Leer artículo</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Celdas de carga</span>
                    <div class="product-img-box cover">
                        <span>Control de procesos</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2024/01/CELDAS-DE-CARGA-EN-EL-CONTROL-DE-PROCESOS.png" alt="Celdas de carga en el control de procesos" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>Celdas de carga en el control de procesos</h3>
                    <p>Integración de medición de fuerza en lazos cerrados para validar desempeño mecánico.</p>
                    <a href="https://www.logicbus.com.mx/blog/celdas-de-carga-en-el-control-de-procesos/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full srv-card-cta">Leer artículo</a>
                </article>
            </div>
        </section>

        <!-- Preguntas Frecuentes (Acordeón Bootstrap 4) -->
        <section class="container mb-5" id="faq">
            <h2 class="section-title text-center mx-auto st-faq-heading">PREGUNTAS FRECUENTES</h2>

            <div class="accordion text-max-800 mx-auto" id="accordionFAQs">
                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading1">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse1" role="button" aria-expanded="true" aria-controls="collapse1">
                            <span>1. ¿Por qué medir el par con un sensor en lugar de estimarlo?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse1" class="collapse show" aria-labelledby="heading1" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Estimar el par de un servomotor de CC con potencia, voltaje y corriente de entrada es un método indirecto. Un sensor de par de reacción mide directamente el par de salida con más precisión.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading2">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse2" role="button" aria-expanded="false" aria-controls="collapse2">
                            <span>2. ¿Cómo funciona un sensor de par de reacción?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse2" class="collapse" aria-labelledby="heading2" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Se monta de forma que evita que el estator gire y mide ese par. Se cumple Treaction = -Tmotor, donde Tmotor es el par del motor más la caja de cambios.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading3">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse3" role="button" aria-expanded="false" aria-controls="collapse3">
                            <span>3. ¿Con qué reductores es compatible el TFF500?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse3" class="collapse" aria-labelledby="heading3" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Con cualquier reductor con patrón de montaje NEMA 17: 4 orificios para tornillos 4-40 en un BCD de 1.725 in. La caja debe tener orificios de paso, no roscas hembra. Hay personalización bajo pedido.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading4">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse4" role="button" aria-expanded="false" aria-controls="collapse4">
                            <span>4. ¿Para qué sirve el amplificador IAA?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse4" class="collapse" aria-labelledby="heading4" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Amplifica la señal del TFF500 para enviarla a un PLC y lograr control de torque en lazo cerrado.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading5">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse5" role="button" aria-expanded="false" aria-controls="collapse5">
                            <span>5. ¿Qué reductor se usa en el ejemplo?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse5" class="collapse" aria-labelledby="heading5" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            El ejemplo usa un reductor de ángulo planetario CGI Prime 017PLX con patrón NEMA 17.
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Contacto -->
    <section class="section-blue text-center py-5 mt-5 st-contact-section" id="contacto">
        <div class="container mb-5">
            <h2 class="title text-white mb-3 text-uppercase">¿Necesitas ayuda con tu proyecto?</h2>
            <p class="paragraph text-white text-max-800 mx-auto st-contact-lead">
                Cuéntanos qué servomotor y reductor usas, el rango de par y el PLC de tu sistema, y nuestros ingenieros te recomiendan el sensor y el amplificador adecuados.
            </p>
        </div>
        <div class="container">
            <div class="card shadow-lg border-0 st-contact-card">
                <iframe loading="lazy" title="Atención a clientes Logicbus" src="https://tienda.logicbus.mx/atencion-a-clientes" allowfullscreen class="st-contact-iframe"></iframe>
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

    <!-- JS interactivo en IIFE con 'use strict' en Vanilla JS -->
    <script>
    (function () {
        'use strict';

        var order = ['m', 't', 'i', 'p'];
        var cur = 0;
        var timer = null;

        function all(selector) {
            return Array.prototype.slice.call(document.querySelectorAll(selector));
        }
        function byId(id) {
            return document.getElementById(id);
        }

        function selectNode(id) {
            var idx = order.indexOf(id);
            cur = idx >= 0 ? idx : 0;

            all('.gx-n').forEach(function (btn) {
                var on = btn.getAttribute('data-n') === id;
                btn.classList.toggle('on', on);
                btn.setAttribute('aria-pressed', on ? 'true' : 'false');
            });

            all('.io-d').forEach(function (panel) {
                panel.classList.toggle('on', panel.getAttribute('data-n') === id);
            });
        }

        function stopTour() {
            if (timer) {
                clearInterval(timer);
                timer = null;
            }
            var playBtn = byId('ioPlay');
            if (playBtn) playBtn.innerHTML = '&#9654; Recorrer';
        }

        all('.gx-n').forEach(function (btn) {
            btn.addEventListener('click', function () {
                stopTour();
                selectNode(btn.getAttribute('data-n'));
            });
        });

        var playBtn = byId('ioPlay');
        if (playBtn) {
            playBtn.addEventListener('click', function () {
                if (timer) {
                    stopTour();
                    return;
                }
                playBtn.innerHTML = '&#10074;&#10074; Pausar';
                selectNode(order[cur]);
                timer = setInterval(function () {
                    cur = (cur + 1) % order.length;
                    selectNode(order[cur]);
                }, 3800);
            });
        }

        var nextBtn = byId('ioNext');
        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                stopTour();
                selectNode(order[(cur + 1) % order.length]);
            });
        }

        var prevBtn = byId('ioPrev');
        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                stopTour();
                selectNode(order[(cur + order.length - 1) % order.length]);
            });
        }

        if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            all('animateMotion').forEach(function (anim) {
                if (anim.parentNode) anim.parentNode.style.display = 'none';
            });
        }

        var UNIT = 'N\u00b7m';
        var DEC = 2;
        var BASE = 1;
        var BAD = 1.6;
        var LO = 0.9;
        var HI = 1.1;
        var YMIN = 0;
        var YMAX = 2;
        var JIT = 0.04;
        var base = BASE;
        var vals = [];
        var MAXP = 40;

        function mapY(v) {
            var clamped = Math.min(Math.max(v, YMIN), YMAX);
            return 150 - ((clamped - YMIN) / (YMAX - YMIN)) * 150;
        }

        var band = byId('gxBand');
        if (band) {
            band.setAttribute('y', String(mapY(HI)));
            band.setAttribute('height', String(Math.max(0, mapY(LO) - mapY(HI))));
        }

        function fmt(v) {
            return v.toFixed(DEC) + ' ' + UNIT;
        }

        function syncPresetButtons(v) {
            var bad = v < LO || v > HI;
            var okBtn = byId('gxOk');
            var badBtn = byId('gxBad');
            if (okBtn) okBtn.classList.toggle('on', !bad);
            if (badBtn) badBtn.classList.toggle('on', bad);
        }

        function render(v) {
            var bad = v < LO || v > HI;
            var canvas = byId('gxC');
            if (canvas && canvas.parentNode) {
                canvas.parentNode.classList.toggle('gx-alarm', bad);
            }

            var valEl = byId('gxV');
            if (valEl) {
                valEl.textContent = fmt(v);
                valEl.classList.toggle('bad', bad);
            }

            var statusEl = byId('gxS');
            if (statusEl) {
                statusEl.textContent = bad ? 'Fuera de rango' : 'En rango';
                statusEl.classList.toggle('bad', bad);
            }

            var lcd = byId('gxLcd');
            if (lcd) lcd.textContent = fmt(v);

            vals.push(v);
            if (vals.length > MAXP) vals.shift();

            var line = byId('gxLine');
            if (line) {
                var pts = vals.map(function (a, i) {
                    var x = (i * (400 / (MAXP - 1))).toFixed(1);
                    return x + ',' + mapY(a).toFixed(1);
                }).join(' ');
                line.setAttribute('points', pts);
                line.setAttribute('stroke', bad ? '#e5383b' : '#1f78c1');
            }
        }

        for (var i = 0; i < MAXP; i++) vals.push(BASE);

        var slider = byId('gxR');
        if (slider) {
            slider.addEventListener('input', function () {
                base = parseFloat(this.value);
                syncPresetButtons(base);
                render(base);
            });
        }

        var okBtn = byId('gxOk');
        if (okBtn) {
            okBtn.addEventListener('click', function () {
                base = BASE;
                if (slider) slider.value = String(BASE);
                syncPresetButtons(base);
                render(base);
            });
        }

        var badBtn = byId('gxBad');
        if (badBtn) {
            badBtn.addEventListener('click', function () {
                base = BAD;
                if (slider) slider.value = String(BAD);
                syncPresetButtons(base);
                render(base);
            });
        }

        setInterval(function () {
            if (document.hidden) return;
            render(base + (Math.random() - 0.5) * JIT);
        }, 1400);

        selectNode(order[0]);
        syncPresetButtons(BASE);
        render(BASE);
    })();
    </script>

    <?php echo isset($var_footer) ? $var_footer : ''; ?>
</body>
</html>