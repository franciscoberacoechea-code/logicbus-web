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
    <title>Medición de torque con celdas de carga | Logicbus</title>
    <meta name="description" content="Mide torque con una celda de carga LCF400 usando Torque = Fuerza x Distancia. Amplificadores IAA e IDA100, pantalla IPM650, módulo USB220 y software SENSIT.">
    <meta name="keywords" content="medicion de torque con celdas de carga, celda de carga de torque, dinamometro de torque, pruebas de frenos y motores, Torque Fuerza por Distancia, FUTEK LCF400, celda de carga tipo pancake, amplificador serie IAA, amplificador IDA100, pantalla IPM650, modulo USB220, software SENSIT, FUTEK Mexico, Logicbus">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.logicbus.com.mx/aplicaciones-en-la-industria/medicion-de-torque-con-celdas-de-carga">

    <!-- Open Graph / Social -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Medición de torque con celdas de carga | Logicbus">
    <meta property="og:description" content="Mide torque con una celda de carga LCF400 usando Torque = Fuerza x Distancia. Amplificadores IAA e IDA100, pantalla IPM650, módulo USB220 y software SENSIT.">
    <meta property="og:url" content="https://www.logicbus.com.mx/aplicaciones-en-la-industria/medicion-de-torque-con-celdas-de-carga">
    <meta property="og:locale" content="es_MX">
    <meta property="og:image" content="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LCF400.jpg">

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
                "name": "Medición de torque con celdas de carga",
                "item": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/medicion-de-torque-con-celdas-de-carga"
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "HowTo",
        "name": "Cómo medir torque con una celda de carga",
        "step": [
            {
                "@type": "HowToStep",
                "position": 1,
                "name": "Torque en un freno",
                "text": "Un freno tiene un brazo de momento fijado a una distancia específica desde el centro del eje de rotación."
            },
            {
                "@type": "HowToStep",
                "position": 2,
                "name": "Medición de fuerza con la celda LCF400",
                "text": "En el extremo del brazo se coloca una celda de carga LCF400 que mide la fuerza generada a través del brazo mientras el freno resiste el movimiento. Actúa como un transductor de torque con la ecuación Torque = Fuerza x Distancia. Resiste cargas externas y cambios repentinos en la salida del motor."
            },
            {
                "@type": "HowToStep",
                "position": 3,
                "name": "Amplificación y transmisión de la señal",
                "text": "La señal de la LCF400 se amplifica con un amplificador analógico de la serie IAA y se envía a un DAQ, se muestra en una pantalla de panel IPM650 o se registra con el módulo USB220 en una PC con el software SENSIT."
            },
            {
                "@type": "HowToStep",
                "position": 4,
                "name": "Conversión de fuerza a torque",
                "text": "Cualquier fuerza medida se multiplica por la distancia al centro del motor para obtener el torque. Con SENSIT la conversión se hace automáticamente, en tiempo real."
            },
            {
                "@type": "HowToStep",
                "position": 5,
                "name": "Monitoreo en tiempo real",
                "text": "El IDA100 monitorea el torque con SENSIT y, al mismo tiempo, entrega una salida analógica para cerrar el lazo con un controlador de motor."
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
                "name": "¿Cómo se mide el torque con una celda de carga?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Se aplica la ecuación Torque = Fuerza x Distancia. La celda mide la fuerza en el extremo de un brazo de momento de longitud conocida y esa fuerza se multiplica por la distancia al centro del eje para obtener el torque."
                }
            },
            {
                "@type": "Question",
                "name": "¿Cuándo conviene usar una celda de carga en vez de un sensor de torque?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Cuando no es posible acoplar un sensor de torque rotatorio en línea con el eje ni montar el motor sobre un sensor de reacción, como en un dinamómetro de torque."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué celda de carga se usa para medir torque en un freno?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "La celda de carga universal tipo pancake LCF400 de FUTEK, que resiste cargas externas y cambios repentinos en la salida del motor."
                }
            },
            {
                "@type": "Question",
                "name": "¿Cómo se amplifica y registra la señal?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Con un amplificador de la serie IAA hacia un DAQ, una pantalla IPM650 de panel o el módulo USB220 con el software SENSIT en una PC."
                }
            },
            {
                "@type": "Question",
                "name": "¿Se puede convertir la fuerza a torque automáticamente?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Sí. El software SENSIT incluye una función matemática que convierte la fuerza en torque en tiempo real."
                }
            },
            {
                "@type": "Question",
                "name": "¿Para qué sirve el IDA100 en esta aplicación?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Es un amplificador configurable digitalmente con salida digital y analógica. Monitorea el torque con SENSIT y entrega una salida analógica para cerrar el lazo con un controlador de motor."
                }
            },
            {
                "@type": "Question",
                "name": "¿Por qué es importante calibrar la celda de carga?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "La calibración mantiene la trazabilidad y la confiabilidad de las mediciones de fuerza y torque. Si quieres profundizar, consulta nuestro artículo sobre calibración de celdas de carga y sensores de torque."
                }
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "Medición de torque con celdas de carga",
        "description": "Cómo medir torque con una celda de carga LCF400 usando Torque = Fuerza x Distancia, con amplificadores IAA, IDA100, IPM650, USB220 y software SENSIT.",
        "mainEntityOfPage": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/medicion-de-torque-con-celdas-de-carga",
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

    <!-- Estilos exclusivos del Hero de aplicación, diagrama SVG de torque y simulador interactivo -->
    <style>
        .st-banner.st-banner--torque {
            background-image: linear-gradient(100deg, rgba(14, 36, 58, 0.92) 0%, rgba(34, 82, 122, 0.84) 55%, rgba(20, 50, 80, 0.66) 100%), url("https://www.logicbus.com.mx/aplicaciones-en-la-industria/img/aplicaciones-en-la-industria.png");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        @media (max-width: 767.98px) {
            .st-banner.st-banner--torque {
                background-image: linear-gradient(180deg, rgba(14, 36, 58, 0.92) 0%, rgba(34, 82, 122, 0.86) 100%), url("https://www.logicbus.com.mx/aplicaciones-en-la-industria/img/banner-mobile.webp");
            }
        }
        .gx-wrap {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 4px 22px rgba(20, 40, 60, 0.1);
            padding: 20px;
        }
        .gx-canvas {
            position: relative;
            aspect-ratio: 1000 / 760;
            width: 100%;
        }
        .gx-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }
        .gx-g,
        .gx-subgrid-4,
        .gx-subgrid-3 {
            display: contents;
        }
        .gx-gt,
        .gx-jp,
        .gx-cn {
            display: none;
        }
        .gx-zw {
            font: 800 10px 'Segoe UI', Arial, sans-serif;
            letter-spacing: 0.1em;
            fill: #ffffff;
        }
        .gx-lb {
            font: 800 12px 'Segoe UI', Arial, sans-serif;
            paint-order: stroke;
            stroke: #ffffff;
            stroke-width: 4px;
        }
        .gx-lines path {
            transition: opacity 0.25s ease, filter 0.25s ease;
        }
        .gx-svg path.mech,
        .gx-svg circle.mech {
            opacity: 0.65;
        }
        .gx-svg path.sig,
        .gx-svg circle.sig {
            opacity: 1;
            transition: opacity 0.25s ease;
        }
        .gx-wrap[data-rt="ida"] .sig:not(.r-ida),
        .gx-wrap[data-rt="ipm"] .sig:not(.r-ipm),
        .gx-wrap[data-rt="iaa"] .sig:not(.r-iaa),
        .gx-wrap[data-rt="usb"] .sig:not(.r-usb) {
            opacity: 0.14;
        }
        .gx-alarm .gx-lines path.sig {
            filter: drop-shadow(0 0 4px rgba(229, 56, 59, 0.55));
        }
        .gx-d {
            fill: #ffffff;
            stroke: rgba(0, 0, 0, 0.25);
            stroke-width: 1;
        }
        .gx-d.mech {
            fill: #ffffff;
        }
        .gx-d.sig {
            fill: #fff6d8;
        }
        .gx-alarm .gx-d {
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
            width: 15.5%;
            min-width: 118px;
            text-align: center;
            background: rgba(255, 255, 255, 0.98);
            border: 2px solid #dfe8f1;
            border-radius: 16px;
            padding: 8px 8px;
            box-shadow: 0 3px 12px rgba(20, 40, 60, 0.12);
            transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
            z-index: 2;
        }
        .gxn-brake { --x: 50; --y: 10; }
        .gxn-arm   { --x: 50; --y: 28; }
        .gxn-lcf   { --x: 50; --y: 47.5; }
        .gxn-ida   { --x: 12; --y: 72; }
        .gxn-ipm   { --x: 37; --y: 72; }
        .gxn-iaa   { --x: 62; --y: 72; }
        .gxn-usb   { --x: 87; --y: 72; }
        .gxn-mot   { --x: 12; --y: 90; }
        .gxn-daq   { --x: 50; --y: 90; }
        .gxn-pc    { --x: 75; --y: 90; }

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
            height: 56px;
            position: relative;
        }
        .gx-m img {
            max-width: 100%;
            max-height: 56px;
            object-fit: contain;
        }
        .gx-m img[data-miss] {
            display: none;
        }
        .gx-m svg {
            width: 52px;
            height: 52px;
        }
        .gx-lcd {
            position: absolute;
            right: -2px;
            bottom: 0;
            background: #0f2a1d;
            color: #7dffb2;
            font: 700 0.7rem / 1 monospace;
            padding: 3px 5px;
            border-radius: 5px;
            transition: background-color 0.2s ease, color 0.2s ease;
        }
        .gx-alarm .gxn-lcf {
            border-color: #e5383b;
            animation: gxBlink 0.65s infinite;
        }
        .gx-alarm .gx-lcd {
            background: #4a0d10;
            color: #ff8d8f;
        }
        @keyframes gxBlink {
            50% {
                box-shadow: 0 0 0 10px rgba(229, 56, 59, 0.2);
            }
        }
        .gx-n b {
            display: block;
            color: var(--lb-primary, #22527A);
            font-size: 0.85rem;
            line-height: 1.15;
            margin-top: 4px;
        }
        .gx-n small {
            display: block;
            color: #6b7c8d;
            font-size: 0.72rem;
            line-height: 1.2;
            margin-top: 2px;
        }
        .gx-leg {
            display: flex;
            flex-wrap: wrap;
            gap: 14px 20px;
            justify-content: center;
            margin: 16px 0 4px;
            font-size: 0.86rem;
            color: #42505e;
            font-weight: 600;
        }
        .gx-leg-bar {
            display: inline-block;
            width: 32px;
            height: 6px;
            border-radius: 3px;
            vertical-align: middle;
            margin-right: 6px;
        }
        .gx-leg-bar--sig {
            background: #f5b81c;
        }
        .gx-leg-bar--ctl {
            background: #f08a1c;
        }
        .gx-leg-bar--mech {
            background: repeating-linear-gradient(90deg, #9aa7b4 0 3px, transparent 3px 10px);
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

        /* Simulador de Torque */
        .gx-sim {
            display: grid;
            grid-template-columns: 1.05fr 1.25fr;
            gap: 22px;
            margin-top: 22px;
            background: #f1f6fb;
            border-radius: 16px;
            padding: 22px;
        }
        .gx-sim h3 {
            font-size: 1.15rem;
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
        .gx-sim-lbl {
            display: block;
            font-size: 0.78rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #6b7c8d;
            margin-top: 10px;
            margin-bottom: 4px;
        }
        .gx-sim-lbl b {
            color: var(--lb-primary, #22527A);
            font-size: 0.88rem;
        }
        .gx-rts {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 6px 0 12px;
        }
        .gx-rt-lbl {
            border: 2px solid #cfdbe6;
            background: #ffffff;
            border-radius: 999px;
            padding: 5px 13px;
            cursor: pointer;
            font-weight: 700;
            color: var(--lb-primary, #22527A);
            font-size: 0.84rem;
            margin-bottom: 0;
            transition: all 0.2s ease;
            position: relative;
        }
        .gx-rt-lbl:hover {
            border-color: var(--lb-primary, #22527A);
        }
        .gx-rt-lbl input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        .gx-rt-lbl.on,
        .gx-rt-lbl:has(input:checked) {
            background: var(--lb-primary, #22527A);
            color: #ffffff;
            border-color: var(--lb-primary, #22527A);
        }
        .gx-range {
            width: 100%;
            accent-color: var(--lb-accent, #ff7e00);
            cursor: pointer;
        }
        .tq-eq {
            font-size: 1.08rem;
            font-weight: 800;
            color: var(--lb-primary, #22527A);
            background: #ffffff;
            border: 1px solid #dfe8f1;
            border-radius: 10px;
            padding: 8px 12px;
            margin: 12px 0;
        }
        .tq-eq b {
            color: var(--lb-accent, #ff7e00);
        }
        .gx-sim-chips {
            justify-content: flex-start;
            padding: 0;
            margin-top: 10px;
            margin-bottom: 0;
        }
        .gx-val-row {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 10px;
        }
        .gx-val {
            font-size: 2rem;
            font-weight: 800;
            color: var(--lb-primary, #22527A);
            line-height: 1.1;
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
        }
        .gx-st.bad {
            background: #ffdcdc;
            color: #a31419;
        }
        .gx-chart {
            background: #ffffff;
            border-radius: 12px;
            padding: 12px;
            border: 1px solid #dfe8f1;
        }
        .gx-chart svg {
            width: 100%;
            height: 165px;
            display: block;
        }
        .gx-chart small {
            display: block;
            color: #6b7c8d;
            font-size: 0.76rem;
            margin-top: 6px;
        }
        .gx-toast {
            display: none;
            margin-top: 12px;
            background: #ffdcdc;
            border-left: 5px solid #e5383b;
            border-radius: 8px;
            padding: 9px 12px;
            font-size: 0.88rem;
            color: #7a1014;
            font-weight: 600;
        }
        .gx-toast.on {
            display: block;
        }

        /* Laptops compactas e iPad en horizontal (992px a 1199.98px) */
        @media (min-width: 992px) and (max-width: 1199.98px) {
            .gx-n {
                width: 17%;
                min-width: 112px;
                padding: 6px 6px;
            }
            .gx-m {
                height: 44px;
            }
            .gx-m img {
                max-height: 44px;
            }
            .gx-m svg {
                width: 42px;
                height: 42px;
            }
            .gx-n b {
                font-size: 0.8rem;
            }
            .gx-n small {
                font-size: 0.68rem;
            }
        }

        /* Tablets verticales (576px a 991.98px) y Móviles */
        @media (max-width: 991.98px) {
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
            .gx-g {
                display: flex;
                flex-direction: column;
                align-items: center;
                width: 100%;
                border-radius: 18px;
                padding: 16px 16px 18px;
            }
            .gx-g--mech {
                background: #f3f7fb;
                border: 2px solid #d6e2ed;
            }
            .gx-g--read,
            .gx-g--ctl {
                background: #fff8ea;
                border: 2px dashed #f0d9a8;
            }
            .gx-gt {
                display: inline-block;
                align-self: flex-start;
                font-size: 0.7rem;
                font-weight: 800;
                letter-spacing: 0.08em;
                text-transform: uppercase;
                color: #ffffff;
                background: var(--lb-primary, #22527A);
                padding: 5px 14px;
                border-radius: 999px;
                margin-bottom: 14px;
            }
            .gx-gt--amber {
                background: #b7791f;
            }
            .gx-subgrid-4 {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
                width: 100%;
            }
            .gx-subgrid-3 {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
                width: 100%;
            }
            .gx-n {
                position: static;
                transform: none;
                width: 100%;
                max-width: 360px;
                min-width: 0;
                display: flex;
                align-items: center;
                gap: 12px;
                text-align: left;
                padding: 10px 14px;
            }
            .gx-n:hover {
                transform: translateY(-2px);
            }
            .gx-m {
                flex: 0 0 68px;
                height: 54px;
            }
            .gx-n .gxt {
                display: block;
                flex: 1;
                min-width: 0;
            }
            .gx-n b {
                margin-top: 0;
                font-size: 0.88rem;
            }
            .gx-subgrid-4 .gx-n,
            .gx-subgrid-3 .gx-n {
                max-width: none;
                flex-direction: column;
                text-align: center;
                gap: 6px;
                padding: 12px 8px;
            }
            .gx-subgrid-4 .gx-m,
            .gx-subgrid-3 .gx-m {
                flex: none;
                width: 100%;
                height: 52px;
            }
            .gx-subgrid-4 .gx-n b,
            .gx-subgrid-3 .gx-n b {
                margin-top: 2px;
            }
            .gx-cn {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 6px;
                height: 36px;
                border-radius: 3px;
                position: relative;
                margin: 4px 0;
            }
            .gx-cn--y {
                background: repeating-linear-gradient(180deg, #f5b81c 0 8px, #fde79c 8px 14px);
                animation: gxVertFlow 1s linear infinite;
            }
            .gx-cn--g {
                background: repeating-linear-gradient(180deg, #9aa7b4 0 4px, transparent 4px 10px);
            }
            @keyframes gxVertFlow {
                to {
                    background-position: 0 14px;
                }
            }
            .gx-cn em {
                position: absolute;
                left: 14px;
                font-style: normal;
                font-size: 0.74rem;
                font-weight: 700;
                color: #42505e;
                white-space: nowrap;
            }
            .gx-jp {
                display: inline-block;
                margin-top: 12px;
                font-size: 0.76rem;
                font-weight: 700;
                padding: 4px 14px;
                border-radius: 999px;
                background: #fff1c9;
                color: #8a5d00;
                text-align: center;
            }
            .gx-sim {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 767.98px) {
            .gx-detail--split {
                grid-template-columns: 1fr;
            }
        }

        /* Teléfonos móviles (< 576px) */
        @media (max-width: 575.98px) {
            .gx-wrap {
                padding: 14px 12px;
            }
            .gx-g {
                padding: 14px 10px 16px;
            }
            .gx-subgrid-4,
            .gx-subgrid-3 {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 10px;
            }
            .gx-subgrid-4 .gx-n,
            .gx-subgrid-3 .gx-n {
                flex-direction: row;
                text-align: left;
                gap: 12px;
                padding: 10px 14px;
            }
            .gx-subgrid-4 .gx-m,
            .gx-subgrid-3 .gx-m {
                flex: 0 0 64px;
                width: 64px;
            }
            .gx-detail {
                padding: 18px 16px;
            }
            .gx-sim {
                padding: 16px 14px;
            }
        }

        @media (prefers-reduced-motion: reduce) {
            .gx-cn,
            .gx-alarm .gxn-lcf,
            .gx-detail.on {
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
            <li class="breadcrumb-item active" aria-current="page">Medición de torque con celdas de carga</li>
        </ol>
    </nav>

    <!-- Banner Hero con imágenes desktop y móvil de aplicaciones -->
    <section class="banner-container mb-5 st-banner st-banner--torque">
        <div class="st-banner-inner">
            <span class="st-eyebrow">APLICACIONES EN LA INDUSTRIA &middot; PRUEBAS DE MOTORES Y FRENOS</span>
            <h1 class="st-banner-title">Medición de torque con celdas de carga</h1>
            <p class="st-banner-sub">
                Cuando un sensor de torque rotatorio no es opción, una celda de carga y la ecuación Torque = Fuerza x Distancia resuelven la medición. Ideal para dinamómetros y pruebas de frenos y motores.
            </p>
            <div class="d-flex flex-wrap gap-15">
                <a href="#diagrama" class="btn-pill-solid">Ver cómo funciona</a>
                <a href="#contacto" class="btn-pill-outline">Cotizar mi proyecto</a>
            </div>
        </div>
    </section>

    <main>
        <!-- Diagrama Interactivo y Simulador de Torque -->
        <section class="container mb-5" id="diagrama">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">ASÍ SE MIDE EL TORQUE CON UNA CELDA DE CARGA</h2>
            <p class="st-sub">
                Medir el torque de motores o frenos se logra acoplando un sensor de torque rotatorio en línea con el eje, o montando el motor sobre un sensor de reacción. Cuando eso no funciona, como en un dinamómetro, se usa una celda de carga. Toca cada equipo para ver su función.
            </p>

            <div class="gx-wrap" id="gxW" data-rt="all">
                <div class="gx-canvas" id="gxC">
                    <svg class="gx-svg" viewBox="0 0 1000 760" preserveAspectRatio="none" aria-hidden="true">
                        <!-- Zona 1: Prueba Mecánica -->
                        <rect x="15" y="12" width="970" height="402" rx="22" fill="#f3f7fb" stroke="#d6e2ed" stroke-width="2"></rect>
                        <g transform="translate(25,20)">
                            <rect x="0" y="0" width="190" height="26" rx="13" fill="#22527A"></rect>
                            <text x="95" y="17" text-anchor="middle" class="gx-zw">PRUEBA MECÁNICA</text>
                        </g>

                        <!-- Zona 2: Lectura, Registro y Control -->
                        <rect x="15" y="428" width="970" height="316" rx="22" fill="#fff8ea" stroke="#f0d9a8" stroke-width="2" stroke-dasharray="8 8"></rect>
                        <g transform="translate(25,436)">
                            <rect x="0" y="0" width="215" height="26" rx="13" fill="#b7791f"></rect>
                            <text x="107" y="17" text-anchor="middle" class="gx-zw">LECTURA, REGISTRO Y CONTROL</text>
                        </g>

                        <!-- Trazos mecánicos y rutas de señal -->
                        <g class="gx-lines" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path id="q0" class="mech gxmc" d="M500 129.2 L500 167.2" stroke="#9aa7b4" stroke-width="6" stroke-dasharray="2 11"></path>
                            <path id="q1" class="mech gxmc" d="M500 266 L500 311.6" stroke="#9aa7b4" stroke-width="6" stroke-dasharray="2 11"></path>
                            <path id="q2" class="sig r-ida gxsg" d="M500 418 L500 471.2 L120 471.2 L120 509.2" stroke="#f5b81c" stroke-width="6"></path>
                            <path id="q3" class="sig r-ipm gxsg" d="M500 418 L500 471.2 L370 471.2 L370 509.2" stroke="#f5b81c" stroke-width="6"></path>
                            <path id="q4" class="sig r-iaa gxsg" d="M500 418 L500 471.2 L620 471.2 L620 509.2" stroke="#f5b81c" stroke-width="6"></path>
                            <path id="q5" class="sig r-usb gxsg" d="M500 418 L500 471.2 L870 471.2 L870 509.2" stroke="#f5b81c" stroke-width="6"></path>
                            <path id="q6" class="sig r-ida gxsg" d="M120 585.2 L120 646" stroke="#f08a1c" stroke-width="6"></path>
                            <path id="q7" class="sig r-iaa gxsg" d="M620 585.2 L620 615.6 L500 615.6 L500 646" stroke="#f5b81c" stroke-width="6"></path>
                            <path id="q8" class="sig r-usb gxsg" d="M870 585.2 L870 615.6 L750 615.6 L750 646" stroke="#f5b81c" stroke-width="6"></path>
                        </g>

                        <!-- Etiquetas en los corredores -->
                        <text x="542" y="150" class="gx-lb" fill="#6b7c8d" text-anchor="middle">Torque</text>
                        <text x="542" y="289" class="gx-lb" fill="#6b7c8d" text-anchor="middle">Fuerza</text>
                        <text x="82" y="619" class="gx-lb" fill="#b35f00" text-anchor="middle">Analógica</text>
                        <text x="560" y="604" class="gx-lb" fill="#a4780a" text-anchor="middle">Analógica</text>
                        <text x="810" y="604" class="gx-lb" fill="#a4780a" text-anchor="middle">USB</text>

                        <!-- Partículas animadas -->
                        <g class="gx-pk">
                            <circle r="6" class="gx-d mech" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0s"><mpath href="#q0"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d mech" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.6s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0.6s"><mpath href="#q1"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-ida" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0s"><mpath href="#q2"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-ida" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.2s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="1.2s"><mpath href="#q2"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-ipm" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.3s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0.3s"><mpath href="#q3"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-ipm" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.5s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="1.5s"><mpath href="#q3"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-iaa" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.6s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0.6s"><mpath href="#q4"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-iaa" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.8s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="1.8s"><mpath href="#q4"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-usb" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.9s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0.9s"><mpath href="#q5"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-usb" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="2s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="2s"><mpath href="#q5"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-ida" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.2s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0.2s"><mpath href="#q6"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-iaa" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.8s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0.8s"><mpath href="#q7"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-usb" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.1s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="1.1s"><mpath href="#q8"></mpath></animateMotion>
                            </circle>
                        </g>
                    </svg>

                    <!-- Bloque 1: Origen del torque -->
                    <div class="gx-g gx-g--mech">
                        <span class="gx-gt">Origen del torque</span>

                        <button type="button" class="gx-n gxn-brake" data-n="brake" aria-pressed="false">
                            <span class="gx-m">
                                <svg viewBox="0 0 48 48" aria-hidden="true">
                                    <circle cx="24" cy="24" r="18" fill="#e8eef4" stroke="#6b7c8d" stroke-width="2"></circle>
                                    <circle cx="24" cy="24" r="10" fill="#ffffff" stroke="#6b7c8d" stroke-width="2"></circle>
                                    <circle cx="24" cy="24" r="3" fill="#6b7c8d"></circle>
                                    <path d="M24 6a18 18 0 0 1 12 5" stroke="#e5383b" stroke-width="3" stroke-linecap="round" fill="none"></path>
                                </svg>
                            </span>
                            <span class="gxt">
                                <b>Freno o motor</b>
                                <small>Genera el torque</small>
                            </span>
                        </button>

                        <span class="gx-cn gx-cn--g" aria-hidden="true"><em>Torque</em></span>

                        <button type="button" class="gx-n gxn-arm" data-n="arm" aria-pressed="false">
                            <span class="gx-m">
                                <svg viewBox="0 0 48 48" aria-hidden="true">
                                    <circle cx="10" cy="14" r="5" fill="#8b97a3"></circle>
                                    <path d="M12 17L38 36" stroke="#6b7c8d" stroke-width="7" stroke-linecap="round"></path>
                                    <path d="M8 40h32" stroke="#2fa7e0" stroke-width="2" stroke-dasharray="3 3"></path>
                                    <path d="M8 40l4-3M8 40l4 3M40 40l-4-3M40 40l-4 3" stroke="#2fa7e0" stroke-width="2" fill="none"></path>
                                </svg>
                            </span>
                            <span class="gxt">
                                <b>Brazo de momento</b>
                                <small>Distancia al eje</small>
                            </span>
                        </button>

                        <span class="gx-cn gx-cn--g" aria-hidden="true"><em>Fuerza</em></span>

                        <button type="button" class="gx-n gxn-lcf on" data-n="lcf" aria-pressed="true">
                            <span class="gx-m">
                                <img src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LCF400.jpg" alt="Celda de carga FUTEK LCF400" width="56" height="56" onerror="this.setAttribute('data-miss','1')">
                                <span class="gx-lcd" id="gxLcd">0.0 N·m</span>
                            </span>
                            <span class="gxt">
                                <b>Celda LCF400</b>
                                <small>Mide la fuerza</small>
                            </span>
                        </button>

                        <span class="gx-jp" aria-hidden="true">Señal de la celda hacia el equipo de lectura</span>
                    </div>

                    <span class="gx-cn gx-cn--y" aria-hidden="true"><em>Señal de galgas</em></span>

                    <!-- Bloque 2: Equipos de lectura -->
                    <div class="gx-g gx-g--read">
                        <span class="gx-gt gx-gt--amber">Equipos de lectura (elige uno o varios)</span>
                        <div class="gx-subgrid-4">
                            <button type="button" class="gx-n gxn-ida" data-n="ida" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/36/FSH03912.jpg" alt="Amplificador digital FUTEK IDA100" width="56" height="56" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>IDA100</b>
                                    <small>Amplificador digital</small>
                                </span>
                            </button>

                            <button type="button" class="gx-n gxn-ipm" data-n="ipm" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/fsh03633.jpg" alt="Pantalla de panel FUTEK IPM650" width="56" height="56" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>IPM650</b>
                                    <small>Pantalla de panel</small>
                                </span>
                            </button>

                            <button type="button" class="gx-n gxn-iaa" data-n="iaa" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/36/fsh04453.jpg" alt="Amplificador analógico FUTEK Serie IAA" width="56" height="56" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>Serie IAA</b>
                                    <small>Amplificador analógico</small>
                                </span>
                            </button>

                            <button type="button" class="gx-n gxn-usb" data-n="usb" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/36/FSH04720.jpg" alt="Módulo USB FUTEK USB220" width="56" height="56" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>USB220</b>
                                    <small>Módulo USB</small>
                                </span>
                            </button>
                        </div>
                    </div>

                    <span class="gx-cn gx-cn--y" aria-hidden="true"><em>Salidas analógicas y USB</em></span>

                    <!-- Bloque 3: Registro y control -->
                    <div class="gx-g gx-g--ctl">
                        <span class="gx-gt gx-gt--amber">Registro y control</span>
                        <div class="gx-subgrid-3">
                            <button type="button" class="gx-n gxn-mot" data-n="mot" aria-pressed="false">
                                <span class="gx-m">
                                    <svg viewBox="0 0 48 48" aria-hidden="true">
                                        <rect x="6" y="14" width="26" height="20" rx="4" fill="#8b97a3"></rect>
                                        <rect x="32" y="21" width="12" height="6" fill="#c8d1da"></rect>
                                        <path d="M12 14v-4M20 14v-4M28 14v-4" stroke="#6b7c8d" stroke-width="3"></path>
                                        <circle cx="14" cy="24" r="2.5" fill="#ffffff"></circle>
                                    </svg>
                                </span>
                                <span class="gxt">
                                    <b>Controlador del motor</b>
                                    <small>Cierra el lazo</small>
                                </span>
                            </button>

                            <button type="button" class="gx-n gxn-daq" data-n="daq" aria-pressed="false">
                                <span class="gx-m">
                                    <svg viewBox="0 0 48 48" aria-hidden="true">
                                        <rect x="6" y="12" width="36" height="24" rx="4" fill="#3a3f45"></rect>
                                        <path d="M12 28l6-8 5 6 6-10 6 9" stroke="#7dffb2" stroke-width="2" fill="none"></path>
                                    </svg>
                                </span>
                                <span class="gxt">
                                    <b>Sistema DAQ</b>
                                    <small>Adquisición de datos</small>
                                </span>
                            </button>

                            <button type="button" class="gx-n gxn-pc" data-n="pc" aria-pressed="false">
                                <span class="gx-m">
                                    <svg viewBox="0 0 48 48" aria-hidden="true">
                                        <rect x="7" y="8" width="34" height="23" rx="3" fill="#3a3f45"></rect>
                                        <rect x="10" y="11" width="28" height="17" fill="#9fd6f2"></rect>
                                        <path d="M18 40h12M24 31v9" stroke="#6b7c8d" stroke-width="3"></path>
                                        <path d="M13 24l5-5 4 3 6-7 5 6" stroke="#22527A" stroke-width="2" fill="none"></path>
                                    </svg>
                                </span>
                                <span class="gxt">
                                    <b>PC con SENSIT</b>
                                    <small>Registro y análisis</small>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="gx-leg">
                    <span><i class="gx-leg-bar gx-leg-bar--sig" aria-hidden="true"></i>Señal de la celda</span>
                    <span><i class="gx-leg-bar gx-leg-bar--ctl" aria-hidden="true"></i>Salida analógica de control</span>
                    <span><i class="gx-leg-bar gx-leg-bar--mech" aria-hidden="true"></i>Torque y fuerza mecánicos</span>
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
                <div class="gx-detail" data-n="brake" role="region" aria-label="Freno o motor">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 1</span>
                        <h3>Freno o motor</h3>
                        <p>
                            El freno (o el motor) resiste el movimiento y genera torque. Tiene un brazo de momento fijado a una distancia específica desde el centro del eje de rotación.
                        </p>
                        <p class="gx-ex">El torque es lo que se quiere medir.</p>
                    </div>
                </div>

                <div class="gx-detail" data-n="arm" role="region" aria-label="Brazo de momento">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 2</span>
                        <h3>Brazo de momento</h3>
                        <p>
                            El brazo de palanca transmite hacia su extremo la fuerza generada por el freno. Su longitud, medida desde el centro del eje, es la distancia de la ecuación Torque = Fuerza x Distancia.
                        </p>
                        <p class="gx-ex">Se necesita conocer su longitud con precisión.</p>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split on" data-n="lcf" role="region" aria-label="Celda LCF400">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 3</span>
                        <h3>Celda LCF400</h3>
                        <p>
                            En el extremo del brazo se coloca una celda de carga LCF400 que mide la fuerza generada. Actúa como transductor de torque. Es altamente resistente a cargas externas y a cambios repentinos en la salida del motor, ideal para aplicaciones de alta dinámica.
                        </p>
                        <p class="gx-ex">Su señal viaja por cable (amarillo) a los equipos de lectura.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-pancake-lcf400" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LCF400.jpg" alt="Celda de carga LCF400" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>Serie LCF400</strong>
                            <small>Celda de carga universal tipo pancake</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="ida" role="region" aria-label="IDA100">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 4</span>
                        <h3>IDA100</h3>
                        <p>
                            Amplificador de galgas extensométricas configurable digitalmente con salida digital y analógica. Permite monitorear el torque con el software SENSIT y, a la vez, entregar una salida analógica para cerrar el lazo con un controlador de motor.
                        </p>
                        <p class="gx-ex">Salida analógica hacia el controlador del motor.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/FSH03912_p_14231.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/FSH03912.jpg" alt="IDA100" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>IDA100</strong>
                            <small>Amplificador de galgas con salida digital y analógica</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="ipm" role="region" aria-label="IPM650">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 4</span>
                        <h3>IPM650</h3>
                        <p>
                            Pantalla de montaje en panel que muestra la medición en tiempo real junto a la máquina.
                        </p>
                        <p class="gx-ex">Lectura directa para el operador.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/FSH03633_p_6809.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/fsh03633.jpg" alt="IPM650" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>IPM650</strong>
                            <small>Pantalla de montaje en panel</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="iaa" role="region" aria-label="Serie IAA">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 4</span>
                        <h3>Serie IAA</h3>
                        <p>
                            Amplificador de voltaje analógico configurable digitalmente. Amplifica la señal de la LCF400 antes de enviarla a un sistema de adquisición de datos (DAQ).
                        </p>
                        <p class="gx-ex">Salida analógica hacia el DAQ.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/FSH04453_p_36735.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/fsh04453.jpg" alt="Serie IAA" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>Serie IAA</strong>
                            <small>Amplificador de voltaje analógico configurable digitalmente</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="usb" role="region" aria-label="USB220">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 4</span>
                        <h3>USB220</h3>
                        <p>
                            Módulo USB de alta resolución. Registra la señal en una PC que ejecuta el software SENSIT.
                        </p>
                        <p class="gx-ex">Salida USB hacia la PC.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-instrumentos-modulos-usb" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/FSH04720.jpg" alt="USB220" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>USB220</strong>
                            <small>Módulo USB de alta resolución</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail" data-n="mot" role="region" aria-label="Controlador del motor">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Control</span>
                        <h3>Controlador del motor</h3>
                        <p>
                            El controlador recibe la salida analógica del IDA100 y ajusta el motor en lazo cerrado.
                        </p>
                        <p class="gx-ex">Opcional según la aplicación.</p>
                    </div>
                </div>

                <div class="gx-detail" data-n="daq" role="region" aria-label="Sistema DAQ">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Registro</span>
                        <h3>Sistema DAQ</h3>
                        <p>
                            Sistema de adquisición de datos que recibe la señal amplificada de la serie IAA para registrarla y analizarla.
                        </p>
                    </div>
                </div>

                <div class="gx-detail" data-n="pc" role="region" aria-label="PC con SENSIT">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Software</span>
                        <h3>PC con SENSIT</h3>
                        <p>
                            La PC con el software SENSIT muestra los resultados en tiempo real y registra los datos. SENSIT incluye una función matemática que convierte la fuerza a torque automáticamente, en tiempo real.
                        </p>
                        <p class="gx-ex">Conversión fuerza a torque en tiempo real.</p>
                    </div>
                </div>
            </div>

            <!-- Simulador Interactivo de Torque -->
            <div class="gx-sim">
                <div>
                    <h3>Simulador de torque</h3>
                    <p>
                        Ajusta la fuerza que mide la celda y la longitud del brazo. Verás la ecuación Torque = Fuerza x Distancia en acción, con una gráfica en tiempo real.
                    </p>

                    <span class="gx-sim-lbl">Ver la señal en</span>
                    <div class="gx-rts">
                        <label class="gx-rt-lbl on"><input type="radio" name="rt" value="all" checked><span>Todos</span></label>
                        <label class="gx-rt-lbl"><input type="radio" name="rt" value="ida"><span>IDA100</span></label>
                        <label class="gx-rt-lbl"><input type="radio" name="rt" value="ipm"><span>IPM650</span></label>
                        <label class="gx-rt-lbl"><input type="radio" name="rt" value="iaa"><span>IAA y DAQ</span></label>
                        <label class="gx-rt-lbl"><input type="radio" name="rt" value="usb"><span>USB220 y SENSIT</span></label>
                    </div>

                    <label class="gx-sim-lbl" for="tfR">Fuerza en la celda: <b id="tfT">200 N</b></label>
                    <input type="range" class="gx-range" id="tfR" min="0" max="500" step="10" value="200" aria-label="Fuerza en newtons">

                    <label class="gx-sim-lbl" for="tdR">Longitud del brazo: <b id="tdT">0.50 m</b></label>
                    <input type="range" class="gx-range" id="tdR" min="10" max="100" step="5" value="50" aria-label="Longitud del brazo en centímetros">

                    <div class="tq-eq" id="tqE">Torque = 200 N x 0.50 m = <b>100.0 N·m</b></div>

                    <div class="st-chips gx-sim-chips">
                        <button type="button" class="st-chip on" id="tqB">Aplicar frenado</button>
                        <button type="button" class="st-chip" id="tqS">Cambio repentino</button>
                        <button type="button" class="st-chip" id="tqRs">Reiniciar</button>
                    </div>

                    <div class="gx-toast" id="gxT" role="status">
                        Cambio repentino absorbido: la LCF400 resiste picos sin dañarse.
                    </div>
                </div>

                <div>
                    <div class="gx-val-row">
                        <span class="gx-val" id="tqV">0.0 N·m</span>
                        <span class="gx-st" id="tqSt">En reposo</span>
                    </div>
                    <div class="gx-chart">
                        <svg viewBox="0 0 400 150" preserveAspectRatio="none" aria-label="Gráfica de torque en el tiempo">
                            <rect x="0" y="0" width="400" height="150" fill="#ffffff"></rect>
                            <line x1="0" y1="35" x2="400" y2="35" stroke="#eef2f6" stroke-width="1"></line>
                            <line x1="0" y1="75" x2="400" y2="75" stroke="#eef2f6" stroke-width="1"></line>
                            <line x1="0" y1="115" x2="400" y2="115" stroke="#eef2f6" stroke-width="1"></line>
                            <line x1="0" y1="140" x2="400" y2="140" stroke="#d5dfe8" stroke-width="1"></line>
                            <polyline id="tqP" fill="none" stroke="#1f78c1" stroke-width="2.5" stroke-linejoin="round" stroke-linecap="round" points=""></polyline>
                        </svg>
                        <small>Torque medido en el tiempo. Los valores son un ejemplo de simulación.</small>
                    </div>
                </div>
            </div>

            <!-- Píldoras de Capacidades Técnicas -->
            <div class="d-flex flex-wrap justify-content-center mt-4 st-sec-badges">
                <span class="st-case-sector st-sec-pill">Ecuación Torque = Fuerza x Distancia</span>
                <span class="st-case-sector st-sec-pill">Celda Pancake de Alta Dinámica (LCF400)</span>
                <span class="st-case-sector st-sec-pill">Salidas Analógica, USB y Display en Panel</span>
                <span class="st-case-sector st-sec-pill">Conversión en Tiempo Real con SENSIT</span>
                <span class="st-case-sector st-sec-pill">Control en Lazo Cerrado (IDA100)</span>
            </div>
        </section>

        <!-- ¿Cómo funciona? (5 etapas numeradas) -->
        <section class="container py-4 mb-5" id="como-funciona">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">¿CÓMO FUNCIONA?</h2>
            <p class="st-sub">
                Cinco etapas para convertir la fuerza medida en el extremo de un brazo de palanca en lecturas de torque y señales de control.
            </p>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">1</div>
                        <h5 class="mt-3 st-step-title">Torque en un freno</h5>
                        <p class="mb-0 text-muted st-step-text">
                            Un freno tiene un brazo de momento fijado a una distancia específica desde el centro del eje de rotación.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">2</div>
                        <h5 class="mt-3 st-step-title">Medición de fuerza con la celda LCF400</h5>
                        <p class="mb-0 text-muted st-step-text">
                            En el extremo del brazo se coloca una celda de carga <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-pancake-lcf400" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">LCF400</a> que mide la fuerza generada mientras el freno resiste el movimiento. Actúa como transductor de torque con la ecuación <strong>Torque = Fuerza x Distancia</strong> y resiste cargas externas y cambios repentinos en la salida del motor.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">3</div>
                        <h5 class="mt-3 st-step-title">Amplificación y transmisión de la señal</h5>
                        <p class="mb-0 text-muted st-step-text">
                            La señal de la LCF400 se amplifica con un amplificador analógico de la <a href="https://tienda.logicbus.com.mx/FSH04453_p_36735.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">serie IAA</a> y se envía a un DAQ, se muestra en una pantalla de panel <a href="https://tienda.logicbus.com.mx/FSH03633_p_6809.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">IPM650</a> o se registra con el módulo <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-instrumentos-modulos-usb" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">USB220</a> en una PC con el software SENSIT.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">4</div>
                        <h5 class="mt-3 st-step-title">Conversión de fuerza a torque</h5>
                        <p class="mb-0 text-muted st-step-text">
                            Cualquier fuerza medida se multiplica por la distancia al centro del motor para obtener el torque. Con el software SENSIT la conversión se realiza automáticamente, en tiempo real.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">5</div>
                        <h5 class="mt-3 st-step-title">Monitoreo en tiempo real</h5>
                        <p class="mb-0 text-muted st-step-text">
                            El amplificador <a href="https://tienda.logicbus.com.mx/FSH03912_p_14231.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">IDA100</a> monitorea el torque con SENSIT y, al mismo tiempo, entrega una salida analógica para cerrar el lazo con un controlador de motor.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Ventajas del Sistema -->
        <section class="container mb-5" id="ventajas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">VENTAJAS DEL SISTEMA</h2>
            <p class="st-sub">
                Beneficios técnicos de instrumentar dinamómetros, frenos y bancos de motores mediante brazo de momento y celda de carga.
            </p>

            <div class="st-cases-grid">
                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Confiabilidad metrológica</span>
                    </div>
                    <h4>Precisión en la medición</h4>
                    <p>
                        Medir bien la fuerza y conocer la distancia al centro del eje entrega resultados confiables para pruebas y análisis.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Alta dinámica</span>
                    </div>
                    <h4>Resistencia a cargas externas</h4>
                    <p>
                        La celda LCF400 soporta cargas externas y cambios repentinos de carga, ideal para pruebas de frenado y alta dinámica.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Adquisición continua</span>
                    </div>
                    <h4>Monitoreo y registro en tiempo real</h4>
                    <p>
                        Los ingenieros ven los resultados al instante y registran los datos para verificar y documentar el desempeño del sistema.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Adaptabilidad mecánica</span>
                    </div>
                    <h4>Solución flexible</h4>
                    <p>
                        Funciona cuando no se puede usar un sensor de torque rotatorio directo ni montar el motor sobre uno de reacción, como en un dinamómetro.
                    </p>
                </div>
            </div>

            <p class="text-center text-muted mx-auto mt-4 st-sec-note">
                Usar una celda de carga para medir torque ofrece una solución flexible y precisa, especialmente cuando no es posible usar un sensor rotatorio directo.
            </p>
        </section>

        <!-- Equipos Recomendados -->
        <section class="container mb-5" id="equipos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">EQUIPOS RECOMENDADOS</h2>
            <p class="st-sub">
                Celda de carga tipo pancake, pantallas e interfaces de acondicionamiento FUTEK seleccionados para esta aplicación.
            </p>

            <div class="products-grid">
                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>Serie LCF400</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LCF400.jpg" alt="Celda de carga universal tipo pancake FUTEK Serie LCF400" width="220" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Tipo Pancake</span>
                        <span class="tag-badge">Alta Dinámica</span>
                    </div>
                    <h3>Serie LCF400</h3>
                    <p>
                        Celda de carga universal tipo pancake altamente resistente a cargas externas y cambios repentinos en bancos de motores y frenos.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-pancake-lcf400" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>IPM650</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/fsh03633.jpg" alt="Pantalla de montaje en panel FUTEK IPM650" width="220" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Montaje en Panel</span>
                        <span class="tag-badge">Lectura en Sitio</span>
                    </div>
                    <h3>IPM650</h3>
                    <p>
                        Pantalla digital de montaje en panel que muestra las mediciones de fuerza y torque en tiempo real junto a la máquina.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/FSH03633_p_6809.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>USB220</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/FSH04720.jpg" alt="Módulo USB de alta resolución FUTEK USB220" width="220" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Salida USB</span>
                        <span class="tag-badge">Alta Resolución</span>
                    </div>
                    <h3>USB220</h3>
                    <p>
                        Módulo externo USB de alta resolución para adquirir la señal de la celda directamente en una PC con el software SENSIT.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-instrumentos-modulos-usb" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>Serie IAA</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/fsh04453.jpg" alt="Amplificador de voltaje analógico FUTEK Serie IAA" width="220" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Salida de Voltaje</span>
                        <span class="tag-badge">Hacia DAQ</span>
                    </div>
                    <h3>Serie IAA</h3>
                    <p>
                        Amplificador de voltaje analógico configurable digitalmente para acondicionar la señal de la LCF400 hacia un sistema DAQ.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/FSH04453_p_36735.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>IDA100</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/FSH03912.jpg" alt="Amplificador digital y analógico FUTEK IDA100" width="220" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Digital + Analógica</span>
                        <span class="tag-badge">Lazo Cerrado</span>
                    </div>
                    <h3>IDA100</h3>
                    <p>
                        Amplificador de galgas extensométricas configurable digitalmente para monitorear con SENSIT y cerrar el lazo con el controlador del motor.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/FSH03912_p_14231.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>
            </div>
        </section>

        <!-- Marcas Recomendadas -->
        <section class="container mb-5" id="marcas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">MARCAS RECOMENDADAS</h2>
            <p class="st-sub">
                Especialistas en instrumentación de fuerza, torque y acondicionamiento de señal distribuidos por Logicbus.
            </p>

            <div class="row justify-content-center">
                <div class="col-sm-8 col-md-6 col-lg-5 mb-4">
                    <article class="product-card h-100 text-center">
                        <div class="product-img-box">
                            <span>FUTEK</span>
                            <img loading="lazy" src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/futek.webp" alt="FUTEK" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                        </div>
                        <h3>FUTEK</h3>
                        <p>
                            Fabricante especializado en celdas de carga tipo pancake, transductores de torque, amplificadores industriales, pantallas de panel, módulos USB y software SENSIT.
                        </p>
                        <a href="../futek" class="btn-circle btn-full mt-auto">Ver marca FUTEK</a>
                    </article>
                </div>
            </div>
        </section>

        <!-- Artículos Relacionados -->
        <section class="container mb-5" id="articulos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">ARTÍCULOS RELACIONADOS</h2>
            <p class="st-sub">
                Guías técnicas sobre calibración, visualización e integración de celdas de carga y sensores de torque en nuestro blog.
            </p>

            <div class="products-grid">
                <article class="product-card">
                    <span class="area-badge">Calibración</span>
                    <div class="product-img-box cover">
                        <span>Calibración de celdas y sensores de torque</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2024/04/%C2%BFPor-que-es-importante-calibrar-una-celda-de-carga-scaled.jpg" alt="¿Por qué es importante calibrar las celdas de carga y los sensores de torque?" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>¿Por qué es importante calibrar las celdas de carga y los sensores de torque?</h3>
                    <p>
                        Buenas prácticas metrológicas para conservar la trazabilidad y exactitud en bancos de prueba de fuerza y par torsional.
                    </p>
                    <a href="https://www.logicbus.com.mx/blog/por-que-es-importante-calibrar-las-celdas-de-carga-y-los-sensores-de-torque/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Leer artículo</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Producto</span>
                    <div class="product-img-box cover">
                        <span>Display exclusivo para celdas de carga</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2024/02/Display-exclusivo-para-celdas-de-carga-scaled.png" alt="Display exclusivo para celdas de carga" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>Display exclusivo para celdas de carga</h3>
                    <p>
                        Características clave de los indicadores digitales de montaje en panel para visualizar señales de puentes de galgas en tiempo real.
                    </p>
                    <a href="https://www.logicbus.com.mx/blog/display-exclusivo-para-celdas-de-carga/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Leer artículo</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Aplicaciones</span>
                    <div class="product-img-box cover">
                        <span>Celdas de carga en el control de procesos</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2024/01/CELDAS-DE-CARGA-EN-EL-CONTROL-DE-PROCESOS.png" alt="Celdas de carga en el control de procesos" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>Celdas de carga en el control de procesos</h3>
                    <p>
                        Integración de sensores de fuerza con acondicionadores analógicos y digitales para automatización y monitoreo industrial.
                    </p>
                    <a href="https://www.logicbus.com.mx/blog/celdas-de-carga-en-el-control-de-procesos/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Leer artículo</a>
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
                            <span>1. ¿Cómo se mide el torque con una celda de carga?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse1" class="collapse show" aria-labelledby="heading1" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Se aplica la ecuación <strong>Torque = Fuerza x Distancia</strong>. La celda mide la fuerza en el extremo de un brazo de momento de longitud conocida y esa fuerza se multiplica por la distancia al centro del eje para obtener el torque.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading2">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse2" role="button" aria-expanded="false" aria-controls="collapse2">
                            <span>2. ¿Cuándo conviene usar una celda de carga en vez de un sensor de torque?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse2" class="collapse" aria-labelledby="heading2" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Cuando no es posible acoplar un sensor de torque rotatorio en línea con el eje ni montar el motor sobre un sensor de reacción, como en un dinamómetro de torque.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading3">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse3" role="button" aria-expanded="false" aria-controls="collapse3">
                            <span>3. ¿Qué celda de carga se usa para medir torque en un freno?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse3" class="collapse" aria-labelledby="heading3" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            La celda de carga universal tipo pancake LCF400 de FUTEK, que resiste cargas externas y cambios repentinos en la salida del motor.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading4">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse4" role="button" aria-expanded="false" aria-controls="collapse4">
                            <span>4. ¿Cómo se amplifica y registra la señal?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse4" class="collapse" aria-labelledby="heading4" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Con un amplificador de la serie IAA hacia un DAQ, una pantalla IPM650 de panel o el módulo USB220 con el software SENSIT en una PC.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading5">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse5" role="button" aria-expanded="false" aria-controls="collapse5">
                            <span>5. ¿Se puede convertir la fuerza a torque automáticamente?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse5" class="collapse" aria-labelledby="heading5" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Sí. El software SENSIT incluye una función matemática que convierte la fuerza en torque en tiempo real.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading6">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse6" role="button" aria-expanded="false" aria-controls="collapse6">
                            <span>6. ¿Para qué sirve el IDA100 en esta aplicación?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse6" class="collapse" aria-labelledby="heading6" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Es un amplificador configurable digitalmente con salida digital y analógica. Monitorea el torque con SENSIT y entrega una salida analógica para cerrar el lazo con un controlador de motor.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading7">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse7" role="button" aria-expanded="false" aria-controls="collapse7">
                            <span>7. ¿Por qué es importante calibrar la celda de carga?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse7" class="collapse" aria-labelledby="heading7" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            La calibración mantiene la trazabilidad y la confiabilidad de las mediciones de fuerza y torque. Si quieres profundizar, consulta nuestro artículo sobre <a href="https://www.logicbus.com.mx/blog/por-que-es-importante-calibrar-las-celdas-de-carga-y-los-sensores-de-torque/" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">calibración de celdas de carga y sensores de torque</a>.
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
                Cuéntanos tu aplicación, la fuerza o el torque a medir y el espacio disponible, y nuestros ingenieros te recomiendan el modelo FUTEK adecuado.
            </p>
            <div class="d-flex justify-content-center flex-wrap mt-4 gap-15">
                <a href="#equipos" class="btn-pill-solid">Ver equipos recomendados</a>
                <a href="https://api.whatsapp.com/send?phone=525554316718&amp;text=Hola%20Logicbus,%20me%20gustar%C3%ADa%20cotizar%20equipos%20FUTEK%20para%20medici%C3%B3n%20de%20torque%20con%20celdas%20de%20carga" target="_blank" rel="noopener noreferrer" class="btn-pill-outline">Cotizar por WhatsApp</a>
            </div>
        </div>
        <div class="container">
            <div class="card shadow-lg border-0 st-contact-card">
                <iframe loading="lazy" title="Atención a clientes Logicbus - Cotizar Medición de Torque con Celdas de Carga" src="https://tienda.logicbus.mx/atencion-a-clientes" allowfullscreen class="st-contact-iframe"></iframe>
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

    <!-- Interactividad del diagrama de señales y simulador de torque en tiempo real -->
    <script>
        (function () {
            'use strict';

            var wrap = document.getElementById('gxW');
            if (!wrap) {
                return;
            }

            var order = ['brake', 'arm', 'lcf', 'ida', 'ipm', 'iaa', 'usb', 'mot', 'daq', 'pc'];
            var cur = 2;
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

            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                Array.prototype.slice.call(document.querySelectorAll('animateMotion')).forEach(function (anim) {
                    if (anim.parentNode) {
                        anim.parentNode.style.display = 'none';
                    }
                });
            }

            /* Simulador: Torque = Fuerza x Distancia */
            var elForceTxt = document.getElementById('tfT');
            var elForceRng = document.getElementById('tfR');
            var elDistTxt = document.getElementById('tdT');
            var elDistRng = document.getElementById('tdR');
            var elEq = document.getElementById('tqE');
            var elVal = document.getElementById('tqV');
            var elStatus = document.getElementById('tqSt');
            var elLcd = document.getElementById('gxLcd');
            var elPolyline = document.getElementById('tqP');
            var elToast = document.getElementById('gxT');
            var btnBrake = document.getElementById('tqB');
            var btnSpike = document.getElementById('tqS');
            var btnReset = document.getElementById('tqRs');
            var routeRadios = Array.prototype.slice.call(document.querySelectorAll('input[name="rt"]'));
            var routeLabels = Array.prototype.slice.call(document.querySelectorAll('.gx-rt-lbl'));

            var forceN = 200;
            var distM = 0.50;
            var currentForce = 0;
            var simTimer = null;
            var toastTimer = null;
            var points = [0];

            function currentTorque() {
                return currentForce * distM;
            }

            function yScale(val) {
                var maxScale = Math.max(260, forceN * distM * 1.6);
                return 140 - Math.min(1, val / maxScale) * 126;
            }

            function drawSim() {
                var t = currentTorque();
                var formatted = t.toFixed(1) + ' N\u00b7m';
                if (elVal) {
                    elVal.textContent = formatted;
                }
                if (elLcd) {
                    elLcd.textContent = formatted;
                }
                if (elPolyline) {
                    var stepX = 400 / Math.max(80, points.length - 1);
                    var ptsAttr = points.map(function (p, i) {
                        return (i * stepX).toFixed(1) + ',' + yScale(p).toFixed(1);
                    }).join(' ');
                    elPolyline.setAttribute('points', ptsAttr);
                }
            }

            function updateEquation() {
                if (elForceTxt) {
                    elForceTxt.textContent = forceN + ' N';
                }
                if (elDistTxt) {
                    elDistTxt.textContent = distM.toFixed(2) + ' m';
                }
                if (elEq) {
                    elEq.innerHTML = 'Torque = ' + forceN + ' N x ' + distM.toFixed(2) + ' m = <b>' + (forceN * distM).toFixed(1) + ' N\u00b7m</b>';
                }
            }

            function clearAlarmVisuals() {
                wrap.classList.remove('gx-alarm');
                if (elVal) {
                    elVal.classList.remove('bad');
                }
                if (elStatus) {
                    elStatus.classList.remove('bad');
                }
            }

            function stopSim() {
                if (simTimer) {
                    clearInterval(simTimer);
                    simTimer = null;
                }
                clearAlarmVisuals();
            }

            function showSpikeToast() {
                if (!elToast) {
                    return;
                }
                elToast.classList.add('on');
                if (toastTimer) {
                    clearTimeout(toastTimer);
                }
                toastTimer = setTimeout(function () {
                    elToast.classList.remove('on');
                }, 4200);
            }

            function runSim(mode) {
                stopSim();
                points = [];
                var tickCount = 0;

                if (elStatus) {
                    elStatus.textContent = mode === 'spike' ? 'Cambio repentino' : 'Frenando';
                }

                simTimer = setInterval(function () {
                    tickCount += 1;
                    var targetForce = forceN;
                    var jitter = (Math.random() - 0.5) * forceN * 0.02;

                    if (mode === 'spike') {
                        targetForce = forceN * (tickCount > 20 && tickCount < 28 ? 1.5 : 1);
                    } else {
                        targetForce = forceN * Math.min(1, tickCount / 40);
                    }

                    currentForce += (targetForce - currentForce) * (mode === 'spike' ? 0.6 : 0.25);
                    var noisyForce = Math.max(0, currentForce + jitter);
                    var savedForce = currentForce;
                    currentForce = noisyForce;
                    points.push(currentTorque());
                    drawSim();
                    currentForce = savedForce;

                    if (mode === 'spike' && tickCount === 21) {
                        wrap.classList.add('gx-alarm');
                        if (elVal) {
                            elVal.classList.add('bad');
                        }
                        if (elStatus) {
                            elStatus.classList.add('bad');
                        }
                        showSpikeToast();
                    }

                    if (mode === 'spike' && tickCount === 32) {
                        clearAlarmVisuals();
                        if (elStatus) {
                            elStatus.textContent = 'Estable';
                        }
                    }

                    if (tickCount >= 110) {
                        stopSim();
                        currentForce = forceN;
                        drawSim();
                        if (elStatus) {
                            elStatus.textContent = 'Estable';
                        }
                    }
                }, 60);
            }

            if (btnBrake) {
                btnBrake.addEventListener('click', function () {
                    currentForce = 0;
                    runSim('ramp');
                });
            }

            if (btnSpike) {
                btnSpike.addEventListener('click', function () {
                    if (currentForce < forceN * 0.5) {
                        currentForce = forceN;
                    }
                    runSim('spike');
                });
            }

            if (btnReset) {
                btnReset.addEventListener('click', function () {
                    stopSim();
                    if (toastTimer) {
                        clearTimeout(toastTimer);
                    }
                    if (elToast) {
                        elToast.classList.remove('on');
                    }
                    currentForce = 0;
                    points = [0];
                    if (elStatus) {
                        elStatus.textContent = 'En reposo';
                    }
                    drawSim();
                });
            }

            if (elForceRng) {
                elForceRng.addEventListener('input', function () {
                    forceN = Number(elForceRng.value);
                    updateEquation();
                    if (!simTimer) {
                        if (currentForce > 0) {
                            currentForce = forceN;
                        }
                        drawSim();
                    }
                });
            }

            if (elDistRng) {
                elDistRng.addEventListener('input', function () {
                    distM = Number(elDistRng.value) / 100;
                    updateEquation();
                    drawSim();
                });
            }

            routeRadios.forEach(function (radio) {
                radio.addEventListener('change', function () {
                    var val = radio.value;
                    wrap.setAttribute('data-rt', val);
                    routeLabels.forEach(function (lbl) {
                        var input = lbl.querySelector('input');
                        lbl.classList.toggle('on', Boolean(input && input.checked));
                    });
                    if (val !== 'all') {
                        stopTour();
                        selectNode(val);
                    }
                });
            });

            selectNode('lcf');
            updateEquation();
            drawSim();
        })();
    </script>

    <?php echo isset($var_footer) ? $var_footer : ''; ?>
</body>
</html>