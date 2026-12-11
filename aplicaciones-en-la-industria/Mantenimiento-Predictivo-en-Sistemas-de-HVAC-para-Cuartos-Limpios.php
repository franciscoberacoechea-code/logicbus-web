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
    <title>Mantenimiento predictivo en sistemas de HVAC para cuartos limpios | Logicbus</title>
    <meta name="description" content="Mantenimiento predictivo de HVAC en cuartos limpios: monitoreo de aire exterior e interior, vibración de motores y energía con equipos Modbus y MQTT. Diagrama interactivo y equipos recomendados.">
    <meta name="keywords" content="mantenimiento predictivo HVAC, cuartos limpios, salas limpias, ISO 14644-1, monitoreo HVAC farmaceutica, calidad del aire cuarto limpio, conteo de particulas, filtros HEPA, presion diferencial, sensor inalambrico de vibracion PR55-67A, analizador de energia S711B6MOD, DLW-1023, DL-1023, ICP DAS, Seneca, NCD, Modbus RTU, Modbus TCP, MQTT, Logicbus">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.logicbus.com.mx/aplicaciones-en-la-industria/Mantenimiento-Predictivo-en-Sistemas-de-HVAC-para-Cuartos-Limpios">

    <!-- Open Graph / Social -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Mantenimiento predictivo en sistemas de HVAC para cuartos limpios | Logicbus">
    <meta property="og:description" content="Mantenimiento predictivo de HVAC en cuartos limpios: monitoreo de aire exterior e interior, vibración de motores y energía con equipos Modbus y MQTT. Diagrama interactivo y equipos recomendados.">
    <meta property="og:url" content="https://www.logicbus.com.mx/aplicaciones-en-la-industria/Mantenimiento-Predictivo-en-Sistemas-de-HVAC-para-Cuartos-Limpios">
    <meta property="og:locale" content="es_MX">
    <meta property="og:image" content="https://tienda.logicbus.com.mx/assets/images/02/dl-1023.jpg">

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
                "name": "Mantenimiento predictivo en sistemas de HVAC para cuartos limpios",
                "item": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/Mantenimiento-Predictivo-en-Sistemas-de-HVAC-para-Cuartos-Limpios"
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "HowTo",
        "name": "Cómo funciona el mantenimiento predictivo de un HVAC de cuarto limpio",
        "step": [
            {
                "@type": "HowToStep",
                "position": 1,
                "name": "Monitoreo del aire exterior con DLW-1023",
                "text": "Mide partículas, gases y variables climáticas del aire que entra a la unidad, para conocer la carga real que deben manejar los filtros HEPA y el acondicionamiento."
            },
            {
                "@type": "HowToStep",
                "position": 2,
                "name": "Condiciones del cuarto limpio con DL-1023",
                "text": "Registra temperatura, humedad, CO, CO2 y partículas en varios tamaños dentro del cuarto, para verificar que se mantiene la clase de limpieza."
            },
            {
                "@type": "HowToStep",
                "position": 3,
                "name": "Salud de los motores con PR55-67A",
                "text": "El sensor inalámbrico vigila vibración y temperatura de los motores del HVAC y detecta el desgaste antes de que cause un paro."
            },
            {
                "@type": "HowToStep",
                "position": 4,
                "name": "Energía del sistema con S711B6MOD",
                "text": "El analizador de energía vigila el suministro eléctrico de la unidad, de modo que un cambio en el consumo se pueda relacionar con una falla mecánica."
            },
            {
                "@type": "HowToStep",
                "position": 5,
                "name": "Mantenimiento planificado",
                "text": "Los datos llegan por Modbus o MQTT al sistema de monitoreo. Cuando hay vibración o temperatura excesivas, se avisa a mantenimiento para intervenir con tiempo."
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
                "name": "¿Por qué el HVAC es crítico en un cuarto limpio?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Porque mantiene la clase de limpieza del cuarto: suministra aire limpio en volumen suficiente, evita zonas estancadas, filtra con HEPA el aire exterior y recirculado, controla temperatura y humedad y mantiene presión positiva con aire de reposición."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué es el mantenimiento predictivo en un HVAC?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Es vigilar variables como la vibración y la temperatura de los motores para detectar el desgaste antes de que cause una falla, y programar la intervención en lugar de reaccionar a un paro."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué mide el sensor PR55-67A?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Es un sensor inalámbrico de vibración y temperatura que se instala en los motores del HVAC. Cuando detecta vibración excesiva o temperatura alta, envía los datos por Modbus al sistema de monitoreo."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué variables del aire monitorean el DLW-1023 y el DL-1023?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "El DLW-1023 mide el aire exterior: partículas PM1, PM2.5 y PM10, viento, presión, humedad, temperatura, CO y CO2. El DL-1023 registra el aire interior: temperatura, humedad, CO, CO2 y conteo de partículas en varios tamaños."
                }
            },
            {
                "@type": "Question",
                "name": "¿Con qué protocolos se integran los equipos?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "El DLW-1023 y el DL-1023 reportan por Modbus RTU/TCP y MQTT, y el DL-1023 también por Ethernet y apps móviles. El analizador S711B6MOD usa RS485 Modbus RTU/ASCII. Así se integran a SCADA, BMS o plataformas IoT."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué normas aplican al diseño de cuartos limpios?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "La clasificación de limpieza se define con la norma ISO 14644-1 y, históricamente, con la norma federal 209."
                }
            },
            {
                "@type": "Question",
                "name": "¿Para qué industrias aplica?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Para farmacéutica y laboratorio, alimentos y bebidas, academia e investigación, OEM, ensayos de materiales, automotriz y otras industrias que trabajan con ambientes controlados."
                }
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "Mantenimiento predictivo en sistemas de HVAC para cuartos limpios",
        "description": "Mantenimiento predictivo de HVAC en cuartos limpios: monitoreo de aire exterior e interior, vibración de motores y energía con equipos Modbus y MQTT. Diagrama interactivo y equipos recomendados.",
        "mainEntityOfPage": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/Mantenimiento-Predictivo-en-Sistemas-de-HVAC-para-Cuartos-Limpios",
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

    <!-- Estilos exclusivos del Hero de HVAC, diagrama SVG interactivo y simulador de vibración -->
    <style>
        .st-banner.st-banner--hvac {
            background-image: linear-gradient(100deg, rgba(14, 36, 58, 0.93) 0%, rgba(34, 82, 122, 0.85) 52%, rgba(20, 50, 80, 0.62) 100%), url("https://www.logicbus.com.mx/aplicaciones-en-la-industria/img/aplicaciones-en-la-industria.png");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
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
        .gx-g,
        .gx-subgrid-1,
        .gx-subgrid-2,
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
        .gx-lines path {
            transition: filter 0.25s ease, opacity 0.25s ease;
        }
        .gx-al,
        .gx-ad {
            opacity: 0;
        }
        .gx-alarm .gx-al,
        .gx-alarm .gx-ad {
            opacity: 1;
        }
        .gx-alarm .gxal {
            filter: drop-shadow(0 0 5px rgba(229, 56, 59, 0.75));
        }
        .gx-d {
            fill: #ffffff;
            stroke: rgba(0, 0, 0, 0.25);
            stroke-width: 1;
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
            width: 16.5%;
            min-width: 124px;
            text-align: center;
            background: rgba(255, 255, 255, 0.98);
            border: 2px solid #dfe8f1;
            border-radius: 16px;
            padding: 8px 8px;
            box-shadow: 0 3px 12px rgba(20, 40, 60, 0.12);
            transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
            z-index: 2;
        }
        .gxn-d { --x: 12.5; --y: 31; }
        .gxn-s { --x: 38.5; --y: 31; }
        .gxn-e { --x: 58.5; --y: 31; }
        .gxn-l { --x: 86;   --y: 31; }
        .gxn-m { --x: 30;   --y: 79; }
        .gxn-c { --x: 57;   --y: 79; }
        .gxn-a { --x: 84;   --y: 79; }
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
        .gx-alarm .gxn-s,
        .gx-alarm .gxn-c,
        .gx-alarm .gxn-a {
            border-color: #e5383b;
            animation: gxBlink 0.9s infinite;
        }
        @keyframes gxBlink {
            50% {
                box-shadow: 0 0 0 10px rgba(229, 56, 59, 0.18);
            }
        }
        .gx-m {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 54px;
            position: relative;
        }
        .gx-m img {
            max-width: 100%;
            max-height: 54px;
            object-fit: contain;
        }
        .gx-m img[data-miss] {
            display: none;
        }
        .gx-m svg {
            width: 50px;
            height: 50px;
        }
        .gx-n b {
            display: block;
            color: var(--lb-primary, #22527A);
            font-size: 0.84rem;
            line-height: 1.15;
            margin-top: 4px;
        }
        .gx-n small {
            display: block;
            color: #6b7c8d;
            font-size: 0.71rem;
            line-height: 1.2;
            margin-top: 2px;
        }
        .gx-lcd {
            position: absolute;
            right: -2px;
            bottom: -2px;
            background: #0f2a1d;
            color: #7dffb2;
            font: 700 0.68rem/1 monospace;
            padding: 3px 5px;
            border-radius: 5px;
        }
        .gx-alarm .gx-lcd {
            background: #4a0d10;
            color: #ff8d8f;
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
        .gx-leg-bar--w {
            background: #4fd8e8;
        }
        .gx-leg-bar--e {
            background: #1f78c1;
        }
        .gx-leg-bar--al {
            background: repeating-linear-gradient(90deg, #e5383b 0 4px, transparent 4px 8px);
        }
        .gx-note {
            margin-top: 18px;
            background: #f1f6fb;
            border-left: 4px solid var(--lb-primary, #22527A);
            border-radius: 12px;
            padding: 14px 18px;
            color: #42505e;
            font-size: 0.94rem;
            line-height: 1.55;
        }
        .gx-note strong {
            color: var(--lb-primary, #22527A);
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
            grid-template-columns: 1.35fr 1fr;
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
        .gx-toast.on {
            display: block;
        }

        /* Laptops compactas e iPad en horizontal (992px a 1199.98px) */
        @media (min-width: 992px) and (max-width: 1199.98px) {
            .gx-n {
                width: 17%;
                min-width: 114px;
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
                font-size: 0.79rem;
            }
            .gx-n small {
                font-size: 0.67rem;
            }
        }

        /* Tablets verticales (576px a 991.98px) y Móviles (< 576px) */
        @media (max-width: 991.98px) {
            .gx-canvas {
                aspect-ratio: auto;
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 14px;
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
            .gx-g--board {
                background: #f3f7fb;
                border: 2px solid #d6e2ed;
            }
            .gx-g--hvac {
                background: #eef4fa;
                border: 2px solid #9fc3e6;
            }
            .gx-g--clean {
                background: #eefaf3;
                border: 2px solid #9fd9b4;
            }
            .gx-g--cloud {
                background: #eef4fa;
                border: 2px dashed #c8d8e8;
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
            .gx-gt--green {
                background: #178a4c;
            }
            .gx-gt--net {
                background: #1f78c1;
            }
            .gx-subgrid-1 {
                display: grid;
                grid-template-columns: minmax(0, 320px);
                justify-content: center;
                width: 100%;
            }
            .gx-subgrid-2 {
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
                max-width: none;
                min-width: 0;
                display: flex;
                flex-direction: column;
                align-items: center;
                text-align: center;
                gap: 6px;
                padding: 12px 10px;
            }
            .gx-n:hover {
                transform: translateY(-2px);
            }
            .gx-m {
                width: 100%;
                height: 52px;
            }
            .gx-n .gxt {
                display: block;
                width: 100%;
            }
            .gx-n b {
                margin-top: 2px;
                font-size: 0.86rem;
            }
            .gx-jp {
                display: inline-block;
                margin-top: 12px;
                font-size: 0.76rem;
                font-weight: 700;
                padding: 4px 14px;
                border-radius: 999px;
                background: #dff6fa;
                color: #0b6472;
                text-align: center;
            }
            .gx-sim {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 767.98px) {
            .st-banner.st-banner--hvac {
                background-image: linear-gradient(180deg, rgba(14, 36, 58, 0.92) 0%, rgba(34, 82, 122, 0.84) 100%), url("https://www.logicbus.com.mx/aplicaciones-en-la-industria/img/banner-mobile.webp");
            }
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
            .gx-subgrid-1,
            .gx-subgrid-2,
            .gx-subgrid-3 {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0;
            }
            .gx-n {
                flex-direction: row;
                text-align: left;
                gap: 12px;
                padding: 10px 14px;
            }
            .gx-m {
                flex: 0 0 64px;
                width: 64px;
                height: 52px;
            }
            .gx-n .gxt {
                flex: 1;
                min-width: 0;
            }
            .gx-cn {
                display: flex;
                align-items: center;
                justify-content: center;
                width: 6px;
                height: 34px;
                border-radius: 3px;
                position: relative;
                margin: 3px 0;
            }
            .gx-cn--w {
                background: repeating-linear-gradient(180deg, #4fd8e8 0 8px, #bff1f7 8px 14px);
                animation: gxVertFlow 1s linear infinite;
            }
            .gx-cn--e {
                background: repeating-linear-gradient(180deg, #1f78c1 0 8px, #7db4e0 8px 14px);
                animation: gxVertFlow 1s linear infinite;
            }
            .gx-cn--al {
                background: repeating-linear-gradient(180deg, #e5383b 0 8px, #ffd6d6 8px 14px);
                animation: gxVertFlow 1s linear infinite;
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
                font-size: 0.73rem;
                font-weight: 700;
                color: #42505e;
                white-space: nowrap;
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
            .gx-alarm .gxn-s,
            .gx-alarm .gxn-c,
            .gx-alarm .gxn-a,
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
            <li class="breadcrumb-item active" aria-current="page">Mantenimiento predictivo en sistemas de HVAC para cuartos limpios</li>
        </ol>
    </nav>

    <!-- Banner Hero con imagen rescatada de producción -->
    <section class="banner-container mb-5 st-banner st-banner--hvac">
        <div class="st-banner-inner">
            <span class="st-eyebrow">APLICACIONES EN LA INDUSTRIA &middot; FARMACÉUTICA Y LABORATORIO</span>
            <h1 class="st-banner-title">Mantenimiento predictivo en sistemas de HVAC para cuartos limpios</h1>
            <p class="st-banner-sub">
                Vigila el aire exterior, el aire interior, la vibración de los motores y el consumo eléctrico de tu HVAC con equipos que hablan Modbus y MQTT. Detecta el desgaste antes del paro y mantén tu cuarto limpio dentro de su clase de limpieza.
            </p>
            <div class="d-flex flex-wrap gap-15">
                <a href="#diagrama" class="btn-pill-solid">Ver cómo funciona</a>
                <a href="#contacto" class="btn-pill-outline">Cotizar mi proyecto</a>
            </div>
        </div>
    </section>

    <main>
        <!-- Diagrama Interactivo del Sistema HVAC y Simulador de Vibración -->
        <section class="container mb-5" id="diagrama">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">ASÍ SE CONECTA TU SISTEMA DE HVAC</h2>
            <p class="st-sub">
                Toca cualquier equipo para ver qué hace, o mueve la vibración del simulador para ver cómo reacciona el sistema.
            </p>

            <div class="gx-wrap" id="gxW">
                <div class="gx-canvas" id="gxC">
                    <svg class="gx-svg" viewBox="0 0 1000 560" preserveAspectRatio="none" aria-hidden="true">
                        <!-- Zona 1: Aire Exterior -->
                        <rect x="16" y="16" width="218" height="284" rx="22" fill="#f3f7fb" stroke="#d6e2ed" stroke-width="2"></rect>
                        <g transform="translate(30,28)">
                            <rect x="0" y="0" width="146" height="24" rx="12" fill="#22527A"></rect>
                            <text x="73" y="16" text-anchor="middle" class="gx-zw">AIRE EXTERIOR</text>
                        </g>

                        <!-- Zona 2: Unidad HVAC -->
                        <rect x="252" y="16" width="466" height="284" rx="22" fill="#eef4fa" stroke="#9fc3e6" stroke-width="2"></rect>
                        <g transform="translate(268,28)">
                            <rect x="0" y="0" width="138" height="24" rx="12" fill="#22527A"></rect>
                            <text x="69" y="16" text-anchor="middle" class="gx-zw">UNIDAD HVAC</text>
                        </g>

                        <!-- Zona 3: Cuarto Limpio -->
                        <rect x="736" y="16" width="248" height="284" rx="22" fill="#eefaf3" stroke="#9fd9b4" stroke-width="2"></rect>
                        <g transform="translate(752,28)">
                            <rect x="0" y="0" width="150" height="24" rx="12" fill="#178a4c"></rect>
                            <text x="75" y="16" text-anchor="middle" class="gx-zw">CUARTO LIMPIO</text>
                        </g>

                        <!-- Zona 4: Red y Supervisión -->
                        <rect x="16" y="330" width="968" height="214" rx="22" fill="#eef4fa" stroke="#d6e2ed" stroke-width="2" stroke-dasharray="8 8"></rect>
                        <g transform="translate(30,342)">
                            <rect x="0" y="0" width="184" height="24" rx="12" fill="#1f78c1"></rect>
                            <text x="92" y="16" text-anchor="middle" class="gx-zw">RED Y SUPERVISIÓN</text>
                        </g>

                        <!-- Líneas ortogonales por protocolo -->
                        <g class="gx-lines" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path id="gp1" d="M125 174 L125 315 L300 315 L300 442" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp2" class="gxal" d="M385 174 L385 315 L300 315 L300 442" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp3" d="M585 174 L585 315 L300 315 L300 442" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp4" d="M860 174 L860 315 L300 315 L300 442" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp5" class="gxal" d="M300 442 L570 442" stroke="#1f78c1" stroke-width="6"></path>
                            <path id="gp6" class="gxal" d="M570 442 L840 442" stroke="#1f78c1" stroke-width="6"></path>
                            <path id="gp7" class="gx-al" d="M570 442 L840 442" stroke="#e5383b" stroke-width="6" stroke-dasharray="4 12"></path>
                        </g>

                        <!-- Partículas animadas de telemetría -->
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
                                <set attributeName="visibility" to="visible" begin="0.3s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="0.3s"><mpath href="#gp2"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.6s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.6s"><mpath href="#gp2"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.6s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="0.6s"><mpath href="#gp3"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.9s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.9s"><mpath href="#gp3"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.9s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="0.9s"><mpath href="#gp4"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="2.2s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="2.2s"><mpath href="#gp4"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.2s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.2s"><mpath href="#gp5"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="2.5s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="2.5s"><mpath href="#gp5"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.5s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.5s"><mpath href="#gp6"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="2.8s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="2.8s"><mpath href="#gp6"></mpath></animateMotion>
                            </circle>
                            <circle r="7" class="gx-d gx-ad">
                                <animateMotion dur="1.8s" repeatCount="indefinite"><mpath href="#gp7"></mpath></animateMotion>
                            </circle>
                        </g>
                    </svg>

                    <!-- Grupo 1: Aire exterior -->
                    <div class="gx-g gx-g--board">
                        <span class="gx-gt">Aire exterior &middot; Toma de aire</span>
                        <div class="gx-subgrid-1">
                            <button type="button" class="gx-n gxn-d on" data-n="d" aria-pressed="true">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/02/dlw-1023-1.jpg" alt="DLW-1023" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>DLW-1023</b>
                                    <small>Aire exterior</small>
                                </span>
                            </button>
                        </div>
                        <span class="gx-jp" aria-hidden="true">Modbus RTU/TCP o MQTT hacia Red de concentración</span>
                    </div>

                    <!-- Grupo 2: Unidad HVAC -->
                    <div class="gx-g gx-g--hvac">
                        <span class="gx-gt">Unidad HVAC &middot; Motores y energía</span>
                        <div class="gx-subgrid-2">
                            <button type="button" class="gx-n gxn-s" data-n="v" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/286/pr55-67a.jpg" alt="PR55-67A" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                    <span class="gx-lcd" id="gxLcd">2.0 mm/s</span>
                                </span>
                                <span class="gxt">
                                    <b>PR55-67A</b>
                                    <small>Vibración del motor</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--w" aria-hidden="true"><em>Modbus</em></span>

                            <button type="button" class="gx-n gxn-e" data-n="e" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/44/s711_lr.jpg" alt="S711B6MOD" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>S711B6MOD</b>
                                    <small>Energía del HVAC</small>
                                </span>
                            </button>
                        </div>
                        <span class="gx-jp" aria-hidden="true">Modbus hacia Red de concentración</span>
                    </div>

                    <!-- Grupo 3: Cuarto limpio -->
                    <div class="gx-g gx-g--clean">
                        <span class="gx-gt gx-gt--green">Cuarto limpio &middot; Ambiente interior</span>
                        <div class="gx-subgrid-1">
                            <button type="button" class="gx-n gxn-l" data-n="l" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/02/dl-1023.jpg" alt="DL-1023" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>DL-1023</b>
                                    <small>Aire interior</small>
                                </span>
                            </button>
                        </div>
                        <span class="gx-jp" aria-hidden="true">Modbus, MQTT o Ethernet hacia Red de concentración</span>
                    </div>

                    <!-- Grupo 4: Red y supervisión -->
                    <div class="gx-g gx-g--cloud">
                        <span class="gx-gt gx-gt--net">Red y supervisión</span>
                        <div class="gx-subgrid-3">
                            <button type="button" class="gx-n gxn-m" data-n="m" aria-pressed="false">
                                <span class="gx-m">
                                    <svg viewBox="0 0 48 48" aria-hidden="true">
                                        <rect x="6" y="14" width="36" height="20" rx="4" fill="#1f78c1"></rect>
                                        <path d="M14 24h4M22 24h4M30 24h4" stroke="#ffffff" stroke-width="2.6" stroke-linecap="round"></path>
                                        <circle cx="12" cy="38" r="2" fill="#1f78c1"></circle>
                                        <circle cx="24" cy="38" r="2" fill="#1f78c1"></circle>
                                        <circle cx="36" cy="38" r="2" fill="#1f78c1"></circle>
                                    </svg>
                                </span>
                                <span class="gxt">
                                    <b>Red Modbus y MQTT</b>
                                    <small>Concentra los datos</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--e" aria-hidden="true"><em>Ethernet</em></span>

                            <button type="button" class="gx-n gxn-c" data-n="s" aria-pressed="false">
                                <span class="gx-m">
                                    <svg viewBox="0 0 48 48" aria-hidden="true">
                                        <rect x="5" y="8" width="38" height="26" rx="3" fill="#2f5fd0"></rect>
                                        <path d="M10 28l6-8 5 5 6-10 7 8" stroke="#ffffff" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"></path>
                                        <path d="M17 40h14M24 34v6" stroke="#2f5fd0" stroke-width="3" stroke-linecap="round"></path>
                                    </svg>
                                </span>
                                <span class="gxt">
                                    <b>Sistema de monitoreo</b>
                                    <small>SCADA, BMS o IoT</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--al" aria-hidden="true"><em>Notificación</em></span>

                            <button type="button" class="gx-n gxn-a" data-n="a" aria-pressed="false">
                                <span class="gx-m">
                                    <svg viewBox="0 0 48 48" aria-hidden="true">
                                        <circle cx="24" cy="24" r="19" fill="#e5383b"></circle>
                                        <path d="M24 12a8 8 0 0 0-8 8v6l-3 4h22l-3-4v-6a8 8 0 0 0-8-8zM21 33a3 3 0 0 0 6 0" stroke="#ffffff" stroke-width="2.4" fill="none" stroke-linecap="round" stroke-linejoin="round"></path>
                                    </svg>
                                </span>
                                <span class="gxt">
                                    <b>Alertas</b>
                                    <small>Aviso a mantenimiento</small>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="gx-leg">
                    <span><i class="gx-leg-bar gx-leg-bar--w" aria-hidden="true"></i>Modbus RTU/TCP o MQTT</span>
                    <span><i class="gx-leg-bar gx-leg-bar--e" aria-hidden="true"></i>Ethernet</span>
                    <span><i class="gx-leg-bar gx-leg-bar--al" aria-hidden="true"></i>Alerta</span>
                </div>
            </div>

            <!-- Nota técnica complementaria sobre filtración y normatividad -->
            <div class="gx-note">
                <strong>Integridad del cuarto limpio (ISO 14644-1 y Norma 209):</strong> además de prefiltros HEPA (0.3 &mu;m) y ultrafiltros ULPA (0.001 &mu;m), el sistema HVAC debe garantizar suficiente volumen de aire limpio, eliminar zonas estancadas, acondicionar temperatura y humedad y mantener presión diferencial positiva respecto a áreas adyacentes.
            </div>

            <!-- Controles de recorrido usando chips de plantilla-marcas.css -->
            <div class="st-chips mt-4 mb-3">
                <button type="button" class="st-chip on" id="ioPlay">&#9654; Recorrer el flujo</button>
                <button type="button" class="st-chip" id="ioPrev">Anterior</button>
                <button type="button" class="st-chip" id="ioNext">Siguiente</button>
            </div>

            <!-- Paneles de detalle por nodo -->
            <div id="ioDet" aria-live="polite">
                <div class="gx-detail gx-detail--split on" data-n="d" role="region" aria-label="DLW-1023">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 1 &middot; Aire exterior</span>
                        <h3>DLW-1023</h3>
                        <p>
                            Monitorea el aire exterior que entra al sistema: partículas (PM1, PM2.5 y PM10), viento, presión, humedad, temperatura, CO, CO2 y más. Con esa referencia puedes saber qué tan exigente es el aire que tiene que acondicionar y filtrar tu HVAC. Reporta por Modbus RTU/TCP y MQTT.
                        </p>
                        <p class="gx-ex">Conexión: Modbus o MQTT (cian).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/DLW-1023_p_38371.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/02/dlw-1023-1.jpg" alt="DLW-1023" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>DLW-1023</strong>
                            <small>Monitor de aire exterior con partículas y gases</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="v" role="region" aria-label="PR55-67A">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 2 &middot; Salud mecánica</span>
                        <h3>PR55-67A</h3>
                        <p>
                            Sensor inalámbrico de vibración y temperatura que se instala en los motores del HVAC. Detecta vibración excesiva o calentamiento del motor antes de que se convierta en una falla, y envía los datos por Modbus al sistema de monitoreo.
                        </p>
                        <p class="gx-ex">Prueba el simulador inferior para ver cómo se dispara una alerta.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/PR55-67A_p_35804.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/286/pr55-67a.jpg" alt="PR55-67A" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>PR55-67A</strong>
                            <small>Sensor inalámbrico de vibración y temperatura</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="e" role="region" aria-label="S711B6MOD">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 3 &middot; Calidad eléctrica</span>
                        <h3>S711B6MOD</h3>
                        <p>
                            Analizador de energía trifásico para montaje en panel (DIN 96x96) con pantalla retroiluminada y comunicación RS485 Modbus RTU/ASCII. Se conecta a la alimentación eléctrica del HVAC para vigilar su consumo, armónicos y calidad de la energía.
                        </p>
                        <p class="gx-ex">Conexión: RS485 Modbus (cian).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/S711B6MOD_p_13173.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/44/s711_lr.jpg" alt="S711B6MOD" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>S711B6MOD</strong>
                            <small>Analizador de energía trifásico con memoria</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="l" role="region" aria-label="DL-1023">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 4 &middot; Cuarto limpio</span>
                        <h3>DL-1023</h3>
                        <p>
                            Registra las condiciones dentro del cuarto limpio: temperatura, humedad, CO, CO2 y conteo de partículas en varios rangos de tamaño (0.3 &mu;m a 10 &mu;m). Se integra por Modbus, MQTT y Ethernet, y también se consulta desde aplicaciones móviles.
                        </p>
                        <p class="gx-ex">Conexión: Modbus o MQTT (cian).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/DL-1023_p_38372.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/02/dl-1023.jpg" alt="DL-1023" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>DL-1023</strong>
                            <small>Registrador de aire interior con conteo de partículas</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail" data-n="m" role="region" aria-label="Red Modbus y MQTT">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 5 &middot; Protocolos abiertos</span>
                        <h3>Red Modbus y MQTT</h3>
                        <p>
                            Los cuatro equipos hablan protocolos industriales abiertos. Los datos viajan por Modbus RTU/TCP o MQTT hacia un solo punto, sin importar quién fabrica cada sensor, y de ahí al sistema de supervisión por Ethernet.
                        </p>
                        <p class="gx-ex">Conexión: Modbus o MQTT con los equipos (cian) y Ethernet hacia el sistema (azul).</p>
                    </div>
                </div>

                <div class="gx-detail" data-n="s" role="region" aria-label="Sistema de monitoreo">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 6 &middot; Supervisión centralizada</span>
                        <h3>Sistema de monitoreo</h3>
                        <p>
                            Reúne el aire exterior, el aire interior, la vibración del motor y el consumo eléctrico en una sola vista. Puede ser tu SCADA, tu sistema de gestión de edificios (BMS) o una plataforma IoT, para ver tendencias y correlacionar causas.
                        </p>
                        <p class="gx-ex">Conexión: Ethernet (azul).</p>
                    </div>
                </div>

                <div class="gx-detail" data-n="a" role="region" aria-label="Alertas y mantenimiento">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Acción preventiva</span>
                        <h3>Alertas y mantenimiento</h3>
                        <p>
                            Cuando el PR55-67A detecta vibración o temperatura de motor excesivas, el sistema avisa al equipo de mantenimiento para programar la intervención antes de la falla. El mantenimiento deja de ser correctivo y pasa a ser planificado.
                        </p>
                        <p class="gx-ex">Prueba el simulador para ver cómo se dispara una alerta.</p>
                    </div>
                </div>
            </div>

            <!-- Simulador de Vibración del Motor -->
            <div class="gx-sim">
                <div>
                    <h3>Simulador de vibración del motor</h3>
                    <p>
                        Mueve el control para simular la vibración que mide el sensor en el motor del ventilador. El umbral de este ejemplo es de 4.5 mm/s y es solo ilustrativo: en tu sistema se configura según el equipo.
                    </p>
                    <div class="mb-2">
                        <span class="gx-val" id="gxV">2.0 mm/s</span>
                        <span class="gx-st" id="gxS">Normal</span>
                    </div>
                    <input type="range" id="gxR" min="0" max="10" step="0.1" value="2" aria-label="Vibración simulada en milímetros por segundo">
                    <div class="st-chips gx-sim-chips">
                        <button type="button" class="st-chip on" id="gxOk">Condición normal</button>
                        <button type="button" class="st-chip" id="gxBad">Simular desgaste de rodamiento</button>
                    </div>
                    <div class="gx-toast" id="gxT" role="alert">
                        Alerta enviada a mantenimiento: programa la revisión del motor del HVAC antes de que provoque un paro no planificado.
                    </div>
                </div>

                <div class="gx-chart">
                    <svg viewBox="0 0 400 150" preserveAspectRatio="none" aria-label="Gráfica de vibración simulada">
                        <rect x="0" y="0" width="400" height="150" fill="#ffffff"></rect>
                        <rect id="gxBand" x="0" y="0" width="400" height="0" fill="#d8f5e3"></rect>
                        <polyline id="gxLine" fill="none" stroke="#1f78c1" stroke-width="2.5" points=""></polyline>
                    </svg>
                    <small>Vista del sistema de monitoreo: vibración simulada con zona normal sombreada hasta 4.5 mm/s.</small>
                </div>
            </div>

            <!-- Píldoras de Variables y Normatividad -->
            <div class="d-flex flex-wrap justify-content-center mt-4 st-sec-badges">
                <span class="st-case-sector st-sec-pill">Norma ISO 14644-1</span>
                <span class="st-case-sector st-sec-pill">Conteo de Partículas PM</span>
                <span class="st-case-sector st-sec-pill">Vibración y Temperatura en Motores</span>
                <span class="st-case-sector st-sec-pill">Calidad de Energía Trifásica</span>
                <span class="st-case-sector st-sec-pill">Integración Modbus y MQTT</span>
            </div>
        </section>

        <!-- Proceso Paso a Paso (5 tarjetas con número flotante) -->
        <section class="container py-4 mb-5" id="como-funciona">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">PROCESO PASO A PASO</h2>
            <p class="st-sub">
                Flujo operativo desde la medición del aire de entrada hasta la planeación oportuna del mantenimiento en el cuarto limpio.
            </p>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">1</div>
                        <h5 class="mt-3 st-step-title">Monitoreo del aire exterior</h5>
                        <p class="mb-0 text-muted st-step-text">
                            El <a href="https://tienda.logicbus.com.mx/DLW-1023_p_38371.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">DLW-1023</a> mide partículas, gases y variables climáticas del aire que entra a la unidad, para conocer la carga real que deben manejar los filtros HEPA y el acondicionamiento.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">2</div>
                        <h5 class="mt-3 st-step-title">Condiciones del cuarto limpio</h5>
                        <p class="mb-0 text-muted st-step-text">
                            El <a href="https://tienda.logicbus.com.mx/DL-1023_p_38372.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">DL-1023</a> registra temperatura, humedad, CO, CO2 y partículas en varios tamaños dentro del cuarto, para verificar que se mantiene la clase de limpieza.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">3</div>
                        <h5 class="mt-3 st-step-title">Salud de los motores</h5>
                        <p class="mb-0 text-muted st-step-text">
                            El sensor inalámbrico <a href="https://tienda.logicbus.com.mx/PR55-67A_p_35804.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">PR55-67A</a> vigila vibración y temperatura de los motores del HVAC y detecta el desgaste antes de que cause un paro.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">4</div>
                        <h5 class="mt-3 st-step-title">Energía del sistema</h5>
                        <p class="mb-0 text-muted st-step-text">
                            El analizador <a href="https://tienda.logicbus.com.mx/S711B6MOD_p_13173.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">S711B6MOD</a> vigila el suministro eléctrico de la unidad, de modo que un cambio en el consumo se pueda relacionar con una falla mecánica.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">5</div>
                        <h5 class="mt-3 st-step-title">Mantenimiento planificado</h5>
                        <p class="mb-0 text-muted st-step-text">
                            Los datos llegan por Modbus o MQTT al SCADA o BMS. Cuando hay vibración o temperatura excesivas, se avisa a mantenimiento para intervenir con tiempo.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Requisitos del HVAC de un Cuarto Limpio (Panel técnico de plantilla-marcas.css) -->
        <section class="container mb-5" id="requisitos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">QUÉ DEBE LOGRAR EL HVAC DE UN CUARTO LIMPIO</h2>
            <p class="st-sub">
                Los diseños se basan en la norma ISO 14644-1 y en la norma 209. El sistema de acondicionamiento y ventilación debe cumplir cinco funciones críticas.
            </p>

            <div class="st-app-wrap px-0">
                <div class="st-app-panel on">
                    <div class="st-app-cols my-0">
                        <div>
                            <h4>1. Volumen y pureza de aire</h4>
                            <p>Suministrar suficiente flujo de aire limpio para mantener la clasificación de limpieza especificada de la sala.</p>
                        </div>
                        <div>
                            <h4>2. Flujo sin estancamiento</h4>
                            <p>Introducir y distribuir el aire evitando zonas estancadas donde puedan acumularse partículas contaminantes.</p>
                        </div>
                        <div>
                            <h4>3. Filtración HEPA de alta eficiencia</h4>
                            <p>Filtrar mediante etapas HEPA tanto el aire proveniente del exterior como el aire recirculado.</p>
                        </div>
                        <div>
                            <h4>4. Control de temperatura y humedad</h4>
                            <p>Acondicionar continuamente las variables termo-higrométricas requeridas por el proceso y el personal.</p>
                        </div>
                        <div>
                            <h4>5. Presión diferencial positiva</h4>
                            <p>Aportar aire de reposición (makeup air) acondicionado para sostener la presurización positiva frente a áreas adyacentes.</p>
                        </div>
                        <div>
                            <h4>Sectores de aplicación</h4>
                            <p>Farmacéutica y laboratorio, tecnología y electrónica, industria alimentaria, cosmética, automotriz y aeroespacial.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Ventajas de la Aplicación -->
        <section class="container mb-5" id="ventajas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">VENTAJAS DE LA APLICACIÓN</h2>
            <p class="st-sub">
                Impacto directo en continuidad de producción, cumplimiento normativo y vida útil del sistema de climatización.
            </p>

            <div class="products-grid products-grid--4 px-0 mb-0">
                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Operación continua</span>
                    </div>
                    <h4>Continuidad de la operación</h4>
                    <p>
                        El mantenimiento planificado reduce el riesgo de fallas en el HVAC y las pérdidas que provoca un paro del cuarto limpio.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">ISO 14644-1</span>
                    </div>
                    <h4>Cumplimiento de ISO</h4>
                    <p>
                        Ayuda a mantener la presión diferencial y los cambios de aire por hora que exige la clasificación del cuarto limpio.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Protección mecánica</span>
                    </div>
                    <h4>Mayor vida útil del equipo</h4>
                    <p>
                        Detectar desviaciones de vibración y temperatura a tiempo extiende la vida útil de motores y ventiladores del HVAC.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Modbus y MQTT</span>
                    </div>
                    <h4>Datos abiertos y escalables</h4>
                    <p>
                        Equipos con protocolos estándar que se integran directamente a tu SCADA o BMS y crecen con nuevos puntos de medición.
                    </p>
                </div>
            </div>
        </section>

        <!-- Equipos Recomendados (4 pilares exactos) -->
        <section class="container mb-5" id="equipos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">EQUIPOS RECOMENDADOS</h2>
            <p class="st-sub">
                Monitores ambientales de partículas y gases, sensor inalámbrico de vibración y analizador de calidad energética con comunicación industrial.
            </p>

            <div class="products-grid products-grid--4 px-0">
                <article class="product-card">
                    <span class="area-badge">ICP DAS</span>
                    <div class="product-img-box">
                        <span>DLW-1023</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/02/dlw-1023-1.jpg" alt="Monitor de aire exterior ICP DAS DLW-1023" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Modbus RTU/TCP</span>
                        <span class="tag-badge">MQTT</span>
                    </div>
                    <h3>DLW-1023</h3>
                    <p>
                        Monitor de aire exterior con sensores de partículas (PM1, PM2.5, PM10), CO/CO2, temperatura, humedad, presión y viento.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/DLW-1023_p_38371.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">ICP DAS</span>
                    <div class="product-img-box">
                        <span>DL-1023</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/02/dl-1023.jpg" alt="Registrador de aire interior ICP DAS DL-1023" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Partículas PM</span>
                        <span class="tag-badge">Ethernet / MQTT</span>
                    </div>
                    <h3>DL-1023</h3>
                    <p>
                        Registrador de calidad del aire interior con conteo de partículas (0.3 &mu;m a 10 &mu;m), CO, CO2, temperatura y humedad.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/DL-1023_p_38372.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">NCD</span>
                    <div class="product-img-box">
                        <span>PR55-67A</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/286/pr55-67a.jpg" alt="Sensor inalámbrico de vibración y temperatura NCD PR55-67A" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Vibración IoT</span>
                        <span class="tag-badge">Inalámbrico</span>
                    </div>
                    <h3>PR55-67A</h3>
                    <p>
                        Sensor inteligente inalámbrico de vibración y temperatura IoT industrial para diagnóstico predictivo en motores HVAC.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/PR55-67A_p_35804.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Seneca</span>
                    <div class="product-img-box">
                        <span>S711B6MOD</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/44/s711_lr.jpg" alt="Analizador de energía trifásico Seneca S711B6MOD" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">RS485 Modbus</span>
                        <span class="tag-badge">DIN 96x96</span>
                    </div>
                    <h3>S711B6MOD</h3>
                    <p>
                        Analizador y medidor de energía trifásico con pantalla LCD retroiluminada y memoria de registro para tableros HVAC.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/S711B6MOD_p_13173.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>
            </div>
        </section>

        <!-- Marcas Recomendadas -->
        <section class="container mb-5" id="marcas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">MARCAS RECOMENDADOS</h2>
            <p class="st-sub">
                Fabricantes líderes en monitoreo ambiental, instrumentación inalámbrica IoT y análisis de calidad eléctrica respaldados por Logicbus.
            </p>

            <div class="row justify-content-center">
                <div class="col-sm-6 col-md-4 mb-4">
                    <article class="product-card h-100 text-center">
                        <div class="product-img-box">
                            <span>ICP DAS</span>
                            <img loading="lazy" src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/icpdas.webp" alt="ICP DAS" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                        </div>
                        <h3>ICP DAS</h3>
                        <p>
                            Registradores de calidad de aire exterior e interior, conteo de partículas y adquisición de datos con Modbus y MQTT.
                        </p>
                        <a href="../icp-das" class="btn-circle btn-full mt-auto">Ver marca ICP DAS</a>
                    </article>
                </div>

                <div class="col-sm-6 col-md-4 mb-4">
                    <article class="product-card h-100 text-center">
                        <div class="product-img-box">
                            <span>Seneca</span>
                            <img loading="lazy" src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/seneca.webp" alt="Seneca" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                        </div>
                        <h3>Seneca</h3>
                        <p>
                            Analizadores de red eléctrica, transformadores de corriente y pasarelas de comunicación industrial Modbus RTU/TCP.
                        </p>
                        <a href="../seneca" class="btn-circle btn-full mt-auto">Ver marca Seneca</a>
                    </article>
                </div>

                <div class="col-sm-6 col-md-4 mb-4">
                    <article class="product-card h-100 text-center">
                        <div class="product-img-box">
                            <span>NCD</span>
                            <img loading="lazy" src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/ncd.webp" alt="National Control Devices" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                        </div>
                        <h3>National Control Devices</h3>
                        <p>
                            Sensores inalámbricos industriales de largo alcance para monitoreo predictivo de vibración y temperatura en motores.
                        </p>
                        <a href="../national-control-devices-ncd" class="btn-circle btn-full mt-auto">Ver marca NCD</a>
                    </article>
                </div>
            </div>
        </section>

        <!-- Videos de la Aplicación (Opción A: sin loading="lazy" y con enablejsapi + origin para GTM) -->
        <section class="container mb-5" id="videos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">VIDEOS DE LA APLICACIÓN</h2>
            <p class="st-sub">
                Conoce en operación las soluciones de monitoreo ambiental, vibración y energía para cuartos limpios e instalaciones críticas.
            </p>

            <div class="row justify-content-center">
                <div class="col-md-6 mb-4">
                    <article class="product-card h-100">
                        <span class="area-badge">Video Técnico</span>
                        <div class="embed-responsive embed-responsive-16by9 rounded mb-3">
                            <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/ukPZcVyS9xk?enablejsapi=1&amp;origin=https://www.logicbus.com.mx&amp;rel=0" title="Monitoreo ambiental y partículas en sistemas HVAC" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                        <h3>Monitoreo ambiental y partículas en HVAC (Parte 1)</h3>
                        <p class="mb-0">
                            Supervisión de variables climáticas, gases y partículas suspendidas para proteger la clasificación de limpieza.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 mb-4">
                    <article class="product-card h-100">
                        <span class="area-badge">Video Técnico</span>
                        <div class="embed-responsive embed-responsive-16by9 rounded mb-3">
                            <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/MLlp2ufcbDs?enablejsapi=1&amp;origin=https://www.logicbus.com.mx&amp;rel=0" title="Diagnóstico predictivo en motores y energía HVAC" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                        <h3>Diagnóstico predictivo en motores y energía HVAC (Parte 2)</h3>
                        <p class="mb-0">
                            Integración de sensores inalámbricos de vibración y analizadores eléctricos con sistemas SCADA y BMS.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Artículos Relacionados -->
        <section class="container mb-5" id="articulos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">ARTÍCULOS RELACIONADOS</h2>
            <p class="st-sub">
                Casos de aplicación y notas técnicas sobre monitoreo de ambientes controlados y procesos regulados en nuestro blog.
            </p>

            <div class="row justify-content-center">
                <div class="col-md-6 mb-4">
                    <article class="product-card h-100">
                        <span class="area-badge">Blog Técnico</span>
                        <div class="product-img-box cover">
                            <span>Liofilización farmacéutica</span>
                            <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2025/12/Monitoreo-de-Procesos-de-Liofilizacion-Farmaceutica-Control-Total-para-Garantizar-la-Calidad-del-Med-2048x1024.webp" alt="Monitoreo de procesos de liofilización farmacéutica: control total para garantizar la calidad del medicamento" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                        </div>
                        <h3>Monitoreo de procesos de liofilización farmacéutica: control total para garantizar la calidad del medicamento</h3>
                        <p>
                            Estrategias de adquisición de datos y trazabilidad en procesos farmacéuticos sujetos a normativas estrictas.
                        </p>
                        <a href="https://www.logicbus.com.mx/blog/monitoreo-de-procesos-de-liofilizacion-farmaceutica-control-total-para-garantizar-la-calidad-del-medicamento/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Leer artículo</a>
                    </article>
                </div>

                <div class="col-md-6 mb-4">
                    <article class="product-card h-100">
                        <span class="area-badge">Blog Técnico</span>
                        <div class="product-img-box cover">
                            <span>Monitoreo remoto de procesos</span>
                            <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2025/10/Monitoreo-Remoto-de-Procesos-de-Fermentacion-Pasteurizacion-o-Coccion-scaled.jpg" alt="Monitoreo remoto de procesos de fermentación, pasteurización o cocción" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                        </div>
                        <h3>Monitoreo remoto de procesos de fermentación, pasteurización o cocción</h3>
                        <p>
                            Supervisión continua de temperatura, humedad y variables críticas en plantas de alimentos y bebidas.
                        </p>
                        <a href="https://www.logicbus.com.mx/blog/monitoreo-remoto-de-procesos-de-fermentacion-pasteurizacion-o-coccion/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Leer artículo</a>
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
                            <span>1. ¿Por qué el HVAC es crítico en un cuarto limpio?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse1" class="collapse show" aria-labelledby="heading1" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Porque mantiene la clase de limpieza del cuarto: suministra aire limpio en volumen suficiente, evita zonas estancadas, filtra con HEPA el aire exterior y recirculado, controla temperatura y humedad y mantiene presión positiva con aire de reposición.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading2">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse2" role="button" aria-expanded="false" aria-controls="collapse2">
                            <span>2. ¿Qué es el mantenimiento predictivo en un HVAC?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse2" class="collapse" aria-labelledby="heading2" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Es vigilar variables como la vibración y la temperatura de los motores para detectar el desgaste antes de que cause una falla, y programar la intervención en lugar de reaccionar a un paro.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading3">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse3" role="button" aria-expanded="false" aria-controls="collapse3">
                            <span>3. ¿Qué mide el sensor PR55-67A?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse3" class="collapse" aria-labelledby="heading3" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Es un sensor inalámbrico de vibración y temperatura que se instala en los motores del HVAC. Cuando detecta vibración excesiva o temperatura alta, envía los datos por Modbus al sistema de monitoreo.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading4">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse4" role="button" aria-expanded="false" aria-controls="collapse4">
                            <span>4. ¿Qué variables del aire monitorean el DLW-1023 y el DL-1023?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse4" class="collapse" aria-labelledby="heading4" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            El DLW-1023 mide el aire exterior: partículas PM1, PM2.5 y PM10, viento, presión, humedad, temperatura, CO y CO2. El DL-1023 registra el aire interior: temperatura, humedad, CO, CO2 y conteo de partículas en varios tamaños.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading5">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse5" role="button" aria-expanded="false" aria-controls="collapse5">
                            <span>5. ¿Con qué protocolos se integran los equipos?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse5" class="collapse" aria-labelledby="heading5" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            El DLW-1023 y el DL-1023 reportan por Modbus RTU/TCP y MQTT, y el DL-1023 también por Ethernet y apps móviles. El analizador S711B6MOD usa RS485 Modbus RTU/ASCII. Así se integran a SCADA, BMS o plataformas IoT.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading6">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse6" role="button" aria-expanded="false" aria-controls="collapse6">
                            <span>6. ¿Qué normas aplican al diseño de cuartos limpios?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse6" class="collapse" aria-labelledby="heading6" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            La clasificación de limpieza se define con la norma ISO 14644-1 y, históricamente, con la norma federal 209.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading7">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse7" role="button" aria-expanded="false" aria-controls="collapse7">
                            <span>7. ¿Para qué industrias aplica?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse7" class="collapse" aria-labelledby="heading7" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Para farmacéutica y laboratorio, alimentos y bebidas, academia e investigación, OEM, ensayos de materiales, automotriz y otras industrias que trabajan con ambientes controlados.
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Sección Final de Contacto (Formulario Odoo) -->
    <section class="section-blue text-center py-5 mt-5 st-contact-section" id="contacto">
        <div class="container mb-5">
            <h2 class="title text-white mb-3 text-uppercase">¿Necesitas ayuda con tu proyecto de HVAC?</h2>
            <p class="paragraph text-white text-max-800 mx-auto st-contact-lead">
                Cuéntanos qué cuarto limpio o sistema de HVAC quieres monitorear, qué protocolo usa tu SCADA o BMS y cuántos motores vigilar, y nuestros ingenieros te ayudarán a configurar la solución adecuada.
            </p>
            <div class="d-flex justify-content-center flex-wrap mt-4 gap-15">
                <a href="#equipos" class="btn-pill-solid">Ver equipos recomendados</a>
                <a href="https://api.whatsapp.com/send?phone=525554316718&amp;text=Hola%20Logicbus,%20me%20gustar%C3%ADa%20cotizar%20un%20sistema%20de%20mantenimiento%20predictivo%20de%20HVAC%20para%20cuartos%20limpios" target="_blank" rel="noopener noreferrer" class="btn-pill-outline">Cotizar por WhatsApp</a>
            </div>
        </div>
        <div class="container">
            <div class="card shadow-lg border-0 st-contact-card">
                <iframe loading="lazy" title="Atención a clientes Logicbus - Cotizar Mantenimiento Predictivo en HVAC" src="https://tienda.logicbus.mx/atencion-a-clientes" allowfullscreen class="st-contact-iframe"></iframe>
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

    <!-- Interactividad del diagrama de HVAC y simulador de vibración del motor -->
    <script>
        (function () {
            'use strict';

            var wrap = document.getElementById('gxW');
            if (!wrap) {
                return;
            }

            var order = ['d', 'v', 'e', 'l', 'm', 's', 'a'];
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

            if (window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
                Array.prototype.slice.call(wrap.querySelectorAll('animateMotion')).forEach(function (anim) {
                    if (anim.parentNode) {
                        anim.parentNode.style.display = 'none';
                    }
                });
            }

            /* Simulador de vibración del motor (umbral ilustrativo: > 4.5 mm/s) */
            var baseVib = 2.0;
            var historyVals = [];
            var MAX_POINTS = 40;
            var LO = 0;
            var THRESHOLD = 4.5;
            var Y_MIN = -1;
            var Y_MAX = 10;

            var elBand = document.getElementById('gxBand');
            var elLine = document.getElementById('gxLine');
            var elVal = document.getElementById('gxV');
            var elState = document.getElementById('gxS');
            var elLcd = document.getElementById('gxLcd');
            var elRange = document.getElementById('gxR');
            var elToast = document.getElementById('gxT');
            var btnOk = document.getElementById('gxOk');
            var btnBad = document.getElementById('gxBad');

            function mapY(val) {
                return 150 - ((val - Y_MIN) / (Y_MAX - Y_MIN)) * 150;
            }

            if (elBand) {
                var topNormal = mapY(THRESHOLD);
                elBand.setAttribute('y', topNormal.toFixed(1));
                elBand.setAttribute('height', (mapY(LO) - topNormal).toFixed(1));
            }

            function syncPresetButtons(val) {
                var isOver = val > THRESHOLD;
                if (btnOk) {
                    btnOk.classList.toggle('on', !isOver);
                }
                if (btnBad) {
                    btnBad.classList.toggle('on', isOver);
                }
            }

            function renderVib(val) {
                var isAlarm = val > THRESHOLD;
                var formatted = val.toFixed(1) + ' mm/s';

                wrap.classList.toggle('gx-alarm', isAlarm);

                if (elToast) {
                    elToast.classList.toggle('on', isAlarm);
                }
                if (elVal) {
                    elVal.textContent = formatted;
                    elVal.classList.toggle('bad', isAlarm);
                }
                if (elState) {
                    elState.textContent = isAlarm ? 'Fuera de rango' : 'Normal';
                    elState.classList.toggle('bad', isAlarm);
                }
                if (elLcd) {
                    elLcd.textContent = formatted;
                }

                historyVals.push(val);
                if (historyVals.length > MAX_POINTS) {
                    historyVals.shift();
                }

                if (elLine) {
                    var pts = historyVals.map(function (v, idx) {
                        var xPos = (idx * (400 / (MAX_POINTS - 1))).toFixed(1);
                        var yPos = mapY(v).toFixed(1);
                        return xPos + ',' + yPos;
                    }).join(' ');
                    elLine.setAttribute('points', pts);
                    elLine.setAttribute('stroke', isAlarm ? '#e5383b' : '#1f78c1');
                }
            }

            for (var i = 0; i < MAX_POINTS; i += 1) {
                historyVals.push(baseVib);
            }

            if (elRange) {
                elRange.addEventListener('input', function () {
                    baseVib = parseFloat(elRange.value) || 0;
                    syncPresetButtons(baseVib);
                    renderVib(baseVib);
                });
            }

            if (btnOk) {
                btnOk.addEventListener('click', function () {
                    baseVib = 2.0;
                    if (elRange) {
                        elRange.value = '2';
                    }
                    syncPresetButtons(baseVib);
                    renderVib(baseVib);
                });
            }

            if (btnBad) {
                btnBad.addEventListener('click', function () {
                    baseVib = 7.5;
                    if (elRange) {
                        elRange.value = '7.5';
                    }
                    syncPresetButtons(baseVib);
                    renderVib(baseVib);
                });
            }

            setInterval(function () {
                if (document.hidden) {
                    return;
                }
                var jitter = Math.max(0, baseVib + (Math.random() - 0.5) * 0.4);
                renderVib(Math.round(jitter * 10) / 10);
            }, 1400);

            selectNode('d');
            syncPresetButtons(baseVib);
            renderVib(baseVib);
        })();
    </script>

    <?php echo isset($var_footer) ? $var_footer : ''; ?>
</body>
</html>