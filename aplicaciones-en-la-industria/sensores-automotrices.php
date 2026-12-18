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
    <title>Sensores automotrices para pruebas de durabilidad | Logicbus</title>
    <meta name="description" content="Sensores FUTEK para pruebas de durabilidad automotriz: fuerza de pinzamiento, asientos, pedales, steer-by-wire, dinamómetros y frenos. Diagrama interactivo y equipos recomendados.">
    <meta name="keywords" content="sensores automotrices, pruebas de durabilidad automotriz, FUTEK, LMD300, FMVSS 118, LCF456, ASTM D3574, MAU300, LAU220, QMA148, LCF400, TFF400, QLA307, ISO 26262, Logicbus">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.logicbus.com.mx/aplicaciones-en-la-industria/sensores-automotrices">
    <link rel="alternate" href="https://www.logicbus.com.mx/" hreflang="es-mx">
    <link rel="alternate" href="https://www.logicbus.com.mx/" hreflang="en-us">

    <!-- Open Graph / Social -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Sensores automotrices para pruebas de durabilidad | Logicbus">
    <meta property="og:description" content="Sensores FUTEK para pruebas de durabilidad automotriz: fuerza de pinzamiento, asientos, pedales, steer-by-wire, dinamómetros y frenos. Diagrama interactivo y equipos recomendados.">
    <meta property="og:url" content="https://www.logicbus.com.mx/aplicaciones-en-la-industria/sensores-automotrices">
    <meta property="og:locale" content="es_MX">
    <meta property="og:image" content="https://www.logicbus.com.mx/aplicaciones-en-la-industria/img/sensores-automotrices.jpg">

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
                "name": "Sensores automotrices para pruebas de durabilidad",
                "item": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/sensores-automotrices"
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
                "name": "¿Para qué sirven las pruebas de durabilidad automotriz?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Ayudan a fabricantes de vehículos y componentes a estimar la vida útil de sus productos, usando fuerzas y movimientos reales para validar diseños."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué sensor mide la fuerza de pinzamiento en ventanas?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Un sensor de fuerza de pinzamiento de la serie LMD300, para cumplir la norma FMVSS 118."
                }
            },
            {
                "@type": "Question",
                "name": "¿Cómo se prueba la durabilidad de un asiento?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Con una celda de carga tipo pancake LCF456 montada en el efector final de un robot, de acuerdo con ASTM D3574 B1."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué sensor se usa para los pedales?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "El sensor de fuerza de pedal LAU220 mide la fuerza aplicada al acelerador y al freno."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué se usa en un volante steer-by-wire?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "El sensor de par y empuje de perfil bajo QMA148."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué normas menciona la aplicación?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Entre otras, FMVSS 118, ASTM D3574 B1 / ISO 2439, SAE J2909, ECE R13H, ISO 7975, ISO 13849-1:2015, ISO 26262-1:2018 y FMVSS 206."
                }
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "HowTo",
        "name": "Cómo validar componentes automotrices con sensores de fuerza y par",
        "step": [
            {
                "@type": "HowToStep",
                "position": 1,
                "name": "Pantalla háptica",
                "text": "Celdas QLA414 en las esquinas de montaje miden la fuerza de toque."
            },
            {
                "@type": "HowToStep",
                "position": 2,
                "name": "Pinzamiento de ventanas y techos",
                "text": "Un sensor de la serie LMD300 mide la fuerza de pinzamiento para cumplir FMVSS 118."
            },
            {
                "@type": "HowToStep",
                "position": 3,
                "name": "Bisagras de puertas",
                "text": "Una celda en línea FUTEK LCM obtiene curvas fuerza-desplazamiento y fricción."
            },
            {
                "@type": "HowToStep",
                "position": 4,
                "name": "Durabilidad de asientos",
                "text": "Una celda LCF456 en el efector final de un robot, según ASTM D3574 B1."
            },
            {
                "@type": "HowToStep",
                "position": 5,
                "name": "Cambio de marchas manual",
                "text": "El MAU300 mide las cargas Fx y Fy."
            },
            {
                "@type": "HowToStep",
                "position": 6,
                "name": "Pedales de acelerador y freno",
                "text": "El LAU220 mide la fuerza de pedal."
            },
            {
                "@type": "HowToStep",
                "position": 7,
                "name": "Volante steer-by-wire",
                "text": "El QMA148 mide par y empuje con un perfil bajo."
            },
            {
                "@type": "HowToStep",
                "position": 8,
                "name": "Dinamómetro de motor",
                "text": "Una celda LCF400 mide la carga del brazo de torsión."
            },
            {
                "@type": "HowToStep",
                "position": 9,
                "name": "Brazos de suspensión",
                "text": "Celdas en línea con cada brazo miden las cargas."
            },
            {
                "@type": "HowToStep",
                "position": 10,
                "name": "Pinza de freno",
                "text": "La celda QLA307 calibra pinzas de sistemas de freno por cable."
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "Sensores automotrices para pruebas de durabilidad",
        "description": "Sensores FUTEK para pruebas de durabilidad automotriz: fuerza de pinzamiento, asientos, pedales, steer-by-wire, dinamómetros y frenos. Diagrama interactivo y equipos recomendados.",
        "mainEntityOfPage": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/sensores-automotrices",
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

    <!-- Estilos exclusivos del Hero, diagrama SVG interactivo y simulador de pinzamiento -->
    <style>
        .st-banner.st-banner--auto {
            background-image: linear-gradient(100deg, rgba(14, 36, 58, 0.94) 0%, rgba(34, 82, 122, 0.86) 55%, rgba(20, 50, 80, 0.72) 100%), url("https://www.logicbus.com.mx/aplicaciones-en-la-industria/img/sensores-automotrices.jpg");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .aut-banner-in {
            min-height: 240px;
        }
        .aut-banner-txt {
            flex: 1 1 100%;
            max-width: 860px;
        }
        .aut-kick {
            display: inline-block;
            font-size: 0.74rem;
            font-weight: 800;
            letter-spacing: 0.12em;
            color: #ffb066;
            margin-bottom: 12px;
        }
        .aut-banner-title {
            font-size: 2.15rem;
            font-weight: 800;
            line-height: 1.2;
            margin: 0 0 14px;
            color: #fff;
        }
        .aut-banner-lead {
            font-size: 1.08rem;
            line-height: 1.6;
            color: #e3edf6;
            margin: 0 0 20px;
        }
        .aut-adv-icon {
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
        .aut-adv-icon svg {
            width: 28px;
            height: 28px;
            stroke: var(--lb-primary, #22527A);
            fill: none;
            stroke-width: 1.8;
            stroke-linecap: round;
            stroke-linejoin: round;
        }
        .aut-adv-icon .tick {
            stroke: var(--lb-accent, #ff7e00);
            stroke-width: 2.2;
        }
        .aut-video-card {
            display: flex;
            flex-direction: column;
            text-decoration: none !important;
            color: inherit;
        }
        .aut-video-thumb {
            position: relative;
            width: 100%;
            aspect-ratio: 16 / 9;
            border-radius: 8px;
            overflow: hidden;
            background: #0f2942;
            margin-bottom: 14px;
        }
        .aut-video-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform 0.3s ease;
        }
        .product-card:hover .aut-video-thumb img {
            transform: scale(1.04);
        }
        .aut-video-play {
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
        .aut-video-play::after {
            content: "";
            position: absolute;
            left: 22px;
            top: 16px;
            border-left: 17px solid #fff;
            border-top: 12px solid transparent;
            border-bottom: 12px solid transparent;
        }
        .aut-card-cta {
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
            .aut-banner-title {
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
            <li class="breadcrumb-item active" aria-current="page">Sensores automotrices para pruebas de durabilidad</li>
        </ol>
    </nav>

    <!-- Banner Hero -->
    <section class="banner-container mb-5 st-banner st-banner--auto">
        <div class="st-banner-inner aut-banner-in">
            <div class="aut-banner-txt">
                <span class="aut-kick">APLICACIONES EN LA INDUSTRIA &middot; AUTOMOTRIZ Y PRUEBAS DE DURABILIDAD</span>
                <h1 class="aut-banner-title">Sensores automotrices para pruebas de durabilidad</h1>
                <p class="aut-banner-lead">
                    Mide fuerza, par y desplazamiento reales en pantallas, ventanas, asientos, pedales, volante, frenos y más, para validar diseños y estimar la vida útil de vehículos y componentes.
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
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">PRUEBAS AUTOMOTRICES CON SENSORES FUTEK</h2>
            <p class="st-sub">
                Toca cualquier prueba para ver qué sensor se usa, o mueve la fuerza del simulador de pinzamiento de ventana.
            </p>

            <div class="gx-wrap" id="gxW">
                <div class="gx-canvas" id="gxC">
                    <svg class="gx-svg" viewBox="0 0 1000 560" preserveAspectRatio="none" aria-hidden="true">
                        <rect x="15" y="15" width="970" height="285" rx="22" fill="#f3f7fb" stroke="#d6e2ed" stroke-width="2"></rect>
                        <rect x="15" y="330" width="970" height="215" rx="22" fill="#eefaf3" stroke="#9fd9b4" stroke-width="2"></rect>
                        <text x="38" y="46" class="gx-z">CARROCERÍA E INTERIOR</text>
                        <text x="38" y="361" class="gx-z">CONDUCCIÓN, TREN MOTRIZ Y CHASIS</text>
                        <g class="gx-lines" fill="none" stroke-linecap="round"></g>
                        <g class="gx-pk"></g>
                    </svg>
                    <button type="button" class="gx-n gxn-h" data-n="h" style="--x:10;--y:27" aria-pressed="false">
                        <span class="gx-m"><svg viewBox="0 0 48 48" aria-hidden="true"><rect x="8" y="16" width="32" height="16" rx="4" fill="#2f5fd0"></rect><circle cx="16" cy="24" r="3" fill="#fff"></circle><circle cx="32" cy="24" r="3" fill="#fff"></circle><path d="M19 24h10" stroke="#fff" stroke-width="2.4"></path></svg></span>
                        <span class="gxt"><b>Pantalla háptica</b><small>Fuerza de toque</small></span>
                    </button>
                    <button type="button" class="gx-n gxn-s" data-n="w" style="--x:30;--y:27" aria-pressed="false">
                        <span class="gx-m"><img src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LMD300.jpg" alt="LMD300" onerror="this.setAttribute('data-miss','1')"><span class="gx-lcd" id="gxLcd">60 N</span></span>
                        <span class="gxt"><b>Ventanas y techo</b><small>Fuerza de pinzamiento</small></span>
                    </button>
                    <button type="button" class="gx-n gxn-b" data-n="b" style="--x:50;--y:27" aria-pressed="false">
                        <span class="gx-m"><svg viewBox="0 0 48 48" aria-hidden="true"><rect x="8" y="16" width="32" height="16" rx="4" fill="#2f5fd0"></rect><circle cx="16" cy="24" r="3" fill="#fff"></circle><circle cx="32" cy="24" r="3" fill="#fff"></circle><path d="M19 24h10" stroke="#fff" stroke-width="2.4"></path></svg></span>
                        <span class="gxt"><b>Bisagras de puerta</b><small>Fuerza y fricción</small></span>
                    </button>
                    <button type="button" class="gx-n gxn-t" data-n="a" style="--x:70;--y:27" aria-pressed="false">
                        <span class="gx-m"><img src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LCF456.jpg" alt="LCF456" onerror="this.setAttribute('data-miss','1')"></span>
                        <span class="gxt"><b>Asientos</b><small>Durabilidad con robot</small></span>
                    </button>
                    <button type="button" class="gx-n gxn-g" data-n="g" style="--x:90;--y:27" aria-pressed="false">
                        <span class="gx-m"><img src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/MAU300.jpg" alt="MAU300" onerror="this.setAttribute('data-miss','1')"></span>
                        <span class="gxt"><b>Cambio de marchas</b><small>Cargas Fx y Fy</small></span>
                    </button>
                    <button type="button" class="gx-n gxn-p" data-n="p" style="--x:10;--y:78" aria-pressed="false">
                        <span class="gx-m"><img src="https://tienda.logicbus.com.mx/assets/images/36/FSH04404-1.jpg" alt="LAU220" onerror="this.setAttribute('data-miss','1')"></span>
                        <span class="gxt"><b>Pedales</b><small>Acelerador y freno</small></span>
                    </button>
                    <button type="button" class="gx-n gxn-v" data-n="v" style="--x:30;--y:78" aria-pressed="false">
                        <span class="gx-m"><img src="https://tienda.logicbus.com.mx/assets/images/QSH02089.jpg" alt="QMA148" onerror="this.setAttribute('data-miss','1')"></span>
                        <span class="gxt"><b>Volante steer-by-wire</b><small>Par y empuje</small></span>
                    </button>
                    <button type="button" class="gx-n gxn-d" data-n="d" style="--x:50;--y:78" aria-pressed="false">
                        <span class="gx-m"><img src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LCF400.jpg" alt="LCF400" onerror="this.setAttribute('data-miss','1')"></span>
                        <span class="gxt"><b>Dinamómetro de motor</b><small>Brazo de torsión</small></span>
                    </button>
                    <button type="button" class="gx-n gxn-u" data-n="u" style="--x:70;--y:78" aria-pressed="false">
                        <span class="gx-m"><svg viewBox="0 0 48 48" aria-hidden="true"><rect x="8" y="16" width="32" height="16" rx="4" fill="#2f5fd0"></rect><circle cx="16" cy="24" r="3" fill="#fff"></circle><circle cx="32" cy="24" r="3" fill="#fff"></circle><path d="M19 24h10" stroke="#fff" stroke-width="2.4"></path></svg></span>
                        <span class="gxt"><b>Brazos de suspensión</b><small>Carga en línea</small></span>
                    </button>
                    <button type="button" class="gx-n gxn-c" data-n="c" style="--x:90;--y:78" aria-pressed="false">
                        <span class="gx-m"><svg viewBox="0 0 48 48" aria-hidden="true"><rect x="8" y="16" width="32" height="16" rx="4" fill="#2f5fd0"></rect><circle cx="16" cy="24" r="3" fill="#fff"></circle><circle cx="32" cy="24" r="3" fill="#fff"></circle><path d="M19 24h10" stroke="#fff" stroke-width="2.4"></path></svg></span>
                        <span class="gxt"><b>Pinza de freno</b><small>Calibración brake-by-wire</small></span>
                    </button>
                </div>
                <div class="gx-leg">
                    <span><i class="gx-leg-cyan" aria-hidden="true"></i>Carrocería e interior</span>
                    <span><i class="gx-leg-blue" aria-hidden="true"></i>Tren motriz y chasis</span>
                    <span><i class="gx-leg-alert" aria-hidden="true"></i>Fuera de límite</span>
                </div>
            </div>

            <div class="st-chips mt-4 mb-3">
                <button type="button" class="st-chip on" id="ioPlay">&#9654; Recorrer</button>
                <button type="button" class="st-chip" id="ioPrev">Anterior</button>
                <button type="button" class="st-chip" id="ioNext">Siguiente</button>
            </div>

            <div id="ioDet" aria-live="polite">
                <div class="io-d" data-n="h" role="region" aria-label="Pantalla táctil con retroalimentación háptica">
                    <div class="io-dt"><span>Prueba 1</span><h3>Pantalla táctil con retroalimentación háptica</h3><p>Celdas QLA414 colocadas en las esquinas de montaje de la pantalla miden la fuerza de toque del usuario.</p><p class="io-ex">Modelo sin ficha en la tienda: cotízalo con un ingeniero.</p></div>
                    <div class="io-prs"><h4>Equipo recomendado</h4><div><a class="io-pr" href="#contacto"><b>QLA414</b><small>Nanosensor de fuerza para esquinas de montaje</small><i>Cotizar &rarr;</i></a></div></div>
                </div>
                <div class="io-d" data-n="w" role="region" aria-label="Pinzamiento de ventanas y techos corredizos">
                    <div class="io-dt"><span>Prueba 2</span><h3>Pinzamiento de ventanas y techos corredizos</h3><p>Un sensor de fuerza de pinzamiento de la serie LMD300 mide la fuerza al cerrar para cumplir la norma FMVSS 118. Prueba el simulador para ver cómo se detecta un exceso.</p><p class="io-ex">Prueba el simulador de esta página.</p></div>
                    <div class="io-prs"><h4>Equipo recomendado</h4><div><a class="io-pr" href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-aplicaciones-medicas-lmd300" target="_blank" rel="noopener noreferrer"><img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LMD300.jpg" alt="LMD300" onerror="this.setAttribute('data-miss','1')"><b>LMD300</b><small>Sensor de fuerza de pinzamiento</small><i>Ver producto &rarr;</i></a></div></div>
                </div>
                <div class="io-d" data-n="b" role="region" aria-label="Bisagras de puertas">
                    <div class="io-dt"><span>Prueba 3</span><h3>Bisagras de puertas</h3><p>Una celda de carga en línea FUTEK de la serie LCM permite obtener las curvas fuerza-desplazamiento y la fricción de la bisagra.</p><p class="io-ex">Modelo sin ficha en la tienda: cotízalo con un ingeniero.</p></div>
                    <div class="io-prs"><h4>Equipo recomendado</h4><div><a class="io-pr" href="#contacto"><b>Serie LCM</b><small>Celda de carga en línea</small><i>Cotizar &rarr;</i></a></div></div>
                </div>
                <div class="io-d" data-n="a" role="region" aria-label="Durabilidad de asientos">
                    <div class="io-dt"><span>Prueba 4</span><h3>Durabilidad de asientos</h3><p>Una celda de carga tipo pancake LCF456 se monta en el efector final de un robot para ciclar el asiento, de acuerdo con ASTM D3574 B1.</p><p class="io-ex">Conexión: ciclado con robot.</p></div>
                    <div class="io-prs"><h4>Equipo recomendado</h4><div><a class="io-pr" href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-pancake-lcf456" target="_blank" rel="noopener noreferrer"><img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LCF456.jpg" alt="LCF456" onerror="this.setAttribute('data-miss','1')"><b>LCF456</b><small>Celda de carga tipo pancake</small><i>Ver producto &rarr;</i></a></div></div>
                </div>
                <div class="io-d" data-n="g" role="region" aria-label="Cambio de marchas manual">
                    <div class="io-dt"><span>Prueba 5</span><h3>Cambio de marchas manual</h3><p>El sensor multieje MAU300 mide las cargas Fx y Fy que aplica el conductor a la palanca.</p><p class="io-ex">Conexión: dos ejes de carga.</p></div>
                    <div class="io-prs"><h4>Equipo recomendado</h4><div><a class="io-pr" href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-multi-ejes-mau300" target="_blank" rel="noopener noreferrer"><img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/MAU300.jpg" alt="MAU300" onerror="this.setAttribute('data-miss','1')"><b>MAU300</b><small>Celda de carga multieje</small><i>Ver producto &rarr;</i></a></div></div>
                </div>
                <div class="io-d" data-n="p" role="region" aria-label="Pedales de acelerador y freno">
                    <div class="io-dt"><span>Prueba 6</span><h3>Pedales de acelerador y freno</h3><p>El sensor de fuerza de pedal LAU220 mide la fuerza aplicada a cada pedal.</p><p class="io-ex">Conexión: fuerza de pedal.</p></div>
                    <div class="io-prs"><h4>Equipo recomendado</h4><div><a class="io-pr" href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-tipo-pedal-lau220" target="_blank" rel="noopener noreferrer"><img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/FSH04404-1.jpg" alt="LAU220" onerror="this.setAttribute('data-miss','1')"><b>LAU220</b><small>Sensor de fuerza para pedal</small><i>Ver producto &rarr;</i></a></div></div>
                </div>
                <div class="io-d" data-n="v" role="region" aria-label="Volante steer-by-wire">
                    <div class="io-dt"><span>Prueba 7</span><h3>Volante steer-by-wire</h3><p>El sensor de par y empuje de perfil bajo QMA148 mide el par y el empuje en el sistema de dirección electrónica.</p><p class="io-ex">Conexión: par y empuje.</p></div>
                    <div class="io-prs"><h4>Equipo recomendado</h4><div><a class="io-pr" href="https://tienda.logicbus.com.mx/QSH02089_p_31691.html" target="_blank" rel="noopener noreferrer"><img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/QSH02089.jpg" alt="QMA148" onerror="this.setAttribute('data-miss','1')"><b>QMA148</b><small>Sensor de par y empuje de bajo perfil</small><i>Ver producto &rarr;</i></a></div></div>
                </div>
                <div class="io-d" data-n="d" role="region" aria-label="Dinamómetro de motor con brazo de torsión">
                    <div class="io-dt"><span>Prueba 8</span><h3>Dinamómetro de motor con brazo de torsión</h3><p>Una celda de carga LCF400 mide la carga del brazo de torsión en el dinamómetro de motor. Para medir par de reacción, también está disponible el sensor TFF400.</p><p class="io-ex">Conexión: carga del brazo.</p></div>
                    <div class="io-prs"><h4>Equipo recomendado</h4><div><a class="io-pr" href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-pancake-lcf400" target="_blank" rel="noopener noreferrer"><img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LCF400.jpg" alt="LCF400" onerror="this.setAttribute('data-miss','1')"><b>LCF400</b><small>Celda de carga tipo pancake</small><i>Ver producto &rarr;</i></a><a class="io-pr" href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-torque-sensor-de-torque-de-reaccion-tff400" target="_blank" rel="noopener noreferrer"><img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/TFF400.jpg" alt="TFF400" onerror="this.setAttribute('data-miss','1')"><b>TFF400</b><small>Sensor de torque de reacción</small><i>Ver producto &rarr;</i></a></div></div>
                </div>
                <div class="io-d" data-n="u" role="region" aria-label="Brazos de suspensión">
                    <div class="io-dt"><span>Prueba 9</span><h3>Brazos de suspensión</h3><p>Se instalan celdas de carga en línea con cada brazo de la suspensión para medir las cargas durante la prueba.</p><p class="io-ex">El modelo depende de tu prueba: cotízalo.</p></div>
                    <div class="io-prs"><h4>Equipo recomendado</h4><div><a class="io-pr" href="#contacto"><b>Celdas en línea</b><small>Para brazos de suspensión, modelo según tu prueba</small><i>Cotizar &rarr;</i></a></div></div>
                </div>
                <div class="io-d" data-n="c" role="region" aria-label="Pinza de freno">
                    <div class="io-dt"><span>Prueba 10</span><h3>Pinza de freno</h3><p>La celda QLA307 permite calibrar las pinzas de freno en sistemas de freno por cable.</p><p class="io-ex">Modelo sin ficha en la tienda: cotízalo con un ingeniero.</p></div>
                    <div class="io-prs"><h4>Equipo recomendado</h4><div><a class="io-pr" href="#contacto"><b>QLA307</b><small>Celda de fuerza para pinzas de freno</small><i>Cotizar &rarr;</i></a></div></div>
                </div>
            </div>

            <div class="gx-sim">
                <div>
                    <h3>Simulador de fuerza de pinzamiento en ventana</h3>
                    <p>Mueve el control para simular la fuerza que mide un sensor LMD300 al cerrar una ventana. El límite de este ejemplo es de 100 N y es solo ilustrativo: confirma el valor exigido por FMVSS 118 y por tu especificación.</p>
                    <div class="mb-2"><span class="gx-val" id="gxV">60 N</span><span class="gx-st" id="gxS">En rango</span></div>
                    <input type="range" id="gxR" min="0" max="150" step="1" value="60" aria-label="Fuerza de pinzamiento simulada en newtons">
                    <div class="st-chips gx-sim-chips">
                        <button type="button" class="st-chip on" id="gxOk">Condición normal</button>
                        <button type="button" class="st-chip" id="gxBad">Simular desviación</button>
                    </div>
                    <div class="gx-toast" id="gxT" role="alert">Fuerza fuera de límite. La prueba falla y se registra el valor para ajustar el diseño.</div>
                </div>
                <div class="gx-chart">
                    <svg viewBox="0 0 400 150" preserveAspectRatio="none" aria-label="Gráfica simulada">
                        <rect x="0" y="0" width="400" height="150" fill="#ffffff"></rect>
                        <rect id="gxBand" x="0" y="0" width="400" height="0" fill="#d8f5e3"></rect>
                        <polyline id="gxLine" fill="none" stroke="#1f78c1" stroke-width="2.5" points=""></polyline>
                    </svg>
                    <small>Vista del sistema de prueba: fuerza simulada con límite de ejemplo de 100 N.</small>
                </div>
            </div>
        </section>

        <!-- Pruebas que puedes validar (tarjetas con número flotante) -->
        <section class="container py-4 mb-5" id="como-funciona">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">PRUEBAS QUE PUEDES VALIDAR</h2>
            <p class="st-sub">
                Cobertura desde carrocería e interior hasta tren motriz, dirección y frenado.
            </p>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">1</div>
                        <h5 class="mt-3 st-step-title">Pantalla háptica</h5>
                        <p class="mb-0 text-muted st-step-text">Celdas QLA414 en las esquinas de montaje miden la fuerza de toque.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">2</div>
                        <h5 class="mt-3 st-step-title">Pinzamiento de ventanas y techos</h5>
                        <p class="mb-0 text-muted st-step-text">Un sensor de la serie LMD300 mide la fuerza de pinzamiento para cumplir FMVSS 118.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">3</div>
                        <h5 class="mt-3 st-step-title">Bisagras de puertas</h5>
                        <p class="mb-0 text-muted st-step-text">Una celda en línea FUTEK LCM obtiene curvas fuerza-desplazamiento y fricción.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">4</div>
                        <h5 class="mt-3 st-step-title">Durabilidad de asientos</h5>
                        <p class="mb-0 text-muted st-step-text">Una celda LCF456 en el efector final de un robot, según ASTM D3574 B1.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">5</div>
                        <h5 class="mt-3 st-step-title">Cambio de marchas manual</h5>
                        <p class="mb-0 text-muted st-step-text">El MAU300 mide las cargas Fx y Fy.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">6</div>
                        <h5 class="mt-3 st-step-title">Pedales de acelerador y freno</h5>
                        <p class="mb-0 text-muted st-step-text">El LAU220 mide la fuerza de pedal.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">7</div>
                        <h5 class="mt-3 st-step-title">Volante steer-by-wire</h5>
                        <p class="mb-0 text-muted st-step-text">El QMA148 mide par y empuje con un perfil bajo.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">8</div>
                        <h5 class="mt-3 st-step-title">Dinamómetro de motor</h5>
                        <p class="mb-0 text-muted st-step-text">Una celda LCF400 mide la carga del brazo de torsión.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">9</div>
                        <h5 class="mt-3 st-step-title">Brazos de suspensión</h5>
                        <p class="mb-0 text-muted st-step-text">Celdas en línea con cada brazo miden las cargas.</p>
                    </article>
                </div>
                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">10</div>
                        <h5 class="mt-3 st-step-title">Pinza de freno</h5>
                        <p class="mb-0 text-muted st-step-text">La celda QLA307 calibra pinzas de sistemas de freno por cable.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Capacidades de la Aplicación -->
        <section class="container mb-5" id="ventajas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">CAPACIDADES DE LA APLICACIÓN</h2>
            <p class="st-sub">
                Ensayos de vida útil, fatiga, torsión y seguridad funcional alineados con estándares automotrices.
            </p>

            <div class="st-cases-grid">
                <div class="st-case-card">
                    <div class="st-case-meta"><span class="st-case-sector">Vida útil</span></div>
                    <div class="aut-adv-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path class="tick" d="M7.5 12.5l3 3 6-7"></path></svg></div>
                    <h4>Pruebas de durabilidad y rendimiento</h4>
                    <p>Fuerzas y movimientos reales para estimar la vida útil de productos y validar diseños.</p>
                </div>
                <div class="st-case-card">
                    <div class="st-case-meta"><span class="st-case-sector">Ciclado</span></div>
                    <div class="aut-adv-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M12 3s6 6.5 6 11a6 6 0 0 1-12 0c0-4.5 6-11 6-11z"></path><path d="M9 14a3 3 0 0 0 3 3"></path></svg></div>
                    <h4>Fatiga y vibración</h4>
                    <p>Sensores para ensayos de fatiga, vibración y ciclado de componentes.</p>
                </div>
                <div class="st-case-card">
                    <div class="st-case-meta"><span class="st-case-sector">Dirección</span></div>
                    <div class="aut-adv-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M14.7 6.3a4 4 0 0 0 5 5L21 13l-8 8-4-4 8-8zM3 21l4-4"></path></svg></div>
                    <h4>Torsión y rotación</h4>
                    <p>Medición de par y empuje en dirección, dinamómetros y otros sistemas.</p>
                </div>
                <div class="st-case-card">
                    <div class="st-case-meta"><span class="st-case-sector">Cargas</span></div>
                    <div class="aut-adv-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><rect x="4" y="5" width="16" height="11" rx="1"></rect><path d="M2 20h20M8 10l2 2 4-4"></path></svg></div>
                    <h4>Durabilidad multieje</h4>
                    <p>Celdas multieje para medir varias cargas a la vez.</p>
                </div>
                <div class="st-case-card">
                    <div class="st-case-meta"><span class="st-case-sector">Normativa</span></div>
                    <div class="aut-adv-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"></circle><path class="tick" d="M7.5 12.5l3 3 6-7"></path></svg></div>
                    <h4>Seguridad funcional</h4>
                    <p>Validación de circuitos de control electromecánicos, con referencia a normas como ISO 13849-1 e ISO 26262-1.</p>
                </div>
            </div>
        </section>

        <!-- Equipos Recomendados -->
        <section class="container mb-5" id="equipos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">EQUIPOS RECOMENDADOS</h2>
            <p class="st-sub">
                Sensores de pinzamiento, celdas tipo pancake, multieje, de pedal, par/empuje y extremo de varilla.
            </p>

            <div class="products-grid">
                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box"><span>LMD300</span><img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LMD300.jpg" alt="LMD300" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';"></div>
                    <div class="tags-container"><span class="tag-badge">Pinzamiento</span><span class="tag-badge">FMVSS 118</span></div>
                    <h3>LMD300</h3>
                    <p>Sensor de fuerza de pinzamiento para ensayos de cierre en ventanas y techos corredizos.</p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-aplicaciones-medicas-lmd300" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full aut-card-cta">Ver producto</a>
                </article>
                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box"><span>TFF400</span><img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/TFF400.jpg" alt="TFF400" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';"></div>
                    <div class="tags-container"><span class="tag-badge">Torque</span><span class="tag-badge">Reacción</span></div>
                    <h3>TFF400</h3>
                    <p>Sensor de torque de reacción para bancos de prueba y dinamómetros.</p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-torque-sensor-de-torque-de-reaccion-tff400" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full aut-card-cta">Ver producto</a>
                </article>
                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box"><span>LCF456</span><img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LCF456.jpg" alt="LCF456" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';"></div>
                    <div class="tags-container"><span class="tag-badge">Pancake</span><span class="tag-badge">Asientos</span></div>
                    <h3>LCF456</h3>
                    <p>Celda de carga tipo pancake para ciclado robotizado de asientos según ASTM D3574 B1.</p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-pancake-lcf456" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full aut-card-cta">Ver producto</a>
                </article>
                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box"><span>LCF400</span><img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LCF400.jpg" alt="LCF400" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';"></div>
                    <div class="tags-container"><span class="tag-badge">Pancake</span><span class="tag-badge">Dinamómetro</span></div>
                    <h3>LCF400</h3>
                    <p>Celda de carga tipo pancake para medir la carga del brazo de torsión en dinamómetros.</p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-pancake-lcf400" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full aut-card-cta">Ver producto</a>
                </article>
                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box"><span>MAU300</span><img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/MAU300.jpg" alt="MAU300" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';"></div>
                    <div class="tags-container"><span class="tag-badge">Multieje</span><span class="tag-badge">Transmisión</span></div>
                    <h3>MAU300</h3>
                    <p>Celda de carga multieje para medir cargas Fx y Fy en palancas de cambio manual.</p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-multi-ejes-mau300" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full aut-card-cta">Ver producto</a>
                </article>
                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box"><span>LAU220</span><img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/FSH04404-1.jpg" alt="LAU220" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';"></div>
                    <div class="tags-container"><span class="tag-badge">Pedales</span><span class="tag-badge">Freno</span></div>
                    <h3>LAU220</h3>
                    <p>Sensor de fuerza para pedal orientado a pruebas de acelerador y freno.</p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-tipo-pedal-lau220" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full aut-card-cta">Ver producto</a>
                </article>
                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box"><span>QMA148</span><img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/QSH02089.jpg" alt="QMA148" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';"></div>
                    <div class="tags-container"><span class="tag-badge">Bajo Perfil</span><span class="tag-badge">Steer-by-wire</span></div>
                    <h3>QMA148</h3>
                    <p>Sensor de par y empuje de bajo perfil para sistemas de dirección electrónica.</p>
                    <a href="https://tienda.logicbus.com.mx/QSH02089_p_31691.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full aut-card-cta">Ver producto</a>
                </article>
                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box"><span>LCB400</span><img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LCB400.jpg" alt="LCB400" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';"></div>
                    <div class="tags-container"><span class="tag-badge">Extremo de Varilla</span><span class="tag-badge">Actuación</span></div>
                    <h3>LCB400</h3>
                    <p>Celda de carga de extremo de varilla para acoplamientos mecánicos en pruebas de durabilidad.</p>
                    <a href="https://tienda.logicbus.com.mx/LCB400_c_1836.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full aut-card-cta">Ver producto</a>
                </article>
            </div>
        </section>

        <!-- Marca Recomendada -->
        <section class="container mb-5" id="marcas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">MARCA RECOMENDADA</h2>
            <p class="st-sub">
                Fabricante especializado en celdas de carga, sensores de par y soluciones de validación para la industria automotriz.
            </p>

            <div class="products-grid px-0">
                <article class="product-card h-100 text-center">
                    <div class="product-img-box"><span>FUTEK</span><img loading="lazy" src="../images/nuestras_marcas/webp/futek.webp" alt="FUTEK" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';"></div>
                    <h3>FUTEK</h3>
                    <p>Celdas de carga pancake, multieje, de pinzamiento, pedal y par para ensayos de durabilidad.</p>
                    <a href="../futek" class="btn-circle btn-full aut-card-cta">Ver marca FUTEK</a>
                </article>
            </div>
        </section>

        <!-- Videos de la Aplicación -->
        <section class="container mb-5" id="videos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">VIDEOS DE LA APLICACIÓN</h2>
            <p class="st-sub">
                Demostraciones técnicas de FUTEK sobre medición de fuerza, par y validación de componentes.
            </p>

            <div class="products-grid">
                <article class="product-card h-100">
                    <span class="area-badge">Video FUTEK 1</span>
                    <a href="https://www.youtube.com/watch?v=j5yf6HRaWSQ" target="_blank" rel="noopener noreferrer" class="aut-video-card h-100">
                        <div class="aut-video-thumb"><img loading="lazy" src="https://img.youtube.com/vi/j5yf6HRaWSQ/hqdefault.jpg" alt="Video FUTEK 1"><em class="aut-video-play" aria-hidden="true"></em></div>
                        <h3>Video FUTEK 1</h3>
                        <p>Ver demostración en YouTube.</p>
                    </a>
                </article>
                <article class="product-card h-100">
                    <span class="area-badge">Video FUTEK 2</span>
                    <a href="https://www.youtube.com/watch?v=oET32jL106c" target="_blank" rel="noopener noreferrer" class="aut-video-card h-100">
                        <div class="aut-video-thumb"><img loading="lazy" src="https://img.youtube.com/vi/oET32jL106c/hqdefault.jpg" alt="Video FUTEK 2"><em class="aut-video-play" aria-hidden="true"></em></div>
                        <h3>Video FUTEK 2</h3>
                        <p>Ver demostración en YouTube.</p>
                    </a>
                </article>
                <article class="product-card h-100">
                    <span class="area-badge">Video FUTEK 3</span>
                    <a href="https://www.youtube.com/watch?v=cp9xINRLz1U" target="_blank" rel="noopener noreferrer" class="aut-video-card h-100">
                        <div class="aut-video-thumb"><img loading="lazy" src="https://img.youtube.com/vi/cp9xINRLz1U/hqdefault.jpg" alt="Video FUTEK 3"><em class="aut-video-play" aria-hidden="true"></em></div>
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
                    <div class="product-img-box cover"><span>Calibración de celdas</span><img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2024/04/%C2%BFPor-que-es-importante-calibrar-una-celda-de-carga-scaled.jpg" alt="Por qué es importante calibrar las celdas de carga y los sensores de torque" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';"></div>
                    <h3>Por qué es importante calibrar las celdas de carga y los sensores de torque</h3>
                    <p>Criterios de trazabilidad y exactitud para mantener lecturas confiables en prueba y operación.</p>
                    <a href="https://www.logicbus.com.mx/blog/por-que-es-importante-calibrar-las-celdas-de-carga-y-los-sensores-de-torque/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full aut-card-cta">Leer artículo</a>
                </article>
                <article class="product-card">
                    <span class="area-badge">Instrumentación</span>
                    <div class="product-img-box cover"><span>Display exclusivo</span><img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2024/02/Display-exclusivo-para-celdas-de-carga-scaled.png" alt="Display exclusivo para celdas de carga" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';"></div>
                    <h3>Display exclusivo para celdas de carga</h3>
                    <p>Visualización directa y acondicionamiento para estaciones de prueba y supervisión local.</p>
                    <a href="https://www.logicbus.com.mx/blog/display-exclusivo-para-celdas-de-carga/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full aut-card-cta">Leer artículo</a>
                </article>
                <article class="product-card">
                    <span class="area-badge">Celdas de carga</span>
                    <div class="product-img-box cover"><span>Control de procesos</span><img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2024/01/CELDAS-DE-CARGA-EN-EL-CONTROL-DE-PROCESOS.png" alt="Celdas de carga en el control de procesos" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';"></div>
                    <h3>Celdas de carga en el control de procesos</h3>
                    <p>Integración de medición de fuerza en lazos cerrados para validar desempeño mecánico.</p>
                    <a href="https://www.logicbus.com.mx/blog/celdas-de-carga-en-el-control-de-procesos/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full aut-card-cta">Leer artículo</a>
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
                            <span>1. ¿Para qué sirven las pruebas de durabilidad automotriz?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse1" class="collapse show" aria-labelledby="heading1" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Ayudan a fabricantes de vehículos y componentes a estimar la vida útil de sus productos, usando fuerzas y movimientos reales para validar diseños.
                        </div>
                    </div>
                </div>
                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading2">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse2" role="button" aria-expanded="false" aria-controls="collapse2">
                            <span>2. ¿Qué sensor mide la fuerza de pinzamiento en ventanas?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse2" class="collapse" aria-labelledby="heading2" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Un sensor de fuerza de pinzamiento de la serie LMD300, para cumplir la norma FMVSS 118.
                        </div>
                    </div>
                </div>
                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading3">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse3" role="button" aria-expanded="false" aria-controls="collapse3">
                            <span>3. ¿Cómo se prueba la durabilidad de un asiento?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse3" class="collapse" aria-labelledby="heading3" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Con una celda de carga tipo pancake LCF456 montada en el efector final de un robot, de acuerdo con ASTM D3574 B1.
                        </div>
                    </div>
                </div>
                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading4">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse4" role="button" aria-expanded="false" aria-controls="collapse4">
                            <span>4. ¿Qué sensor se usa para los pedales?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse4" class="collapse" aria-labelledby="heading4" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            El sensor de fuerza de pedal LAU220 mide la fuerza aplicada al acelerador y al freno.
                        </div>
                    </div>
                </div>
                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading5">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse5" role="button" aria-expanded="false" aria-controls="collapse5">
                            <span>5. ¿Qué se usa en un volante steer-by-wire?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse5" class="collapse" aria-labelledby="heading5" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            El sensor de par y empuje de perfil bajo QMA148.
                        </div>
                    </div>
                </div>
                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading6">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse6" role="button" aria-expanded="false" aria-controls="collapse6">
                            <span>6. ¿Qué normas menciona la aplicación?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse6" class="collapse" aria-labelledby="heading6" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Entre otras, FMVSS 118, ASTM D3574 B1 / ISO 2439, SAE J2909, ECE R13H, ISO 7975, ISO 13849-1:2015, ISO 26262-1:2018 y FMVSS 206.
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
                Cuéntanos qué componente quieres validar, la fuerza o el par esperado y la norma que debes cumplir, y nuestros ingenieros te recomiendan el sensor adecuado.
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

        var order = ['h', 'w', 'b', 'a', 'g', 'p', 'v', 'd', 'u', 'c'];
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

        var UNIT = 'N';
        var DEC = 0;
        var BASE = 60;
        var BAD = 125;
        var LO = 0;
        var HI = 100;
        var YMIN = 0;
        var YMAX = 150;
        var JIT = 6;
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