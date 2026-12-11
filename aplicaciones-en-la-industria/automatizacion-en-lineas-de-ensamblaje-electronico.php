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
    <title>Automatización en líneas de ensamblaje electrónico | Logicbus</title>
    <meta name="description" content="Automatización de líneas de ensamblaje electrónico: trazabilidad RFID, cobots, AMR, sensores de presencia y temperatura, pruebas de fuerza y torque, y monitoreo IoT. Diagrama interactivo y equipos recomendados.">
    <meta name="keywords" content="automatizacion en lineas de ensamblaje electronico, trazabilidad PCB RFID UHF, lector RFID 3048E 806-0068-00, cobots SIASUN ensamble electronico, sensor laser Tri-Tronics SmartDoT SLVC, encoder Photocraft R20, robot movil autonomo AMR Quasi C2, sensor infrarrojo Calex PyroCube XS, celdas de carga FUTEK LSB205, sensor de torque TRH300 SENSIT, plataforma IoT FATEK, teclado industrial D-87PB, Logicbus">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.logicbus.com.mx/aplicaciones-en-la-industria/automatizacion-en-lineas-de-ensamblaje-electronico">

    <!-- Open Graph / Social -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Automatización en líneas de ensamblaje electrónico | Logicbus">
    <meta property="og:description" content="Automatización de líneas de ensamblaje electrónico: trazabilidad RFID, cobots, AMR, sensores de presencia y temperatura, pruebas de fuerza y torque, y monitoreo IoT. Diagrama interactivo y equipos recomendados.">
    <meta property="og:url" content="https://www.logicbus.com.mx/aplicaciones-en-la-industria/automatizacion-en-lineas-de-ensamblaje-electronico">
    <meta property="og:locale" content="es_MX">
    <meta property="og:image" content="https://www.logicbus.com.mx/aplicaciones-en-la-industria/img/Automatizacion-en-Lineas-de-Ensamblaje-Electronico.webp">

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
                "name": "Automatización en líneas de ensamblaje electrónico",
                "item": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/automatizacion-en-lineas-de-ensamblaje-electronico"
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "HowTo",
        "name": "Cómo se automatiza una línea de ensamblaje electrónico",
        "step": [
            {
                "@type": "HowToStep",
                "position": 1,
                "name": "Trazabilidad",
                "text": "Etiquetas RFID UHF C0404-H3 leídas por un lector portátil 3048E registran el lote y las especificaciones de cada PCB."
            },
            {
                "@type": "HowToStep",
                "position": 2,
                "name": "Ensamble automatizado de componentes",
                "text": "Cobots SIASUN manejan y alimentan componentes junto a los operadores."
            },
            {
                "@type": "HowToStep",
                "position": 3,
                "name": "Optimización del ensamble",
                "text": "Un sensor SmartDoT verifica presencia y alineación de piezas, y un encoder Photocraft R20 sincroniza velocidad y posición del transportador. Ambos se conectan a un PLC."
            },
            {
                "@type": "HowToStep",
                "position": 4,
                "name": "Soldadura y ensamble final",
                "text": "Un AMR Quasi C2 lleva los lotes a soldadura y un sensor infrarrojo PyroCube XS monitorea la temperatura, enviando los datos a un PLC o sistema DAQ."
            },
            {
                "@type": "HowToStep",
                "position": 5,
                "name": "Pruebas y control de calidad",
                "text": "Sensores de fuerza LSB205 y de torque TRH300 de FUTEK, con sus acondicionadores, verifican la resistencia mecánica. El software SENSIT recolecta los resultados."
            },
            {
                "@type": "HowToStep",
                "position": 6,
                "name": "Monitoreo en tiempo real",
                "text": "Una PC industrial supervisa la línea y los datos se sincronizan con la plataforma IoT de FATEK."
            },
            {
                "@type": "HowToStep",
                "position": 7,
                "name": "Ajuste manual",
                "text": "Los técnicos intervienen con un teclado industrial D-87PB cuando hace falta ajustar."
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
                "name": "¿Qué es la automatización en una línea de ensamblaje electrónico?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Es el uso de robots, sensores, identificación y supervisión para producir tarjetas electrónicas con más eficiencia, calidad y control: desde identificar cada lote hasta probar el producto terminado."
                }
            },
            {
                "@type": "Question",
                "name": "¿Cómo se logra la trazabilidad de las PCB?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Con etiquetas RFID UHF y un lector UHF portátil que registra el lote y las especificaciones de cada tarjeta durante el proceso."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué papel tienen los cobots en el ensamble?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Los cobots SIASUN manejan y alimentan componentes junto a los operadores, de modo que se automatiza la tarea sin separar a las personas de la línea."
                }
            },
            {
                "@type": "Question",
                "name": "¿Cómo verifico presencia y alineación de piezas?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Con un sensor láser SMARTEYE SmartDoT conectado a un PLC, que valida que la pieza esté presente y bien alineada."
                }
            },
            {
                "@type": "Question",
                "name": "¿Para qué sirve un encoder en el transportador?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Para conocer su velocidad y posición y sincronizar el resto de la línea. En esta aplicación se usa el encoder programable R20 de Photocraft conectado al PLC."
                }
            },
            {
                "@type": "Question",
                "name": "¿Cómo monitoreo la temperatura de soldadura?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Con un sensor infrarrojo como el PyroCube XS, con óptica enfocada para objetivos muy pequeños, que envía los datos a un PLC o sistema de adquisición de datos."
                }
            },
            {
                "@type": "Question",
                "name": "¿Cómo pruebo la resistencia mecánica del producto?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Con sensores de fuerza LSB205 y de torque TRH300 de FUTEK, acondicionados con USB225 e IAA100, y con el software SENSIT para recolectar los resultados."
                }
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "Automatización en líneas de ensamblaje electrónico",
        "description": "Automatización de líneas de ensamblaje electrónico: trazabilidad RFID, cobots, AMR, sensores de presencia y temperatura, pruebas de fuerza y torque, y monitoreo IoT. Diagrama interactivo y equipos recomendados.",
        "mainEntityOfPage": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/automatizacion-en-lineas-de-ensamblaje-electronico",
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

    <!-- Estilos exclusivos del Hero, diagrama SVG de línea electrónica y simulador de soldadura -->
    <style>
        .st-banner.st-banner--ensamble {
            background-image: linear-gradient(100deg, rgba(14, 36, 58, 0.93) 0%, rgba(34, 82, 122, 0.85) 52%, rgba(20, 50, 80, 0.65) 100%), url("https://www.logicbus.com.mx/aplicaciones-en-la-industria/img/aplicaciones-en-la-industria.png");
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
            aspect-ratio: 1000 / 580;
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
        .gx-subgrid-5 {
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
            width: 16%;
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
        .gxn-r { --x: 13;   --y: 28; }
        .gxn-c { --x: 37.6; --y: 28; }
        .gxn-o { --x: 62.4; --y: 28; }
        .gxn-n { --x: 87;   --y: 28; }
        .gxn-q { --x: 11;   --y: 78; }
        .gxn-s { --x: 30.5; --y: 78; }
        .gxn-f { --x: 50;   --y: 78; }
        .gxn-m { --x: 69.5; --y: 78; }
        .gxn-a { --x: 89;   --y: 78; }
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
        .gx-alarm .gxn-m,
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
        .gx-detail--multi {
            grid-template-columns: 1fr 1.45fr;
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
        .gx-mini-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
            gap: 12px;
        }
        .gx-mini-prod {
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
        .gx-mini-prod:hover {
            border-color: var(--lb-accent, #ff7e00);
            transform: translateY(-2px);
        }
        .gx-mini-prod img {
            width: 100%;
            height: 92px;
            object-fit: contain;
            background: #ffffff;
            border-radius: 8px;
            margin-bottom: 8px;
        }
        .gx-mini-prod img[data-miss] {
            visibility: hidden;
        }
        .gx-mini-ico {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            height: 92px;
            background: #ffffff;
            border-radius: 8px;
            margin-bottom: 8px;
        }
        .gx-mini-ico svg {
            width: 48px;
            height: 48px;
        }
        .gx-mini-prod strong {
            display: block;
            color: var(--lb-primary, #22527A);
            font-size: 0.9rem;
            line-height: 1.2;
        }
        .gx-mini-prod small {
            display: block;
            color: #6b7c8d;
            font-size: 0.76rem;
            margin: 4px 0 6px;
        }
        .gx-mini-cta {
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
        .gx-toast.on {
            display: block;
        }

        /* Laptops compactas e iPad en horizontal (992px a 1199.98px) */
        @media (min-width: 992px) and (max-width: 1199.98px) {
            .gx-n {
                width: 16.5%;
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
                font-size: 0.78rem;
            }
            .gx-n small {
                font-size: 0.66rem;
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
            .gx-g--clean {
                background: #eefaf3;
                border: 2px solid #9fd9b4;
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
            .gx-subgrid-4 {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 12px;
                width: 100%;
            }
            .gx-subgrid-5 {
                display: grid;
                grid-template-columns: repeat(2, minmax(0, 1fr));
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
            .gx-detail--multi {
                grid-template-columns: 1fr;
            }
            .gx-sim {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 767.98px) {
            .st-banner.st-banner--ensamble {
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
            .gx-subgrid-4,
            .gx-subgrid-5 {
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
            .gx-alarm .gxn-m,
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
            <li class="breadcrumb-item active" aria-current="page">Automatización en líneas de ensamblaje electrónico</li>
        </ol>
    </nav>

    <!-- Banner Hero con imagen de fondo rescatada de producción -->
    <section class="banner-container mb-5 st-banner st-banner--ensamble">
        <div class="st-banner-inner">
            <span class="st-eyebrow">APLICACIONES EN LA INDUSTRIA &middot; ELECTRÓNICA Y MANUFACTURA</span>
            <h1 class="st-banner-title">Automatización en líneas de ensamblaje electrónico</h1>
            <p class="st-banner-sub">
                Trazabilidad con RFID, cobots y robots móviles, sensores de precisión y pruebas mecánicas, todo supervisado en tiempo real. Produce más tarjetas, con mejor calidad y menos costo operativo.
            </p>
            <div class="d-flex flex-wrap gap-15">
                <a href="#diagrama" class="btn-pill-solid">Ver cómo funciona</a>
                <a href="#contacto" class="btn-pill-outline">Cotizar mi proyecto</a>
            </div>
        </div>
    </section>

    <main>
        <!-- Diagrama Interactivo de la Línea de Ensamblaje y Simulador de Soldadura -->
        <section class="container mb-5" id="diagrama">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">ASÍ SE CONECTA TU LÍNEA DE ENSAMBLAJE</h2>
            <p class="st-sub">
                Toca cualquier equipo para ver qué hace, o mueve la temperatura del simulador para ver cómo reacciona el sistema.
            </p>

            <div class="gx-wrap" id="gxW">
                <div class="gx-canvas" id="gxC">
                    <svg class="gx-svg" viewBox="0 0 1000 580" preserveAspectRatio="none" aria-hidden="true">
                        <!-- Zona 1: Ensamble y Optimización (y = 16 a 276) -->
                        <rect x="16" y="16" width="968" height="260" rx="22" fill="#f3f7fb" stroke="#d6e2ed" stroke-width="2"></rect>
                        <g transform="translate(32,28)">
                            <rect x="0" y="0" width="224" height="24" rx="12" fill="#22527A"></rect>
                            <text x="112" y="16" text-anchor="middle" class="gx-zw">ENSAMBLE Y OPTIMIZACIÓN</text>
                        </g>

                        <!-- Zona 2: Soldadura, Pruebas y Supervisión (y = 304 a 564) -->
                        <rect x="16" y="304" width="968" height="260" rx="22" fill="#eefaf3" stroke="#9fd9b4" stroke-width="2"></rect>
                        <g transform="translate(32,316)">
                            <rect x="0" y="0" width="276" height="24" rx="12" fill="#178a4c"></rect>
                            <text x="138" y="16" text-anchor="middle" class="gx-zw">SOLDADURA, PRUEBAS Y SUPERVISIÓN</text>
                        </g>

                        <!-- Líneas ortogonales por flujo de producto y datos -->
                        <g class="gx-lines" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path id="gp1" d="M130 162.4 L376 162.4" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp2" d="M376 162.4 L624 162.4" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp3" d="M624 162.4 L870 162.4" stroke="#1f78c1" stroke-width="6"></path>
                            <path id="gp4" d="M870 162.4 L870 290 L110 290 L110 452.4" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp5" d="M110 452.4 L305 452.4" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp6" class="gxal" d="M305 452.4 L500 452.4" stroke="#1f78c1" stroke-width="6"></path>
                            <path id="gp7" class="gxal" d="M500 452.4 L695 452.4" stroke="#1f78c1" stroke-width="6"></path>
                            <path id="gp8" class="gxal" d="M695 452.4 L890 452.4" stroke="#1f78c1" stroke-width="6"></path>
                            <path id="gp9" class="gx-al" d="M695 452.4 L890 452.4" stroke="#e5383b" stroke-width="6" stroke-dasharray="4 12"></path>
                        </g>

                        <!-- Partículas animadas de flujo y telemetría -->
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
                                <set attributeName="visibility" to="visible" begin="0.25s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="0.25s"><mpath href="#gp2"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.55s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.55s"><mpath href="#gp2"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.5s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="0.5s"><mpath href="#gp3"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.8s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.8s"><mpath href="#gp3"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.75s"></set>
                                <animateMotion dur="2.8s" repeatCount="indefinite" begin="0.75s"><mpath href="#gp4"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="2.15s"></set>
                                <animateMotion dur="2.8s" repeatCount="indefinite" begin="2.15s"><mpath href="#gp4"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.0s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.0s"><mpath href="#gp5"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="2.3s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="2.3s"><mpath href="#gp5"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.25s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.25s"><mpath href="#gp6"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="2.55s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="2.55s"><mpath href="#gp6"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.5s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.5s"><mpath href="#gp7"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="2.8s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="2.8s"><mpath href="#gp7"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.75s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.75s"><mpath href="#gp8"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="3.05s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="3.05s"><mpath href="#gp8"></mpath></animateMotion>
                            </circle>
                            <circle r="7" class="gx-d gx-ad">
                                <animateMotion dur="1.8s" repeatCount="indefinite"><mpath href="#gp9"></mpath></animateMotion>
                            </circle>
                        </g>
                    </svg>

                    <!-- Grupo 1: Ensamble y optimización -->
                    <div class="gx-g gx-g--board">
                        <span class="gx-gt">Ensamble y optimización</span>
                        <div class="gx-subgrid-4">
                            <button type="button" class="gx-n gxn-r on" data-n="r" aria-pressed="true">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/806-0068.jpg" alt="806-0068-00" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>Lector RFID UHF</b>
                                    <small>Trazabilidad</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--w" aria-hidden="true"><em>Pieza identificada</em></span>

                            <button type="button" class="gx-n gxn-c" data-n="c" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/siasun.webp" alt="Cobots SIASUN" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>Cobot SIASUN</b>
                                    <small>Ensamble de componentes</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--w" aria-hidden="true"><em>Pieza ensamblada</em></span>

                            <button type="button" class="gx-n gxn-o" data-n="o" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/226/SLVC.jpg" alt="SmartDoT SLVC" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>SmartDoT</b>
                                    <small>Presencia y alineación</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--e" aria-hidden="true"><em>Datos al PLC</em></span>

                            <button type="button" class="gx-n gxn-n" data-n="e" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/226/r20-p240aj8-30s3%20rc.jpg" alt="R20-P240AJ8-30S3 RC" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>Encoder R20</b>
                                    <small>Sincroniza el transportador</small>
                                </span>
                            </button>
                        </div>
                        <span class="gx-jp" aria-hidden="true">Continúa hacia soldadura con AMR Quasi C2</span>
                    </div>

                    <!-- Grupo 2: Soldadura, pruebas y supervisión -->
                    <div class="gx-g gx-g--clean">
                        <span class="gx-gt gx-gt--green">Soldadura, pruebas y supervisión</span>
                        <div class="gx-subgrid-5">
                            <button type="button" class="gx-n gxn-q" data-n="q" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/331/model-c2.jpg" alt="Quasi C2 (QC2-00001)" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>AMR Quasi C2</b>
                                    <small>Lotes hacia soldadura</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--w" aria-hidden="true"><em>Lote en soldadura</em></span>

                            <button type="button" class="gx-n gxn-s" data-n="p" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://www.logicbus.com.mx/imagenes/productos/transductores-sensores/temperatura/infrarojos/pyrocube_xs/pyrocube_xs.jpg" alt="PyroCube XS" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                    <span class="gx-lcd" id="gxLcd">245 &deg;C</span>
                                </span>
                                <span class="gxt">
                                    <b>PyroCube XS</b>
                                    <small>Temperatura de soldadura</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--e" aria-hidden="true"><em>Datos al PLC o DAQ</em></span>

                            <button type="button" class="gx-n gxn-f" data-n="f" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LSB205.jpg" alt="LSB205" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>Pruebas FUTEK</b>
                                    <small>Fuerza y torque</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--e" aria-hidden="true"><em>Resultados SENSIT</em></span>

                            <button type="button" class="gx-n gxn-m" data-n="m" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/IOT.jpg" alt="Plataforma IoT FATEK" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>PC industrial e IoT</b>
                                    <small>Monitoreo en tiempo real</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--al" aria-hidden="true"><em>Aviso a estación</em></span>

                            <button type="button" class="gx-n gxn-a" data-n="k" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/298/LBD-29887PB.jpg" alt="D-87PB" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>Teclado D-87PB</b>
                                    <small>Ajuste manual</small>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="gx-leg">
                    <span><i class="gx-leg-bar gx-leg-bar--w" aria-hidden="true"></i>Flujo de producto</span>
                    <span><i class="gx-leg-bar gx-leg-bar--e" aria-hidden="true"></i>Datos de proceso</span>
                    <span><i class="gx-leg-bar gx-leg-bar--al" aria-hidden="true"></i>Alerta</span>
                </div>
            </div>

            <!-- Nota técnica complementaria sobre etiquetas RFID UHF para PCB y metal -->
            <div class="gx-note">
                <strong>Trazabilidad en ambientes térmicos exigentes:</strong> las etiquetas RFID UHF modelo <strong>C0404-H3</strong> están diseñadas para montarse sobre superficies metálicas y resistir altas temperaturas, conservando el historial de lote y especificaciones de cada tarjeta electrónica durante todo el proceso de ensamble y soldadura.
            </div>

            <!-- Controles de recorrido usando chips de plantilla-marcas.css -->
            <div class="st-chips mt-4 mb-3">
                <button type="button" class="st-chip on" id="ioPlay">&#9654; Recorrer el flujo</button>
                <button type="button" class="st-chip" id="ioPrev">Anterior</button>
                <button type="button" class="st-chip" id="ioNext">Siguiente</button>
            </div>

            <!-- Paneles de detalle por nodo -->
            <div id="ioDet" aria-live="polite">
                <div class="gx-detail gx-detail--split on" data-n="r" role="region" aria-label="Trazabilidad con RFID UHF">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 1 &middot; Identificación</span>
                        <h3>Trazabilidad con RFID UHF</h3>
                        <p>
                            Cada lote o tarjeta lleva etiquetas RFID UHF modelo C0404-H3. Un lector portátil UHF modelo 3048E las lee y registra el lote y las especificaciones de la PCB, para saber en todo momento qué se produjo y con qué componentes.
                        </p>
                        <p class="gx-ex">Conexión: flujo de producto (cian).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/806-0068-00_p_25760.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/806-0068.jpg" alt="806-0068-00" width="180" height="92" onerror="this.setAttribute('data-miss','1')">
                            <strong>806-0068-00 (3048E)</strong>
                            <small>Lector portátil UHF RFID</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="c" role="region" aria-label="Ensamble de componentes con cobots SIASUN">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 2 &middot; Colaboración humano-robot</span>
                        <h3>Ensamble de componentes con cobots SIASUN</h3>
                        <p>
                            Los robots colaborativos SIASUN manejan y alimentan componentes junto a los operadores humanos, para automatizar la colocación precisa sin separar a las personas de la línea y reducir la fatiga física.
                        </p>
                        <p class="gx-ex">Conexión: flujo de producto (cian).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Línea recomendada</p>
                        <a class="gx-mini-prod" href="../robots-siasun.php">
                            <img loading="lazy" src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/siasun.webp" alt="Cobots SIASUN" width="180" height="92" onerror="this.setAttribute('data-miss','1')">
                            <strong>Cobots SIASUN</strong>
                            <small>Robots colaborativos industriales</small>
                            <span class="gx-mini-cta">Ver marca &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="o" role="region" aria-label="SmartDoT para presencia y alineación">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 3 &middot; Inspección óptica</span>
                        <h3>SmartDoT para presencia y alineación</h3>
                        <p>
                            Un sensor láser SMARTEYE SmartDoT de Tri-Tronics verifica que cada pieza esté presente y bien alineada antes del ensamble. Se conecta a un PLC, que decide si la tarjeta avanza o se rechaza.
                        </p>
                        <p class="gx-ex">Conexión: datos de proceso al PLC (azul).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/SLVC_p_16040.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/226/SLVC.jpg" alt="SmartDoT SLVC" width="180" height="92" onerror="this.setAttribute('data-miss','1')">
                            <strong>SmartDoT SLVC</strong>
                            <small>Sensor láser SMARTEYE de Tri-Tronics</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="e" role="region" aria-label="Encoder R20 para sincronizar el transportador">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 3 &middot; Sincronización</span>
                        <h3>Encoder R20 para sincronizar el transportador</h3>
                        <p>
                            El encoder rotativo programable R20 de Photocraft informa velocidad y posición del transportador en tiempo real, de modo que el resto de las estaciones trabaje sincronizado con el PLC.
                        </p>
                        <p class="gx-ex">Conexión: datos de proceso al PLC (azul).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/R20-P240AJ8-30S3-RC_p_35197.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/226/r20-p240aj8-30s3%20rc.jpg" alt="R20-P240AJ8-30S3 RC" width="180" height="92" onerror="this.setAttribute('data-miss','1')">
                            <strong>R20-P240AJ8-30S3 RC</strong>
                            <small>Encoder rotativo programable R20</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="q" role="region" aria-label="AMR Quasi C2 hacia soldadura">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 4 &middot; Intralogística autónoma</span>
                        <h3>AMR Quasi C2 hacia soldadura</h3>
                        <p>
                            El robot móvil autónomo Quasi C2 traslada los lotes de componentes electrónicos desde almacenamiento hasta la estación de soldadura sin que una persona tenga que acarrearlos, reduciendo tiempos muertos.
                        </p>
                        <p class="gx-ex">Conexión: flujo de producto (cian).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/QC2-00001_p_37124.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/331/model-c2.jpg" alt="Quasi C2 (QC2-00001)" width="180" height="92" onerror="this.setAttribute('data-miss','1')">
                            <strong>Quasi C2 (QC2-00001)</strong>
                            <small>Carro robot móvil autónomo AMR</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="p" role="region" aria-label="PyroCube XS para la temperatura de soldadura">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 4 &middot; Control térmico infrarrojo</span>
                        <h3>PyroCube XS para la temperatura de soldadura</h3>
                        <p>
                            El sensor infrarrojo PyroCube XS de Calex, con óptica enfocada para objetivos muy pequeños, monitorea la temperatura en la soldadura, la muestra en display y envía salida analógica a un PLC o sistema DAQ.
                        </p>
                        <p class="gx-ex">Prueba el simulador inferior para ver cómo se dispara una alerta.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-infrarrojos-pyrocube-sx" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://www.logicbus.com.mx/imagenes/productos/transductores-sensores/temperatura/infrarojos/pyrocube_xs/pyrocube_xs.jpg" alt="PyroCube XS" width="180" height="92" onerror="this.setAttribute('data-miss','1')">
                            <strong>PyroCube XS</strong>
                            <small>Sensor infrarrojo para objetivos muy pequeños</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--multi" data-n="f" role="region" aria-label="Pruebas mecánicas con FUTEK">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 5 &middot; Aseguramiento de calidad</span>
                        <h3>Pruebas mecánicas con FUTEK</h3>
                        <p>
                            Sensores de fuerza en tensión/compresión LSB205 (con acondicionador USB225) y sensores de torque TRH300 (con amplificador IAA100) verifican la resistencia mecánica del producto ensamblado. El software SENSIT centraliza y analiza los resultados.
                        </p>
                        <p class="gx-ex">Conexión: datos de proceso hacia PC y plataforma IoT (azul).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipos recomendados</p>
                        <div class="gx-mini-grid">
                            <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-tipo-s-lsb205" target="_blank" rel="noopener noreferrer">
                                <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LSB205.jpg" alt="LSB205" width="140" height="92" onerror="this.setAttribute('data-miss','1')">
                                <strong>LSB205</strong>
                                <small>Celda de carga miniatura tipo S</small>
                                <span class="gx-mini-cta">Comprar &rarr;</span>
                            </a>
                            <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-torque-sensor-de-torque-rotatorio-trh300" target="_blank" rel="noopener noreferrer">
                                <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/TRH300-HEX-DRIVE-ROTARY-TORQUE-SENSOR-1.jpg" alt="TRH300" width="140" height="92" onerror="this.setAttribute('data-miss','1')">
                                <strong>TRH300</strong>
                                <small>Sensor de torque con arrastre hexagonal</small>
                                <span class="gx-mini-cta">Comprar &rarr;</span>
                            </a>
                            <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/FSH04720_p_34149.html" target="_blank" rel="noopener noreferrer">
                                <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/fsh04720.jpg" alt="USB225 (FSH04720)" width="140" height="92" onerror="this.setAttribute('data-miss','1')">
                                <strong>USB225</strong>
                                <small>Acondicionador USB (FSH04720)</small>
                                <span class="gx-mini-cta">Comprar &rarr;</span>
                            </a>
                            <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/FSH03863_p_11905.html" target="_blank" rel="noopener noreferrer">
                                <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/fsh03863.jpg" alt="IAA100 (FSH03863)" width="140" height="92" onerror="this.setAttribute('data-miss','1')">
                                <strong>IAA100</strong>
                                <small>Amplificador de voltaje (FSH03863)</small>
                                <span class="gx-mini-cta">Comprar &rarr;</span>
                            </a>
                            <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/FSH04877_p_36733.html" target="_blank" rel="noopener noreferrer">
                                <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/fsh04877.jpg" alt="SENSIT (FSH04877)" width="140" height="92" onerror="this.setAttribute('data-miss','1')">
                                <strong>SENSIT</strong>
                                <small>Software de prueba y medición</small>
                                <span class="gx-mini-cta">Comprar &rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="m" role="region" aria-label="PC industrial y plataforma IoT">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 6 &middot; Supervisión y nube</span>
                        <h3>PC industrial y plataforma IoT</h3>
                        <p>
                            Una computadora industrial supervisa métricas de producción en la línea y sincroniza los datos con la plataforma IoT de FATEK, para visualizar en tiempo real y analizar tendencias de forma centralizada.
                        </p>
                        <p class="gx-ex">Conexión: datos de proceso (azul).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipos recomendados</p>
                        <div class="gx-mini-grid">
                            <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/software-y-herramientas-de-desarrollo-scada-plataforma-iot-fatek" target="_blank" rel="noopener noreferrer">
                                <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/IOT.jpg" alt="Plataforma IoT FATEK" width="140" height="92" onerror="this.setAttribute('data-miss','1')">
                                <strong>Plataforma IoT FATEK</strong>
                                <small>Licencia de supervisión en la nube</small>
                                <span class="gx-mini-cta">Comprar &rarr;</span>
                            </a>
                            <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/pcs-y-comunicaciones-industriales-computadoras-industriales" target="_blank" rel="noopener noreferrer">
                                <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/GP-3000.jpg" alt="Computadora industrial GP-3000" width="140" height="92" onerror="this.setAttribute('data-miss','1')">
                                <strong>PC Industrial</strong>
                                <small>Computadoras industriales fanless</small>
                                <span class="gx-mini-cta">Ver catálogo &rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="k" role="region" aria-label="Ajuste manual con teclado industrial">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 7 &middot; Interacción en planta</span>
                        <h3>Ajuste manual con teclado industrial</h3>
                        <p>
                            Cuando el sistema avisa de una desviación, los técnicos intervienen directamente con un teclado industrial robusto D-87PB para ajustar parámetros de forma segura en la estación de producción.
                        </p>
                        <p class="gx-ex">Prueba el simulador para ver cómo se dispara una alerta.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/search.asp?keyword=D-87PB&amp;search=" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/298/LBD-29887PB.jpg" alt="D-87PB" width="180" height="92" onerror="this.setAttribute('data-miss','1')">
                            <strong>D-87PB</strong>
                            <small>Teclado industrial de alta resistencia</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Simulador de Temperatura de Soldadura -->
            <div class="gx-sim">
                <div>
                    <h3>Simulador de temperatura de soldadura</h3>
                    <p>
                        Mueve el control para simular la temperatura que mide el PyroCube XS. El rango permitido de este ejemplo es de 235 &deg;C a 255 &deg;C y es solo ilustrativo: en tu línea depende de la aleación de soldadura y de la tarjeta.
                    </p>
                    <div class="mb-2">
                        <span class="gx-val" id="gxV">245 &deg;C</span>
                        <span class="gx-st" id="gxS">En rango</span>
                    </div>
                    <input type="range" id="gxR" min="200" max="290" step="1" value="245" aria-label="Temperatura de soldadura simulada en grados Celsius">
                    <div class="st-chips gx-sim-chips">
                        <button type="button" class="st-chip on" id="gxOk">Condición normal</button>
                        <button type="button" class="st-chip" id="gxBad">Simular desviación</button>
                    </div>
                    <div class="gx-toast" id="gxT" role="alert">
                        Desviación térmica detectada: se avisa al técnico para ajustar los parámetros de la estación de soldadura antes de generar scrap.
                    </div>
                </div>

                <div class="gx-chart">
                    <svg viewBox="0 0 400 150" preserveAspectRatio="none" aria-label="Gráfica de temperatura de soldadura simulada">
                        <rect x="0" y="0" width="400" height="150" fill="#ffffff"></rect>
                        <rect id="gxBand" x="0" y="0" width="400" height="0" fill="#d8f5e3"></rect>
                        <polyline id="gxLine" fill="none" stroke="#1f78c1" stroke-width="2.5" points=""></polyline>
                    </svg>
                    <small>Vista del sistema de monitoreo: lectura simulada con ventana permitida sombreada entre 235 &deg;C y 255 &deg;C.</small>
                </div>
            </div>

            <!-- Píldoras de Tecnologías en la Línea -->
            <div class="d-flex flex-wrap justify-content-center mt-4 st-sec-badges">
                <span class="st-case-sector st-sec-pill">Trazabilidad RFID UHF</span>
                <span class="st-case-sector st-sec-pill">Cobots y AMR Autónomos</span>
                <span class="st-case-sector st-sec-pill">Sensores Láser y Encoders</span>
                <span class="st-case-sector st-sec-pill">Termometría Infrarroja en Soldadura</span>
                <span class="st-case-sector st-sec-pill">Pruebas de Fuerza, Torque e IoT</span>
            </div>
        </section>

        <!-- Proceso Paso a Paso (7 tarjetas con número flotante) -->
        <section class="container py-4 mb-5" id="como-funciona">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">PROCESO PASO A PASO</h2>
            <p class="st-sub">
                Secuencia integral desde la identificación de cada lote de PCB hasta la validación mecánica y supervisión en la nube.
            </p>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">1</div>
                        <h5 class="mt-3 st-step-title">Trazabilidad inteligente</h5>
                        <p class="mb-0 text-muted st-step-text">
                            Etiquetas RFID UHF C0404-H3 leídas por el lector portátil <a href="https://tienda.logicbus.com.mx/806-0068-00_p_25760.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">3048E (806-0068-00)</a> registran el lote y las especificaciones de cada PCB desde el inicio de la línea.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">2</div>
                        <h5 class="mt-3 st-step-title">Ensamble automatizado de componentes</h5>
                        <p class="mb-0 text-muted st-step-text">
                            Los robots colaborativos <a href="../robots-siasun.php" class="blue link-orange font-weight-bold">SIASUN</a> manipulan y alimentan componentes junto a los operadores humanos, acelerando el montaje con alta repetibilidad.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">3</div>
                        <h5 class="mt-3 st-step-title">Optimización del ensamble</h5>
                        <p class="mb-0 text-muted st-step-text">
                            Un sensor láser <a href="https://tienda.logicbus.com.mx/SLVC_p_16040.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">SmartDoT SLVC</a> verifica presencia y alineación, mientras un encoder <a href="https://tienda.logicbus.com.mx/R20-P240AJ8-30S3-RC_p_35197.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">Photocraft R20</a> sincroniza el transportador con el PLC.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">4</div>
                        <h5 class="mt-3 st-step-title">Soldadura y ensamble final</h5>
                        <p class="mb-0 text-muted st-step-text">
                            El AMR <a href="https://tienda.logicbus.com.mx/QC2-00001_p_37124.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">Quasi C2</a> traslada los lotes a soldadura y un sensor infrarrojo <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-infrarrojos-pyrocube-sx" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">PyroCube XS</a> monitorea la temperatura hacia el PLC o DAQ.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">5</div>
                        <h5 class="mt-3 st-step-title">Pruebas y control de calidad</h5>
                        <p class="mb-0 text-muted st-step-text">
                            Celdas de carga <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-tipo-s-lsb205" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">LSB205</a> y sensores de torque <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-torque-sensor-de-torque-rotatorio-trh300" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">TRH300</a> de FUTEK verifican resistencia mecánica y el software <a href="https://tienda.logicbus.com.mx/FSH04877_p_36733.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">SENSIT</a> registra los resultados.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">6</div>
                        <h5 class="mt-3 st-step-title">Monitoreo en tiempo real</h5>
                        <p class="mb-0 text-muted st-step-text">
                            Una <a href="https://tienda.logicbus.com.mx/pcs-y-comunicaciones-industriales-computadoras-industriales" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">PC industrial</a> supervisa la línea completa y sincroniza las métricas con la <a href="https://tienda.logicbus.com.mx/software-y-herramientas-de-desarrollo-scada-plataforma-iot-fatek" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">Plataforma IoT de FATEK</a>.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">7</div>
                        <h5 class="mt-3 st-step-title">Ajuste manual en estación</h5>
                        <p class="mb-0 text-muted st-step-text">
                            Cuando se requiere ajustar parámetros en planta, los técnicos intervienen mediante un teclado industrial robusto <a href="https://tienda.logicbus.com.mx/search.asp?keyword=D-87PB&amp;search=" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">D-87PB</a>.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Ventajas de la Aplicación -->
        <section class="container mb-5" id="ventajas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">VENTAJAS DE LA APLICACIÓN</h2>
            <p class="st-sub">
                Impacto directo en trazabilidad por lote, productividad de ensamble, aseguramiento de calidad y reducción de retrabajos.
            </p>

            <div class="st-cases-grid">
                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Identificación RFID</span>
                    </div>
                    <h4>Trazabilidad completa</h4>
                    <p>
                        Cada lote y cada tarjeta PCB quedan identificados automáticamente y sin contacto con su historial de producción.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Cobots y AMR</span>
                    </div>
                    <h4>Automatización para mayor eficiencia</h4>
                    <p>
                        Los cobots y robots móviles asumen tareas repetitivas y de acarreo para que el personal se concentre en labores de mayor valor.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Cero defectos</span>
                    </div>
                    <h4>Ensamble preciso con control de calidad</h4>
                    <p>
                        Sensores de presencia, temperatura infrarroja, fuerza y torque validan el producto en cada estación crítica del proceso.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Respuesta inmediata</span>
                    </div>
                    <h4>Monitoreo en tiempo real</h4>
                    <p>
                        Visibilidad continua de las variables de proceso para corregir desviaciones térmicas o mecánicas antes de producir scrap.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Plataforma IoT</span>
                    </div>
                    <h4>Análisis centralizado de datos</h4>
                    <p>
                        Los datos de pruebas en SENSIT y métricas de producción convergen en PC industrial y nube para la toma de decisiones.
                    </p>
                </div>
            </div>
        </section>

        <!-- Equipos Recomendados -->
        <section class="container mb-5" id="equipos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">EQUIPOS RECOMENDADOS</h2>
            <p class="st-sub">
                Lectores RFID, robótica colaborativa y móvil, sensórica industrial, instrumentación de fuerza/torque y supervisión IoT para manufactura electrónica.
            </p>

            <div class="products-grid">
                <article class="product-card">
                    <span class="area-badge">RFID Inc</span>
                    <div class="product-img-box">
                        <span>806-0068-00</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/806-0068.jpg" alt="Lector portátil UHF RFID 806-0068-00" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">RFID UHF</span>
                        <span class="tag-badge">Portátil 3048E</span>
                    </div>
                    <h3>806-0068-00</h3>
                    <p>
                        Lector RFID UHF portátil modelo 3048E para identificación sin contacto y trazabilidad de lotes de tarjetas electrónicas.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/806-0068-00_p_25760.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">SIASUN</span>
                    <div class="product-img-box">
                        <span>Cobots SIASUN</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/siasun.webp" alt="Robots colaborativos SIASUN" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Colaborativo</span>
                        <span class="tag-badge">Alta Precisión</span>
                    </div>
                    <h3>Cobots SIASUN</h3>
                    <p>
                        Robots colaborativos industriales para manipulación, pick &amp; place y alimentación precisa de componentes electrónicos.
                    </p>
                    <a href="../robots-siasun.php" class="btn-circle btn-full mt-auto">Ver cobots SIASUN</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Tri-Tronics</span>
                    <div class="product-img-box">
                        <span>SmartDoT SLVC</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/226/SLVC.jpg" alt="Sensor láser Tri-Tronics SMARTEYE SmartDoT SLVC" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Sensor Láser</span>
                        <span class="tag-badge">Alineación</span>
                    </div>
                    <h3>SmartDoT SLVC</h3>
                    <p>
                        Sensor fotoeléctrico láser SMARTEYE SmartDoT para detección de presencia y verificación de posición de piezas pequeñas.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/SLVC_p_16040.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Photocraft</span>
                    <div class="product-img-box">
                        <span>R20-P240AJ8-30S3 RC</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/226/r20-p240aj8-30s3%20rc.jpg" alt="Encoder rotativo programable Photocraft R20" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Encoder Eje</span>
                        <span class="tag-badge">Programable</span>
                    </div>
                    <h3>R20-P240AJ8-30S3 RC</h3>
                    <p>
                        Codificador rotativo programable serie R20 para medición exacta de desplazamiento y velocidad en bandas transportadoras.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/R20-P240AJ8-30S3-RC_p_35197.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Quasi Robotics</span>
                    <div class="product-img-box">
                        <span>Quasi C2 (QC2-00001)</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/331/model-c2.jpg" alt="Robot móvil autónomo AMR Quasi C2 QC2-00001" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">AMR Autónomo</span>
                        <span class="tag-badge">Intralogística</span>
                    </div>
                    <h3>Quasi C2 (QC2-00001)</h3>
                    <p>
                        Carro de entrega autónomo Model C2 AMR para traslado seguro de lotes de componentes hacia estaciones de soldadura.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/QC2-00001_p_37124.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Calex</span>
                    <div class="product-img-box">
                        <span>PyroCube XS</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/imagenes/productos/transductores-sensores/temperatura/infrarojos/pyrocube_xs/pyrocube_xs.jpg" alt="Sensor infrarrojo de temperatura Calex PyroCube XS" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Infrarrojo IR</span>
                        <span class="tag-badge">Micro-objetivos</span>
                    </div>
                    <h3>PyroCube XS</h3>
                    <p>
                        Sensor de temperatura infrarrojo sin contacto con óptica enfocada para medir puntos de soldadura y objetivos diminutos.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-infrarrojos-pyrocube-sx" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>LSB205</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LSB205.jpg" alt="Celda de carga miniatura tipo S FUTEK LSB205" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Tensión / Compresión</span>
                        <span class="tag-badge">Miniatura Tipo S</span>
                    </div>
                    <h3>LSB205</h3>
                    <p>
                        Sensor de fuerza en miniatura tipo S de alta precisión para pruebas mecánicas de inserción y resistencia en ensambles.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-tipo-s-lsb205" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>TRH300</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/TRH300-HEX-DRIVE-ROTARY-TORQUE-SENSOR-1.jpg" alt="Sensor de torque rotatorio hexagonal FUTEK TRH300" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Torque Rotativo</span>
                        <span class="tag-badge">Arrastre Hexagonal</span>
                    </div>
                    <h3>TRH300</h3>
                    <p>
                        Sensor de par giratorio de accionamiento hexagonal para auditoría y verificación de apriete en ensamblajes electrónicos.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-torque-sensor-de-torque-rotatorio-trh300" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>USB225 (FSH04720)</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/fsh04720.jpg" alt="Acondicionador de señal USB FUTEK USB225 FSH04720" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Salida USB</span>
                        <span class="tag-badge">Alta Resolución</span>
                    </div>
                    <h3>USB225 (FSH04720)</h3>
                    <p>
                        Acondicionador de señal digital individual optimizado para conectar celdas de carga directamente a PC de pruebas.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/FSH04720_p_34149.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>IAA100 (FSH03863)</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/fsh03863.jpg" alt="Amplificador analógico de voltaje FUTEK IAA100 FSH03863" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Salida de Voltaje</span>
                        <span class="tag-badge">Riel DIN</span>
                    </div>
                    <h3>IAA100 (FSH03863)</h3>
                    <p>
                        Amplificador de voltaje en aluminio para acondicionamiento de señal de sensores de galga extensométrica hacia PLC.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/FSH03863_p_11905.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>SENSIT (FSH04877)</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/fsh04877.jpg" alt="Software de prueba y medición FUTEK SENSIT FSH04877" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Software PC</span>
                        <span class="tag-badge">Gráficas y Datos</span>
                    </div>
                    <h3>SENSIT (FSH04877)</h3>
                    <p>
                        Software de prueba y medición para captura en vivo, graficación y registro de calidad con instrumentos FUTEK.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/FSH04877_p_36733.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FATEK</span>
                    <div class="product-img-box">
                        <span>Plataforma IoT FATEK</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/IOT.jpg" alt="Licencia de Plataforma IoT FATEK" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">IIoT Cloud</span>
                        <span class="tag-badge">SCADA / Remoto</span>
                    </div>
                    <h3>Plataforma IoT FATEK</h3>
                    <p>
                        Licencia de plataforma IoT para sincronizar indicadores de línea, visualizar tendencias y recibir alertas remotas.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/software-y-herramientas-de-desarrollo-scada-plataforma-iot-fatek" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Cómputo Industrial</span>
                    <div class="product-img-box">
                        <span>Computadoras Industriales</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/GP-3000.jpg" alt="Computadora industrial GP-3000" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Fanless 24/7</span>
                        <span class="tag-badge">Grado Industrial</span>
                    </div>
                    <h3>PC Industrial</h3>
                    <p>
                        Computadoras industriales robustas para centralizar adquisición de datos, ejecutar SENSIT y enlazar la planta con la nube.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/pcs-y-comunicaciones-industriales-computadoras-industriales" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Ver en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Logicbus Teclados</span>
                    <div class="product-img-box">
                        <span>D-87PB</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/298/LBD-29887PB.jpg" alt="Teclado industrial D-87PB" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Uso Rudo</span>
                        <span class="tag-badge">Montaje en Planta</span>
                    </div>
                    <h3>D-87PB</h3>
                    <p>
                        Teclado industrial resistente y ergonómico diseñado para operación continua e intervención segura en piso de producción.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/search.asp?keyword=D-87PB&amp;search=" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>
            </div>
        </section>

        <!-- Marcas Recomendadas (URLs directas rescatadas del PHP actual) -->
        <section class="container mb-5" id="marcas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">MARCAS RECOMENDADAS</h2>
            <p class="st-sub">
                Fabricantes líderes en robótica colaborativa, detección óptica, pirometría infrarroja y medición de fuerza/torque respaldados por Logicbus.
            </p>

            <div class="products-grid products-grid--4 px-0">
                <article class="product-card h-100 text-center">
                    <div class="product-img-box">
                        <span>SIASUN</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/siasun.webp" alt="SIASUN" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>SIASUN</h3>
                    <p>
                        Robots colaborativos industriales para ensamble de precisión, alimentación de piezas y trabajo seguro junto a operadores.
                    </p>
                    <a href="../robots-siasun.php" class="btn-circle btn-full mt-auto">Ver marca SIASUN</a>
                </article>

                <article class="product-card h-100 text-center">
                    <div class="product-img-box">
                        <span>Tri-Tronics</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/tri-tronics.webp" alt="Tri-Tronics" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>Tri-Tronics</h3>
                    <p>
                        Sensores fotoeléctricos y láser de alta velocidad para detección de presencia, contraste y alineación en líneas rápidas.
                    </p>
                    <a href="../tri-tronics.php" class="btn-circle btn-full mt-auto">Ver marca Tri-Tronics</a>
                </article>

                <article class="product-card h-100 text-center">
                    <div class="product-img-box">
                        <span>Calex</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/calex.webp" alt="Calex" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>Calex</h3>
                    <p>
                        Sensores y pirómetros infrarrojos sin contacto con óptica enfocada para control térmico en procesos de soldadura.
                    </p>
                    <a href="../calex.php" class="btn-circle btn-full mt-auto">Ver marca Calex</a>
                </article>

                <article class="product-card h-100 text-center">
                    <div class="product-img-box">
                        <span>FUTEK</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/futek.webp" alt="FUTEK" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>FUTEK</h3>
                    <p>
                        Celdas de carga miniatura, sensores de torque rotatorio, acondicionadores USB/analógicos y software SENSIT.
                    </p>
                    <a href="../futek.php" class="btn-circle btn-full mt-auto">Ver marca FUTEK</a>
                </article>
            </div>
        </section>

        <!-- Videos de la Aplicación (Opción A: sin loading="lazy" y con enablejsapi + origin para GTM) -->
        <section class="container mb-5" id="videos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">VIDEOS DE LA APLICACIÓN</h2>
            <p class="st-sub">
                Demostraciones técnicas de robótica, sensórica y pruebas de calidad aplicables a líneas de manufactura electrónica.
            </p>

            <div class="row justify-content-center">
                <div class="col-md-6 mb-4">
                    <article class="product-card h-100">
                        <span class="area-badge">Video Técnico 1</span>
                        <div class="embed-responsive embed-responsive-16by9 rounded mb-3">
                            <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/rc1uvanTcTg?enablejsapi=1&amp;origin=https://www.logicbus.com.mx&amp;rel=0" title="Automatización en líneas de ensamblaje electrónico - Video 1" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                        <h3>Tecnologías de automatización para ensamble electrónico (Parte 1)</h3>
                    </article>
                </div>

                <div class="col-md-6 mb-4">
                    <article class="product-card h-100">
                        <span class="area-badge">Video Técnico 2</span>
                        <div class="embed-responsive embed-responsive-16by9 rounded mb-3">
                            <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/qjQcF59wlqM?enablejsapi=1&amp;origin=https://www.logicbus.com.mx&amp;rel=0" title="Automatización en líneas de ensamblaje electrónico - Video 2" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                        <h3>Sensórica de precisión y control en línea de producción (Parte 2)</h3>
                    </article>
                </div>

                <div class="col-md-6 mb-4">
                    <article class="product-card h-100">
                        <span class="area-badge">Video Técnico 3</span>
                        <div class="embed-responsive embed-responsive-16by9 rounded mb-3">
                            <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/al6aXxsQzFs?enablejsapi=1&amp;origin=https://www.logicbus.com.mx&amp;rel=0" title="Automatización en líneas de ensamblaje electrónico - Video 3" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                        <h3>Transporte autónomo y monitoreo térmico sin contacto (Parte 3)</h3>
                    </article>
                </div>

                <div class="col-md-6 mb-4">
                    <article class="product-card h-100">
                        <span class="area-badge">Video Técnico 4</span>
                        <div class="embed-responsive embed-responsive-16by9 rounded mb-3">
                            <iframe class="embed-responsive-item" src="https://www.youtube.com/embed/uS1SJ9ujjx0?enablejsapi=1&amp;origin=https://www.logicbus.com.mx&amp;rel=0" title="Automatización en líneas de ensamblaje electrónico - Video 4" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                        </div>
                        <h3>Pruebas mecánicas de fuerza, torque y supervisión IoT (Parte 4)</h3>
                    </article>
                </div>
            </div>
        </section>

        <!-- Artículos Relacionados (Portadas reales rescatadas del PHP en producción) -->
        <section class="container mb-5" id="articulos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">ARTÍCULOS RELACIONADOS</h2>
            <p class="st-sub">
                Casos de aplicación y notas técnicas sobre manufactura electrónica, instrumentación y diagnóstico en nuestro blog.
            </p>

            <div class="products-grid products-grid--4 px-0">
                <article class="product-card">
                    <span class="area-badge">Automatización</span>
                    <div class="product-img-box cover">
                        <span>Ensamblaje electrónico</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2025/02/Automatizacion-en-Lineas-de-Ensamblaje-Electronico.png" alt="Automatización en líneas de ensamblaje electrónico" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>Automatización en líneas de ensamblaje electrónico</h3>
                    <p>
                        Integración de trazabilidad RFID, cobots, AMR y pruebas de calidad para optimizar la fabricación de PCB.
                    </p>
                    <a href="https://www.logicbus.com.mx/blog/automatizacion-en-lineas-de-ensamblaje-electronico/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Leer artículo</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Registradores</span>
                    <div class="product-img-box cover">
                        <span>NanoTemp125</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2025/01/NanoTemp125-La-Nueva-Frontera-en-Registro-de-Temperatura-Compacto.png" alt="NanoTemp125: la nueva frontera en registro de temperatura compacto" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>NanoTemp125: la nueva frontera en registro de temperatura compacto</h3>
                    <p>
                        Registro térmico ultracompacto para validación de procesos industriales con espacios reducidos.
                    </p>
                    <a href="https://www.logicbus.com.mx/blog/nanotemp125-la-nueva-frontera-en-registro-de-temperatura-compacto/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Leer artículo</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Registradores</span>
                    <div class="product-img-box cover">
                        <span>Light101A de MadgeTech</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2025/01/Light101A-de-MadgeTech-Revolucionando-el-Monitoreo-de-Fotoperiodos.png" alt="Light101A de MadgeTech: revolucionando el monitoreo de fotoperiodos" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>Light101A de MadgeTech: revolucionando el monitoreo de fotoperiodos</h3>
                    <p>
                        Adquisición precisa de ciclos lumínicos para cámaras ambientales, laboratorios y control de pruebas.
                    </p>
                    <a href="https://www.logicbus.com.mx/blog/light101a-de-madgetech-revolucionando-el-monitoreo-de-fotoperiodos/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Leer artículo</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Pruebas</span>
                    <div class="product-img-box cover">
                        <span>Detección de fallos</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2025/01/Deteccion-de-Fallos-en-Equipos-Medicos-Garantizando-la-Continuidad-Operativa-scaled.png" alt="Detección de fallos en equipos médicos" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>Detección de fallos en equipos médicos</h3>
                    <p>
                        Instrumentación de prueba y medición para asegurar confiabilidad electrónica y continuidad operativa.
                    </p>
                    <a href="https://www.logicbus.com.mx/blog/deteccion-de-fallos-en-equipos-medicos/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Leer artículo</a>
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
                            <span>1. ¿Qué es la automatización en una línea de ensamblaje electrónico?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse1" class="collapse show" aria-labelledby="heading1" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Es el uso de robots, sensores, identificación y supervisión para producir tarjetas electrónicas con más eficiencia, calidad y control: desde identificar cada lote hasta probar el producto terminado.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading2">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse2" role="button" aria-expanded="false" aria-controls="collapse2">
                            <span>2. ¿Cómo se logra la trazabilidad de las PCB?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse2" class="collapse" aria-labelledby="heading2" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Con etiquetas RFID UHF y un lector UHF portátil que registra el lote y las especificaciones de cada tarjeta durante el proceso.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading3">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse3" role="button" aria-expanded="false" aria-controls="collapse3">
                            <span>3. ¿Qué papel tienen los cobots en el ensamble?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse3" class="collapse" aria-labelledby="heading3" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Los cobots SIASUN manejan y alimentan componentes junto a los operadores, de modo que se automatiza la tarea sin separar a las personas de la línea.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading4">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse4" role="button" aria-expanded="false" aria-controls="collapse4">
                            <span>4. ¿Cómo verifico presencia y alineación de piezas?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse4" class="collapse" aria-labelledby="heading4" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Con un sensor láser SMARTEYE SmartDoT conectado a un PLC, que valida que la pieza esté presente y bien alineada.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading5">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse5" role="button" aria-expanded="false" aria-controls="collapse5">
                            <span>5. ¿Para qué sirve un encoder en el transportador?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse5" class="collapse" aria-labelledby="heading5" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Para conocer su velocidad y posición y sincronizar el resto de la línea. En esta aplicación se usa el encoder programable R20 de Photocraft conectado al PLC.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading6">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse6" role="button" aria-expanded="false" aria-controls="collapse6">
                            <span>6. ¿Cómo monitoreo la temperatura de soldadura?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse6" class="collapse" aria-labelledby="heading6" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Con un sensor infrarrojo como el PyroCube XS, con óptica enfocada para objetivos muy pequeños, que envía los datos a un PLC o sistema de adquisición de datos.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading7">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse7" role="button" aria-expanded="false" aria-controls="collapse7">
                            <span>7. ¿Cómo pruebo la resistencia mecánica del producto?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse7" class="collapse" aria-labelledby="heading7" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Con sensores de fuerza LSB205 y de torque TRH300 de FUTEK, acondicionados con USB225 e IAA100, y con el software SENSIT para recolectar los resultados.
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Sección Final de Contacto (Formulario Odoo) -->
    <section class="section-blue text-center py-5 mt-5 st-contact-section" id="contacto">
        <div class="container mb-5">
            <h2 class="title text-white mb-3 text-uppercase">¿Necesitas ayuda con tu línea de ensamblaje?</h2>
            <p class="paragraph text-white text-max-800 mx-auto st-contact-lead">
                Cuéntanos qué línea de ensamblaje electrónico quieres automatizar, qué etapas necesitas cubrir y qué PLC o sistema usas, y nuestros ingenieros te recomiendan la solución adecuada.
            </p>
            <div class="d-flex justify-content-center flex-wrap mt-4 gap-15">
                <a href="#equipos" class="btn-pill-solid">Ver equipos recomendados</a>
                <a href="https://api.whatsapp.com/send?phone=525554316718&amp;text=Hola%20Logicbus,%20me%20gustar%C3%ADa%20cotizar%20una%20soluci%C3%B3n%20de%20automatizaci%C3%B3n%20para%20l%C3%ADneas%20de%20ensamblaje%20electr%C3%B3nico" target="_blank" rel="noopener noreferrer" class="btn-pill-outline">Cotizar por WhatsApp</a>
            </div>
        </div>
        <div class="container">
            <div class="card shadow-lg border-0 st-contact-card">
                <iframe loading="lazy" title="Atención a clientes Logicbus - Cotizar Automatización en Ensamblaje Electrónico" src="https://tienda.logicbus.mx/atencion-a-clientes" allowfullscreen class="st-contact-iframe"></iframe>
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

    <!-- Interactividad del diagrama de ensamblaje electrónico y simulador de soldadura -->
    <script>
        (function () {
            'use strict';

            var wrap = document.getElementById('gxW');
            if (!wrap) {
                return;
            }

            var order = ['r', 'c', 'o', 'e', 'q', 'p', 'f', 'm', 'k'];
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

            /* Simulador de temperatura de soldadura (ventana permitida de ejemplo: 235 °C a 255 °C) */
            var baseTemp = 245;
            var historyVals = [];
            var MAX_POINTS = 40;
            var LO = 235;
            var HI = 255;
            var Y_MIN = 200;
            var Y_MAX = 290;

            var elBand = document.getElementById('gxBand');
            var elLine = document.getElementById('gxLine');
            var elVal = document.getElementById('gxV');
            var elState = document.getElementById('gxS');
            var elLcd = document.getElementById('gxLcd');
            var elRange = document.getElementById('gxR');
            var elToast = document.getElementById('gxT');
            var btnOk = document.getElementById('gxOk');
            var btnBad = document.getElementById('gxBad');

            function mapY(temp) {
                return 150 - ((temp - Y_MIN) / (Y_MAX - Y_MIN)) * 150;
            }

            if (elBand) {
                var yTop = mapY(HI);
                elBand.setAttribute('y', yTop.toFixed(1));
                elBand.setAttribute('height', (mapY(LO) - yTop).toFixed(1));
            }

            function syncPresetButtons(temp) {
                var isOut = temp < LO || temp > HI;
                if (btnOk) {
                    btnOk.classList.toggle('on', !isOut);
                }
                if (btnBad) {
                    btnBad.classList.toggle('on', isOut);
                }
            }

            function renderTemp(temp) {
                var isAlarm = temp < LO || temp > HI;
                var formatted = Math.round(temp) + ' \u00b0C';

                wrap.classList.toggle('gx-alarm', isAlarm);

                if (elToast) {
                    elToast.classList.toggle('on', isAlarm);
                }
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
                    baseTemp = parseFloat(elRange.value) || 245;
                    syncPresetButtons(baseTemp);
                    renderTemp(baseTemp);
                });
            }

            if (btnOk) {
                btnOk.addEventListener('click', function () {
                    baseTemp = 245;
                    if (elRange) {
                        elRange.value = '245';
                    }
                    syncPresetButtons(baseTemp);
                    renderTemp(baseTemp);
                });
            }

            if (btnBad) {
                btnBad.addEventListener('click', function () {
                    baseTemp = 275;
                    if (elRange) {
                        elRange.value = '275';
                    }
                    syncPresetButtons(baseTemp);
                    renderTemp(baseTemp);
                });
            }

            setInterval(function () {
                if (document.hidden) {
                    return;
                }
                var jitter = Math.round(baseTemp + (Math.random() - 0.5) * 3);
                renderTemp(jitter);
            }, 1400);

            selectNode('r');
            syncPresetButtons(baseTemp);
            renderTemp(baseTemp);
        })();
    </script>

    <?php echo isset($var_footer) ? $var_footer : ''; ?>
</body>
</html>