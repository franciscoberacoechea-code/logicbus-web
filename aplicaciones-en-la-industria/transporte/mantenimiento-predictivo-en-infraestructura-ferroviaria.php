<?php
require("../../admin/config.php");
if (file_exists("../../libreria/libreria.php")) {
    include_once("../../libreria/libreria.php");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Mantenimiento predictivo en infraestructura ferroviaria | Logicbus</title>
    <meta name="description" content="Mantenimiento predictivo en trenes con sensores de temperatura, vibración, peso y torque, gateway 4G y alarmas MadgeTech en tiempo real para reducir fallos e inactividad.">
    <meta name="keywords" content="mantenimiento predictivo ferroviario, monitoreo de trenes en tiempo real, sensores para infraestructura ferroviaria, temperatura en frenos de tren, vibracion en ejes y motores, MadgeTech RFTCTemp2000A, Shock300, RFVolt2000A, RFC1000 Cloud Relay, celdas de carga FUTEK LLB LCF, sensores de torque rotatorio TRS TRD, router 4G industrial 3onedata IRT5300L, Logicbus">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.logicbus.com.mx/aplicaciones-en-la-industria/transporte/mantenimiento-predictivo-en-infraestructura-ferroviaria">

    <!-- Open Graph / Social -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Mantenimiento predictivo en infraestructura ferroviaria | Logicbus">
    <meta property="og:description" content="Mantenimiento predictivo en trenes con sensores de temperatura, vibración, peso y torque, gateway 4G y alarmas MadgeTech en tiempo real para reducir fallos e inactividad.">
    <meta property="og:url" content="https://www.logicbus.com.mx/aplicaciones-en-la-industria/transporte/mantenimiento-predictivo-en-infraestructura-ferroviaria">
    <meta property="og:locale" content="es_MX">
    <meta property="og:image" content="https://tienda.logicbus.com.mx/assets/images/rftctemp2000a-mp.jpg">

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
                "name": "Transporte",
                "item": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/transporte/"
            },
            {
                "@type": "ListItem",
                "position": 4,
                "name": "Ferroviaria",
                "item": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/transporte/ferroviaria.php"
            },
            {
                "@type": "ListItem",
                "position": 5,
                "name": "Mantenimiento predictivo en infraestructura ferroviaria",
                "item": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/transporte/mantenimiento-predictivo-en-infraestructura-ferroviaria"
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "HowTo",
        "name": "Cómo funciona el mantenimiento predictivo en infraestructura ferroviaria",
        "step": [
            {
                "@type": "HowToStep",
                "position": 1,
                "name": "Recolección de datos",
                "text": "Los sensores de vibración y temperatura RFTCTemp2000A y Shock300 recopilan datos de los componentes críticos del tren en tiempo real."
            },
            {
                "@type": "HowToStep",
                "position": 2,
                "name": "Centralización de datos",
                "text": "Los datos se envían al RFC1000 Cloud Relay, que centraliza la información y permite enviarla a través de Ethernet."
            },
            {
                "@type": "HowToStep",
                "position": 3,
                "name": "Transmisión a la nube",
                "text": "El Gateway IoT IRT5300L-5T2D-2P12_36 convierte los datos en información digital y los envía a la nube para su análisis."
            },
            {
                "@type": "HowToStep",
                "position": 4,
                "name": "Visualización y alerta",
                "text": "El software MadgeTech 4 procesa y visualiza los datos. Los operadores monitorean gráficos e indicadores y configuran alarmas para identificar rápidamente cualquier anomalía."
            },
            {
                "@type": "HowToStep",
                "position": 5,
                "name": "Acciones ante anomalías",
                "text": "Si se detectan condiciones anormales, el sistema de alarmas de MadgeTech 4 envía notificaciones y activa señales visuales y sonoras para alertar al personal de mantenimiento, que puede actuar de inmediato y reducir los riesgos operativos del tren."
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
                "name": "¿Qué es el mantenimiento predictivo en el sector ferroviario?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Es el monitoreo en tiempo real de componentes críticos del tren, como motores, ejes y frenos, para identificar problemas antes de que se conviertan en fallos críticos, optimizando los costos de mantenimiento y reduciendo el tiempo de inactividad."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué sensores se instalan en el tren?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Registradores de temperatura con termopar RFTCTemp2000A, registradores de impacto y vibración Shock300, celdas de carga FUTEK LLB o LCF para peso y distribución de carga, y sensores de torque rotatorios FUTEK TRS y TRD."
                }
            },
            {
                "@type": "Question",
                "name": "¿Cómo se detecta un sobrecalentamiento en los frenos?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Con registradores de temperatura basados en termopares de MadgeTech en el sistema de frenado. Si hay sobrecalentamiento, el sistema envía alertas, ya que puede indicar una posible falla."
                }
            },
            {
                "@type": "Question",
                "name": "¿Cómo se mide el peso y la distribución de la carga?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Con celdas de carga FUTEK de las familias LLB o LCF instaladas en los ejes o en puntos estratégicos de los vagones, conectadas a una caja sumadora IAC200 y al registrador de voltaje inalámbrico RFVolt2000A."
                }
            },
            {
                "@type": "Question",
                "name": "¿Cómo llegan los datos a la nube?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Los sensores envían los datos al RFC1000 Cloud Relay, que los centraliza. Después, el router 4G industrial IRT5300L-5T2D-2P12_36 los transmite a la nube, donde se visualizan en MadgeTech."
                }
            },
            {
                "@type": "Question",
                "name": "¿Cómo me avisa el sistema de una anomalía?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "El software MadgeTech 4 permite configurar alertas visuales y sonoras, y notificaciones por correo electrónico, para que el personal de mantenimiento reaccione rápido sin importar dónde se encuentre."
                }
            },
            {
                "@type": "Question",
                "name": "¿Puedo ver los datos desde mi celular?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Sí. Los datos están disponibles en dispositivos móviles o en cualquier dispositivo con acceso a internet."
                }
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "Mantenimiento predictivo en infraestructura ferroviaria",
        "description": "Monitoreo en tiempo real de temperatura, vibración, peso y torque en trenes con sensores MadgeTech y FUTEK.",
        "mainEntityOfPage": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/transporte/mantenimiento-predictivo-en-infraestructura-ferroviaria",
        "publisher": {
            "@type": "Organization",
            "name": "Logicbus",
            "url": "https://www.logicbus.com.mx/"
        }
    }
    </script>

    <!-- Hojas de Estilo Globales (RESPETAR ESTE ORDEN EXACTO) -->
    <?php echo isset($favicon) ? $favicon : ''; ?>
    <?php echo isset($boostrap_css) ? $boostrap_css : '<link href="../../libreria/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">'; ?>
    <?php echo isset($own_file_css) ? $own_file_css : '<link rel="stylesheet" type="text/css" href="../../libreria/estilos.css">'; ?>
    <?php echo isset($subcategorias) ? $subcategorias : ''; ?>
    <?php echo isset($menu) ? $menu : ''; ?>
    <?php echo isset($estilos) ? $estilos : '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">'; ?>
    <?php echo isset($footer_css) ? $footer_css : ''; ?>
    <?php echo isset($flickity_css) ? $flickity_css : ''; ?>

    <!-- Plantilla Global de Marcas y Soluciones (SIEMPRE debajo de $estilos y $footer_css) -->
    <link rel="stylesheet" href="../../libreria/plantilla-marcas.css?v=<?php echo file_exists('../../libreria/plantilla-marcas.css') ? filemtime('../../libreria/plantilla-marcas.css') : '1'; ?>">

    <!-- Estilos exclusivos del Hero ferroviario, diagrama SVG de tren y simulador de frenos -->
    <style>
        .st-banner.st-banner--ferro {
            background-image: linear-gradient(100deg, rgba(14, 36, 58, 0.93) 0%, rgba(34, 82, 122, 0.85) 52%, rgba(20, 50, 80, 0.62) 100%), url("https://www.logicbus.com.mx/aplicaciones-en-la-industria/img/ferroviaria.png");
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
            aspect-ratio: 1000 / 880;
            width: 100%;
        }
        .gx-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }
        .gx-g,
        .gx-subgrid-2,
        .gx-subgrid-3,
        .gx-subgrid-4 {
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
        .gx-d {
            fill: #ffffff;
            stroke: rgba(0, 0, 0, 0.25);
            stroke-width: 1;
        }
        .gx-alarm .gxal {
            filter: drop-shadow(0 0 5px rgba(229, 56, 59, 0.75));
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
        .gxn-lcf  { --x: 14; --y: 20.5; }
        .gxn-sh   { --x: 62; --y: 20.5; }
        .gxn-pc   { --x: 86; --y: 20.5; }
        .gxn-iac  { --x: 14; --y: 43; }
        .gxn-rfv  { --x: 38; --y: 43; }
        .gxn-rftc { --x: 62; --y: 43; }
        .gxn-tc   { --x: 86; --y: 43; }
        .gxn-rfc  { --x: 62; --y: 68.5; }
        .gxn-ph   { --x: 14; --y: 89; }
        .gxn-cl   { --x: 38; --y: 89; }
        .gxn-rt   { --x: 62; --y: 89; }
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
        .gx-alarm .gxn-tc,
        .gx-alarm .gxn-rftc,
        .gx-alarm .gxn-cl,
        .gx-alarm .gxn-ph {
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
        .gx-leg-bar--p {
            background: #7b3fa0;
        }
        .gx-leg-bar--s {
            background: #1fb866;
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
        .gx-mini-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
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
                width: 17.5%;
                min-width: 116px;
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

        /* Tablets verticales (iPad Mini / iPad Air: 576px a 991.98px) y Móviles (< 576px) */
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
            .gx-g--usb {
                background: #eef6f1;
                border: 2px dashed #b7dec6;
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
            .gx-gt--purple {
                background: #7b3fa0;
            }
            .gx-gt--green {
                background: #178a4c;
            }
            .gx-gt--net {
                background: #1f78c1;
            }
            .gx-subgrid-2,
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
            .gx-subgrid-2,
            .gx-subgrid-3,
            .gx-subgrid-4 {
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
            .gx-cn--p {
                background: repeating-linear-gradient(180deg, #7b3fa0 0 8px, #d3bce4 8px 14px);
                animation: gxVertFlow 1s linear infinite;
            }
            .gx-cn--s {
                background: repeating-linear-gradient(180deg, #1fb866 0 8px, #a5ebc5 8px 14px);
                animation: gxVertFlow 1s linear infinite;
            }
            .gx-cn--e {
                background: repeating-linear-gradient(180deg, #1f78c1 0 8px, #7db4e0 8px 14px);
                animation: gxVertFlow 1s linear infinite;
            }
            .gx-cn--w {
                background: repeating-linear-gradient(180deg, #4fd8e8 0 8px, #bff1f7 8px 14px);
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
    </style>
</head>
<body onload="if (typeof menu_actual === 'function') menu_actual();">
    <?php echo isset($var_body) ? $var_body : ''; ?>
    <?php if (file_exists("../../libreria/header.view.php")) require("../../libreria/header.view.php"); ?>

    <!-- Breadcrumb -->
    <nav class="container mt-4 mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-transparent">
            <li class="breadcrumb-item"><a href="../../" class="blue link-orange">Inicio</a></li>
            <li class="breadcrumb-item"><a href="../" class="blue link-orange">Aplicaciones en la Industria</a></li>
            <li class="breadcrumb-item"><a href="./" class="blue link-orange">Transporte</a></li>
            <li class="breadcrumb-item"><a href="./ferroviaria.php" class="blue link-orange">Ferroviaria</a></li>
            <li class="breadcrumb-item active" aria-current="page">Mantenimiento predictivo en infraestructura ferroviaria</li>
        </ol>
    </nav>

    <!-- Banner Hero con imagen ferroviaria de fondo -->
    <section class="banner-container mb-5 st-banner st-banner--ferro">
        <div class="st-banner-inner">
            <span class="st-eyebrow">APLICACIONES EN LA INDUSTRIA &middot; TRANSPORTE FERROVIARIO</span>
            <h1 class="st-banner-title">Mantenimiento predictivo en infraestructura ferroviaria</h1>
            <p class="st-banner-sub">
                Identifica problemas antes de que se conviertan en fallos críticos. Con sensores de temperatura, vibración, peso y torque, y monitoreo en tiempo real, optimizas los costos de mantenimiento, reduces el tiempo de inactividad y proteges la seguridad y la continuidad operativa.
            </p>
            <div class="d-flex flex-wrap gap-15">
                <a href="#diagrama" class="btn-pill-solid">Ver cómo funciona</a>
                <a href="#contacto" class="btn-pill-outline">Cotizar mi proyecto</a>
            </div>
        </div>
    </section>

    <main>
        <!-- Diagrama Interactivo del Tren y Simulador de Frenos -->
        <section class="container mb-5" id="diagrama">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">ASÍ SE CONECTA TU TREN</h2>
            <p class="st-sub">
                Toca cualquier equipo para ver qué hace, o mueve la temperatura del simulador para ver cómo reacciona el sistema.
            </p>

            <div class="gx-wrap" id="gxW">
                <div class="gx-canvas" id="gxC">
                    <svg class="gx-svg" viewBox="0 0 1000 880" preserveAspectRatio="none" aria-hidden="true">
                        <!-- Zona 1: Tren · Sensores a bordo (y = 16 a 464) -->
                        <rect x="16" y="16" width="968" height="448" rx="22" fill="#f3f7fb" stroke="#d6e2ed" stroke-width="2"></rect>
                        <g transform="translate(32,28)">
                            <rect x="0" y="0" width="218" height="24" rx="12" fill="#22527A"></rect>
                            <text x="109" y="16" text-anchor="middle" class="gx-zw">TREN &middot; SENSORES A BORDO</text>
                        </g>

                        <!-- Subzona derecha: Registro USB -->
                        <rect x="748" y="56" width="220" height="196" rx="16" fill="#e8f3ee" stroke="#b7dec6" stroke-width="2" stroke-dasharray="6 6"></rect>
                        <g transform="translate(764,68)">
                            <rect x="0" y="0" width="136" height="22" rx="11" fill="#178a4c"></rect>
                            <text x="68" y="15" text-anchor="middle" class="gx-zw">REGISTRO USB</text>
                        </g>

                        <!-- Zona 2: Comunicación y Nube (y = 512 a 864) -->
                        <rect x="16" y="512" width="968" height="352" rx="22" fill="#eef4fa" stroke="#d6e2ed" stroke-width="2" stroke-dasharray="8 8"></rect>
                        <g transform="translate(32,526)">
                            <rect x="0" y="0" width="196" height="24" rx="12" fill="#1f78c1"></rect>
                            <text x="98" y="16" text-anchor="middle" class="gx-zw">COMUNICACIÓN Y NUBE</text>
                        </g>

                        <!-- Líneas ortogonales por tipo de enlace -->
                        <g class="gx-lines" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path id="gp1" class="gxa" d="M140 180.4 L140 378.4" stroke="#7b3fa0" stroke-width="6"></path>
                            <path id="gp2" class="gxa" d="M140 378.4 L380 378.4" stroke="#7b3fa0" stroke-width="6"></path>
                            <path id="gp3" class="gxa gxal" d="M860 378.4 L620 378.4" stroke="#7b3fa0" stroke-width="6"></path>
                            <path id="gp4" class="gxw" d="M380 378.4 L380 488 L620 488 L620 602.8" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp5" class="gxw gxal" d="M620 378.4 L620 602.8" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp6" class="gxe gxal" d="M620 602.8 L620 783.2" stroke="#1f78c1" stroke-width="6"></path>
                            <path id="gp7" class="gxw gxal" d="M620 783.2 L380 783.2" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp8" class="gxw gxal" d="M380 783.2 L140 783.2" stroke="#4fd8e8" stroke-width="6"></path>
                            <path id="gp9" class="gxs" d="M620 180.4 L860 180.4" stroke="#1fb866" stroke-width="6"></path>
                        </g>

                        <!-- Partículas animadas de telemetría -->
                        <g class="gx-pk">
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="0s"><mpath href="#gp1"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.2s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.2s"><mpath href="#gp1"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.5s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="0.5s"><mpath href="#gp2"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.2s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="0.2s"><mpath href="#gp3"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.5s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.5s"><mpath href="#gp3"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1s"><mpath href="#gp4"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.6s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.6s"><mpath href="#gp5"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.4s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="0.4s"><mpath href="#gp6"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.7s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.7s"><mpath href="#gp6"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.9s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="0.9s"><mpath href="#gp7"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.4s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.4s"><mpath href="#gp8"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.3s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="0.3s"><mpath href="#gp9"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.4s"></set>
                                <animateMotion dur="2.6s" repeatCount="indefinite" begin="1.4s"><mpath href="#gp9"></mpath></animateMotion>
                            </circle>
                        </g>
                    </svg>

                    <!-- Grupo 1: Línea de temperatura (Frenos y motor) -->
                    <div class="gx-g gx-g--board">
                        <span class="gx-gt gx-gt--purple">Tren &middot; Línea de temperatura</span>
                        <div class="gx-subgrid-2">
                            <button type="button" class="gx-n gxn-tc on" data-n="tc" aria-pressed="true">
                                <span class="gx-m">
                                    <svg viewBox="0 0 48 48" aria-hidden="true">
                                        <circle cx="24" cy="24" r="19" fill="#c0392b"></circle>
                                        <path d="M21 28V12a3 3 0 0 1 6 0v16a6 6 0 1 1-6 0z" fill="#ffffff"></path>
                                        <circle cx="24" cy="32" r="3.2" fill="#c0392b"></circle>
                                    </svg>
                                </span>
                                <span class="gxt">
                                    <b>Termopares</b>
                                    <small>Frenos, motor y refrigeración</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--p" aria-hidden="true"><em>Señal análoga</em></span>

                            <button type="button" class="gx-n gxn-rftc" data-n="rftc" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/rftctemp2000a-mp.jpg" alt="RFTCTemp2000A" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                    <span class="gx-lcd" id="gxLcd">45 &deg;C</span>
                                </span>
                                <span class="gxt">
                                    <b>RFTCTemp2000A</b>
                                    <small>Registrador de temperatura (x3)</small>
                                </span>
                            </button>
                        </div>
                        <span class="gx-jp" aria-hidden="true">Inalámbrico, continúa en el RFC1000 Cloud Relay</span>
                    </div>

                    <!-- Grupo 2: Línea de peso y distribución -->
                    <div class="gx-g gx-g--board">
                        <span class="gx-gt gx-gt--purple">Tren &middot; Línea de peso y distribución</span>
                        <div class="gx-subgrid-3">
                            <button type="button" class="gx-n gxn-lcf" data-n="lcf" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LCF456.jpg" alt="Celdas de carga FUTEK" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>Celdas de carga FUTEK</b>
                                    <small>Peso y distribución (LCF o LLB)</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--p" aria-hidden="true"><em>Señal análoga</em></span>

                            <button type="button" class="gx-n gxn-iac" data-n="iac" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/36/FSH02126.jpg" alt="Caja sumadora IAC200" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>IAC200</b>
                                    <small>Caja sumadora, salida de voltaje</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--p" aria-hidden="true"><em>Señal análoga</em></span>

                            <button type="button" class="gx-n gxn-rfv" data-n="rfv" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/09/rfvolt2000a.jpg" alt="Registrador RFVolt2000A" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>RFVolt2000A</b>
                                    <small>Registrador de voltaje</small>
                                </span>
                            </button>
                        </div>
                        <span class="gx-jp" aria-hidden="true">Inalámbrico, continúa en el RFC1000 Cloud Relay</span>
                    </div>

                    <!-- Grupo 3: Impacto y vibración (Registro USB) -->
                    <div class="gx-g gx-g--usb">
                        <span class="gx-gt gx-gt--green">Impacto y vibración &middot; Registro USB</span>
                        <div class="gx-subgrid-2">
                            <button type="button" class="gx-n gxn-sh" data-n="sh" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/Shock300.jpg" alt="Registrador triaxial Shock300" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>Shock300</b>
                                    <small>Impacto y vibración</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--s" aria-hidden="true"><em>Serial USB</em></span>

                            <button type="button" class="gx-n gxn-pc" data-n="pc" aria-pressed="false">
                                <span class="gx-m">
                                    <svg viewBox="0 0 48 48" aria-hidden="true">
                                        <rect x="6" y="8" width="36" height="25" rx="3" fill="#22527A"></rect>
                                        <rect x="9" y="11" width="30" height="19" rx="1.5" fill="#9ed3ff"></rect>
                                        <path d="M17 41h14M24 33v8" stroke="#22527A" stroke-width="3" stroke-linecap="round"></path>
                                    </svg>
                                </span>
                                <span class="gxt">
                                    <b>PC con MadgeTech 4</b>
                                    <small>Software de análisis</small>
                                </span>
                            </button>
                        </div>
                    </div>

                    <!-- Grupo 4: Comunicación y nube -->
                    <div class="gx-g gx-g--cloud">
                        <span class="gx-gt gx-gt--net">Comunicación y nube</span>
                        <div class="gx-subgrid-4">
                            <button type="button" class="gx-n gxn-rfc" data-n="rfc" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/09/rfc1000_1.jpg" alt="RFC1000 Cloud Relay" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>RFC1000 Cloud Relay</b>
                                    <small>Centraliza los datos</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--e" aria-hidden="true"><em>Ethernet</em></span>

                            <button type="button" class="gx-n gxn-rt" data-n="rt" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/16/irt5300l-5t1d.jpg" alt="Router 4G IRT5300L" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>Router 4G IRT5300L</b>
                                    <small>Gateway IoT de 3onedata</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--w" aria-hidden="true"><em>Inalámbrico 4G</em></span>

                            <button type="button" class="gx-n gxn-cl" data-n="cl" aria-pressed="false">
                                <span class="gx-m">
                                    <svg viewBox="0 0 48 48" aria-hidden="true">
                                        <path d="M12 34a8 8 0 0 1-1-15.9A11 11 0 0 1 32 15a9 9 0 0 1 4 17.5V34z" fill="#2f5fd0"></path>
                                        <path d="M12 34a8 8 0 0 0 7.5 3H36a7 7 0 0 0 1-4.5H18z" fill="#e5383b"></path>
                                    </svg>
                                </span>
                                <span class="gxt">
                                    <b>Plataforma MadgeTech</b>
                                    <small>Alarmas y tendencias</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--w" aria-hidden="true"><em>Inalámbrico</em></span>

                            <button type="button" class="gx-n gxn-ph" data-n="ph" aria-pressed="false">
                                <span class="gx-m">
                                    <svg viewBox="0 0 48 48" aria-hidden="true">
                                        <rect x="13" y="4" width="22" height="40" rx="4" fill="#22527A"></rect>
                                        <rect x="16" y="9" width="16" height="26" rx="1.5" fill="#9ed3ff"></rect>
                                        <circle cx="24" cy="40" r="1.8" fill="#ffffff"></circle>
                                    </svg>
                                </span>
                                <span class="gxt">
                                    <b>Celular o tablet</b>
                                    <small>Supervisión remota</small>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="gx-leg">
                    <span><i class="gx-leg-bar gx-leg-bar--w" aria-hidden="true"></i>Inalámbrico</span>
                    <span><i class="gx-leg-bar gx-leg-bar--e" aria-hidden="true"></i>Ethernet</span>
                    <span><i class="gx-leg-bar gx-leg-bar--p" aria-hidden="true"></i>Análoga</span>
                    <span><i class="gx-leg-bar gx-leg-bar--s" aria-hidden="true"></i>Serial</span>
                </div>
            </div>

            <!-- Nota técnica complementaria sobre sensores de torque rotatorios -->
            <div class="gx-note">
                <strong>También en el tren:</strong> los sensores de torque rotatorios <a class="blue link-orange font-weight-bold" href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-torque-sensor-de-torque-rotatorio" target="_blank" rel="noopener noreferrer">FUTEK TRS y TRD</a> se colocan en motores y ejes de transmisión y miden el torque dinámico en tiempo real, para detectar cambios que indiquen desgaste o desajuste en los componentes de rotación.
            </div>

            <!-- Controles de recorrido usando chips de plantilla-marcas.css -->
            <div class="st-chips mt-4 mb-3">
                <button type="button" class="st-chip on" id="ioPlay">&#9654; Recorrer el flujo</button>
                <button type="button" class="st-chip" id="ioPrev">Anterior</button>
                <button type="button" class="st-chip" id="ioNext">Siguiente</button>
            </div>

            <!-- Paneles de detalle por nodo -->
            <div id="ioDet" aria-live="polite">
                <div class="gx-detail on" data-n="tc" role="region" aria-label="Termopares">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Sensores</span>
                        <h3>Termopares</h3>
                        <p>
                            Se conectan a los registradores de temperatura de MadgeTech para vigilar el sistema de frenado y recibir alertas cuando se sobrecalienta, lo que indica una posible falla. También monitorean el sistema de refrigeración del motor para mantenerlo en un rango de temperatura seguro.
                        </p>
                        <p class="gx-ex">Conexión: señal análoga (morado) hacia el RFTCTemp2000A.</p>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="rftc" role="region" aria-label="RFTCTemp2000A">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Registro inalámbrico</span>
                        <h3>RFTCTemp2000A</h3>
                        <p>
                            Registrador inalámbrico de temperatura con termopar de MadgeTech. Se instala en áreas críticas del tren, como motores y ejes, para monitorear la temperatura de forma continua y enviar los datos en tiempo real al RFC1000 Cloud Relay.
                        </p>
                        <p class="gx-ex">Conexión: análoga con el termopar (morado) e inalámbrica hacia el relay (cian).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/adquisicion-y-registro-de-datos-daq-registradores-registradores-inalambricos-temperatura-rftctemp2000a-mp" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/rftctemp2000a-mp.jpg" alt="RFTCTemp2000A" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>RFTCTemp2000A</strong>
                            <small>Registrador inalámbrico de temperatura con termopar</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="lcf" role="region" aria-label="Celdas de carga FUTEK">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Sensores</span>
                        <h3>Celdas de carga FUTEK</h3>
                        <p>
                            Las celdas de carga FUTEK, como las familias LLB o LCF, se instalan en los ejes o en puntos estratégicos de los vagones para medir el peso y la distribución de la carga en tiempo real.
                        </p>
                        <p class="gx-ex">Conexión: se suman en la caja sumadora IAC200.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <div class="gx-mini-grid">
                            <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-pancake" target="_blank" rel="noopener noreferrer">
                                <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LCF456.jpg" alt="Serie LCF" width="150" height="96" onerror="this.setAttribute('data-miss','1')">
                                <strong>Serie LCF</strong>
                                <small>Celda de carga de tipo pancake</small>
                                <span class="gx-mini-cta">Comprar &rarr;</span>
                            </a>
                            <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-tipo-boton" target="_blank" rel="noopener noreferrer">
                                <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LLB250.jpg" alt="Serie LLB" width="150" height="96" onerror="this.setAttribute('data-miss','1')">
                                <strong>Serie LLB</strong>
                                <small>Celda de carga de tipo botón</small>
                                <span class="gx-mini-cta">Comprar &rarr;</span>
                            </a>
                        </div>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="iac" role="region" aria-label="IAC200">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Acondicionamiento</span>
                        <h3>IAC200</h3>
                        <p>
                            Las celdas se conectan a una caja sumadora con salida de voltaje IAC200, que entrega una sola señal para que el RFVolt2000A de MadgeTech la monitoree y registre, con una visión clara de la carga y su distribución para optimizar la operación y la seguridad.
                        </p>
                        <p class="gx-ex">Conexión: señal análoga (morado) hacia el RFVolt2000A.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/FSH02126_p_10162.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/FSH02126.jpg" alt="IAC200" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>IAC200</strong>
                            <small>Caja sumadora con salida de voltaje</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="rfv" role="region" aria-label="RFVolt2000A">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Registro inalámbrico</span>
                        <h3>RFVolt2000A</h3>
                        <p>
                            Registrador de voltaje inalámbrico de dos vías con pantalla LCD de MadgeTech. Monitorea y registra la señal de la caja sumadora y la envía al RFC1000 Cloud Relay.
                        </p>
                        <p class="gx-ex">Conexión: análoga con la caja sumadora (morado) e inalámbrica hacia el relay (cian).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/adquisicion-y-registro-de-datos-daq-registradores-registradores-inalambricos-voltaje-rfvolt2000a-15v" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/09/rfvolt2000a.jpg" alt="RFVolt2000A" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>RFVolt2000A</strong>
                            <small>Registrador de voltaje inalámbrico de dos vías con LCD</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="sh" role="region" aria-label="Shock300">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Registrador USB</span>
                        <h3>Shock300</h3>
                        <p>
                            Registrador de datos de impacto triaxial con tres rangos de aceleración integrados, que se instala en áreas críticas del tren, como motores y ejes, para monitorear las vibraciones. En el diagrama se conecta por USB a una computadora con el software MadgeTech 4.
                        </p>
                        <p class="gx-ex">Conexión: serial por USB (verde) hacia la PC.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/Shock300_p_26250.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/Shock300.jpg" alt="Shock300" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>Shock300</strong>
                            <small>Registrador de impacto triaxial con tres rangos de aceleración</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="pc" role="region" aria-label="PC con MadgeTech 4">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Estación local</span>
                        <h3>PC con MadgeTech 4</h3>
                        <p>
                            El software MadgeTech 4 permite visualizar y analizar los datos: configurar alarmas, analizar tendencias históricas y observar gráficos en tiempo real, y configurar alertas visuales y sonoras y notificaciones por correo electrónico.
                        </p>
                        <p class="gx-ex">Conexión: serial por USB (verde) con el Shock300.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Software relacionado</p>
                        <a class="gx-mini-prod" href="../../madgetech-4-standard">
                            <strong>MadgeTech 4 Standard</strong>
                            <small>Software de gráficas, análisis histórico y configuración de alarmas</small>
                            <span class="gx-mini-cta">Conocer software &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="rfc" role="region" aria-label="RFC1000 Cloud Relay">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Adquisición de datos</span>
                        <h3>RFC1000 Cloud Relay</h3>
                        <p>
                            Módulo de adquisición de datos que centraliza la información y permite el envío a través de Ethernet. Conecta sensores de radiofrecuencia de las series RFOT y RF2000A para transmitir los datos en tiempo real a la nube.
                        </p>
                        <p class="gx-ex">Conexión: inalámbrica con los registradores (cian) y Ethernet hacia el router (azul).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/RFC1000_p_4446.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/09/rfc1000_1.jpg" alt="RFC1000" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>RFC1000</strong>
                            <small>Transceptor inalámbrico para las series RFOT y RF2000A</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="rt" role="region" aria-label="Router 4G IRT5300L">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Gateway</span>
                        <h3>Router 4G IRT5300L</h3>
                        <p>
                            El Gateway IoT IRT5300L-5T2D-2P12_36 de 3onedata actúa como un enrutador 4G avanzado y da una conexión continua a internet. Por él, el RFC Cloud Relay transmite y recibe los datos de los sensores en tiempo real hacia y desde la nube.
                        </p>
                        <p class="gx-ex">Conexión: Ethernet (azul) con el relay e inalámbrica 4G hacia la nube (cian).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/IRT5300L-5T2D-2P1236_p_36757.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/16/irt5300l-5t1d.jpg" alt="IRT5300L-5T2D-2P12_36" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>IRT5300L-5T2D-2P12_36</strong>
                            <small>Router 4G industrial de 3onedata</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="cl" role="region" aria-label="Plataforma MadgeTech">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Nube</span>
                        <h3>Plataforma MadgeTech</h3>
                        <p>
                            La plataforma MadgeTech procesa y visualiza los datos. Los operadores configuran alarmas, analizan tendencias históricas y observan gráficos en tiempo real, para responder mejor ante problemas potenciales.
                        </p>
                        <p class="gx-ex">Conexión: inalámbrica (cian).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Plataforma relacionada</p>
                        <a class="gx-mini-prod" href="../../madgetech-cloud-services">
                            <strong>MadgeTech Cloud Services</strong>
                            <small>Supervisión remota continua, tendencias históricas y notificaciones</small>
                            <span class="gx-mini-cta">Conocer plataforma &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail" data-n="ph" role="region" aria-label="Celular o tablet">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Usuario</span>
                        <h3>Celular o tablet</h3>
                        <p>
                            Los datos son accesibles en dispositivos móviles o en cualquier dispositivo con acceso a internet, para responder rápido a las alertas y supervisar de forma remota, sin importar dónde se encuentre el personal.
                        </p>
                        <p class="gx-ex">Si hay una anomalía, el sistema envía notificaciones y activa señales visuales y sonoras.</p>
                    </div>
                </div>
            </div>

            <!-- Simulador de Temperatura de Frenos -->
            <div class="gx-sim">
                <div>
                    <h3>Simulador de temperatura de frenos</h3>
                    <p>
                        Mueve el control para simular la lectura del termopar en el sistema de frenado. El umbral de 120 &deg;C es solo un ejemplo: en tu proyecto lo defines tú en MadgeTech 4.
                    </p>
                    <div class="mb-2">
                        <span class="gx-val" id="gxV">45 &deg;C</span>
                        <span class="gx-st" id="gxS">Normal</span>
                    </div>
                    <input type="range" id="gxR" min="20" max="200" step="1" value="45" aria-label="Temperatura simulada del freno en grados Celsius">
                    <div class="st-chips gx-sim-chips">
                        <button type="button" class="st-chip on" id="gxOk">Condición normal</button>
                        <button type="button" class="st-chip" id="gxBad">Simular sobrecalentamiento</button>
                    </div>
                    <div class="gx-toast" id="gxT" role="alert">
                        Alarma: MadgeTech 4 activa señales visuales y sonoras y envía una notificación por correo al personal de mantenimiento.
                    </div>
                </div>

                <div class="gx-chart">
                    <svg viewBox="0 0 400 150" preserveAspectRatio="none" aria-label="Gráfica de temperatura simulada del freno">
                        <rect x="0" y="0" width="400" height="150" fill="#ffffff"></rect>
                        <rect id="gxBand" x="0" y="0" width="400" height="0" fill="#ffe3e3"></rect>
                        <polyline id="gxLine" fill="none" stroke="#1f78c1" stroke-width="2.5" points=""></polyline>
                    </svg>
                    <small>Vista de MadgeTech: lectura simulada, zona de alarma sombreada arriba de 120 &deg;C.</small>
                </div>
            </div>

            <!-- Píldoras de Variables y Conectividad -->
            <div class="d-flex flex-wrap justify-content-center mt-4 st-sec-badges">
                <span class="st-case-sector st-sec-pill">Temperatura en Frenos y Motor</span>
                <span class="st-case-sector st-sec-pill">Impacto y Vibración Triaxial</span>
                <span class="st-case-sector st-sec-pill">Peso y Distribución por Vagón</span>
                <span class="st-case-sector st-sec-pill">Torque Rotatorio Dinámico</span>
                <span class="st-case-sector st-sec-pill">Telemetría Celular 4G a Nube</span>
            </div>
        </section>

        <!-- Proceso Paso a Paso (Variante A: 5 tarjetas con número flotante) -->
        <section class="container py-4 mb-5" id="como-funciona">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">PROCESO PASO A PASO</h2>
            <p class="st-sub">
                Flujo operativo desde la adquisición de variables críticas a bordo del tren hasta la atención inmediata de alertas.
            </p>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">1</div>
                        <h5 class="mt-3 st-step-title">Recolección de datos</h5>
                        <p class="mb-0 text-muted st-step-text">
                            Los sensores de vibración y temperatura <a href="https://tienda.logicbus.com.mx/adquisicion-y-registro-de-datos-daq-registradores-registradores-inalambricos-temperatura-rftctemp2000a-mp" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">RFTCTemp2000A</a> y <a href="https://tienda.logicbus.com.mx/Shock300_p_26250.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">Shock300</a> recopilan datos de los componentes críticos del tren en tiempo real.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">2</div>
                        <h5 class="mt-3 st-step-title">Centralización de datos</h5>
                        <p class="mb-0 text-muted st-step-text">
                            Los datos se envían al <a href="https://tienda.logicbus.com.mx/RFC1000_p_4446.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">RFC1000 Cloud Relay</a>, que centraliza la información y permite enviarla a través de Ethernet.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">3</div>
                        <h5 class="mt-3 st-step-title">Transmisión a la nube</h5>
                        <p class="mb-0 text-muted st-step-text">
                            El Gateway IoT <a href="https://tienda.logicbus.com.mx/IRT5300L-5T2D-2P1236_p_36757.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">IRT5300L-5T2D-2P12_36</a> convierte los datos en información digital y los envía a la nube para su análisis.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">4</div>
                        <h5 class="mt-3 st-step-title">Visualización y alerta</h5>
                        <p class="mb-0 text-muted st-step-text">
                            El software <a href="../../madgetech-4-standard" class="blue link-orange font-weight-bold">MadgeTech 4</a> procesa y visualiza los datos. Los operadores monitorean gráficos e indicadores y configuran alarmas para identificar rápidamente cualquier anomalía.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">5</div>
                        <h5 class="mt-3 st-step-title">Acciones ante anomalías</h5>
                        <p class="mb-0 text-muted st-step-text">
                            Si se detectan condiciones anormales, el sistema de alarmas de MadgeTech 4 envía notificaciones y activa señales visuales y sonoras para alertar al personal de mantenimiento y reducir riesgos operativos.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Ventajas del Sistema -->
        <section class="container mb-5" id="ventajas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">VENTAJAS DEL SISTEMA</h2>
            <p class="st-sub">
                Impacto directo en seguridad ferroviaria, disponibilidad de flota y planeación de mantenimiento basada en condición.
            </p>

            <div class="st-cases-grid">
                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Seguridad operativa</span>
                    </div>
                    <h4>Prevención de fallos y mayor seguridad</h4>
                    <p>
                        Detecta problemas temprano, reduciendo el riesgo de accidentes y aumentando la seguridad.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Vida útil de activos</span>
                    </div>
                    <h4>Optimización de costos y eficiencia</h4>
                    <p>
                        Minimiza los costos de mantenimiento y extiende la vida útil de los componentes, evitando reparaciones innecesarias.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Continuidad de flota</span>
                    </div>
                    <h4>Reducción de inactividad</h4>
                    <p>
                        Anticipa fallos y programa mantenimientos en momentos oportunos, maximizando la disponibilidad operativa.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Supervisión 4G / Cloud</span>
                    </div>
                    <h4>Monitoreo en tiempo real desde cualquier ubicación</h4>
                    <p>
                        Permite responder rápido a alertas y supervisar remotamente desde dispositivos conectados.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Analítica histórica</span>
                    </div>
                    <h4>Decisiones basadas en datos</h4>
                    <p>
                        Facilita decisiones informadas al analizar tendencias y datos históricos.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Respuesta inmediata</span>
                    </div>
                    <h4>Alertas proactivas configurables</h4>
                    <p>
                        Envía alertas inmediatas para reaccionar rápido ante desviaciones y proteger los equipos.
                    </p>
                </div>
            </div>
        </section>

        <!-- Equipos Recomendados (Grilla 3x3) -->
        <section class="container mb-5" id="equipos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">EQUIPOS RECOMENDADOS</h2>
            <p class="st-sub">
                Registradores inalámbricos, sensores de carga y torque, concentrador RF y enrutador celular industrial para monitoreo ferroviario.
            </p>

            <div class="products-grid">
                <article class="product-card">
                    <span class="area-badge">MadgeTech</span>
                    <div class="product-img-box">
                        <span>RFTCTemp2000A</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/rftctemp2000a-mp.jpg" alt="Registrador inalámbrico MadgeTech RFTCTemp2000A" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Termopar</span>
                        <span class="tag-badge">Inalámbrico RF</span>
                    </div>
                    <h3>RFTCTemp2000A</h3>
                    <p>
                        Registrador inalámbrico de temperatura con entrada de termopar y pantalla digital para sistemas de frenado y motores.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/adquisicion-y-registro-de-datos-daq-registradores-registradores-inalambricos-temperatura-rftctemp2000a-mp" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">MadgeTech</span>
                    <div class="product-img-box">
                        <span>Shock300</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/Shock300.jpg" alt="Registrador de impacto triaxial MadgeTech Shock300" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Impacto Triaxial</span>
                        <span class="tag-badge">3 Rangos Accel.</span>
                    </div>
                    <h3>Shock300</h3>
                    <p>
                        Registrador de datos de impacto y vibración triaxial con tres rangos de aceleración integrados y descarga USB.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/Shock300_p_26250.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>Serie LLB</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LLB250.jpg" alt="Celda de carga tipo botón FUTEK Serie LLB" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Tipo Botón</span>
                        <span class="tag-badge">Perfil Compacto</span>
                    </div>
                    <h3>Serie LLB</h3>
                    <p>
                        Celda de carga subminiatura y tipo botón para medición de cargas de compresión y distribución de peso en espacios reducidos.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-tipo-boton" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>Serie LCF</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/LCF456.jpg" alt="Celda de carga tipo pancake FUTEK Serie LCF" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Tipo Pancake</span>
                        <span class="tag-badge">Alta Capacidad</span>
                    </div>
                    <h3>Serie LCF</h3>
                    <p>
                        Celda de carga universal tipo pancake de alta capacidad y resistencia a la fatiga para ejes y vagones ferroviarios.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-pancake" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">MadgeTech</span>
                    <div class="product-img-box">
                        <span>RFVolt2000A</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/09/rfvolt2000a.jpg" alt="Registrador inalámbrico de voltaje MadgeTech RFVolt2000A" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Voltaje DC</span>
                        <span class="tag-badge">LCD 2 Vías</span>
                    </div>
                    <h3>RFVolt2000A</h3>
                    <p>
                        Registrador de voltaje inalámbrico de dos vías con pantalla LCD para capturar y transmitir la señal acondicionada de carga.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/adquisicion-y-registro-de-datos-daq-registradores-registradores-inalambricos-voltaje-rfvolt2000a-15v" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>Serie TRS</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/TRS300.jpg" alt="Sensor de torque rotatorio FUTEK Serie TRS" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Torque Eje a Eje</span>
                        <span class="tag-badge">Con Encoder</span>
                    </div>
                    <h3>Serie TRS</h3>
                    <p>
                        Sensor de torque rotatorio sin contacto eje a eje con codificador angular para diagnóstico dinámico en motores y transmisiones.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-torque-sensor-de-torque-rotatorio" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>Serie TRD</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/categorias/sensors/TRD305.jpg" alt="Sensor de torque rotatorio FUTEK Serie TRD" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Sin Contacto</span>
                        <span class="tag-badge">Alta Velocidad</span>
                    </div>
                    <h3>Serie TRD</h3>
                    <p>
                        Sensor de torque rotatorio bidireccional sin contacto con codificador integrado para detección temprana de desgaste mecánico.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-torque-sensor-de-torque-rotatorio" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">MadgeTech</span>
                    <div class="product-img-box">
                        <span>RFC1000</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/09/rfc1000_1.jpg" alt="Transceptor inalámbrico MadgeTech RFC1000" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Transceptor RF</span>
                        <span class="tag-badge">Series RF2000A</span>
                    </div>
                    <h3>RFC1000</h3>
                    <p>
                        Transceptor y concentrador inalámbrico para enlazar múltiples registradores de las series RFOT y RF2000A hacia red o nube.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/RFC1000_p_4446.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">3onedata</span>
                    <div class="product-img-box">
                        <span>IRT5300L-5T2D-2P12_36</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/16/irt5300l-5t1d.jpg" alt="Router 4G industrial 3onedata IRT5300L" width="240" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Router 4G LTE</span>
                        <span class="tag-badge">Grado Ferroviario</span>
                    </div>
                    <h3>IRT5300L-5T2D-2P12_36</h3>
                    <p>
                        Gateway IoT y enrutador celular 4G industrial de 3onedata para transmisión continua de telemetría desde trenes en movimiento.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/IRT5300L-5T2D-2P1236_p_36757.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>
            </div>
        </section>

        <!-- Marcas Recomendadas -->
        <section class="container mb-5" id="marcas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">MARCAS RECOMENDADAS</h2>
            <p class="st-sub">
                Fabricantes líderes en sensórica de fuerza/torque y registro inalámbrico industrial respaldados por Logicbus.
            </p>

            <div class="row justify-content-center">
                <div class="col-sm-6 col-md-5 col-lg-4 mb-4">
                    <article class="product-card h-100 text-center">
                        <div class="product-img-box">
                            <span>FUTEK</span>
                            <img loading="lazy" src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/futek.webp" alt="FUTEK" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                        </div>
                        <h3>FUTEK</h3>
                        <p>
                            Celdas de carga tipo botón y pancake, cajas sumadoras y sensores de torque rotatorio sin contacto de alta precisión.
                        </p>
                        <a href="../../futek" class="btn-circle btn-full mt-auto">Ver marca FUTEK</a>
                    </article>
                </div>

                <div class="col-sm-6 col-md-5 col-lg-4 mb-4">
                    <article class="product-card h-100 text-center">
                        <div class="product-img-box">
                            <span>MadgeTech</span>
                            <img loading="lazy" src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/madgetech.webp" alt="MadgeTech" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                        </div>
                        <h3>MadgeTech</h3>
                        <p>
                            Registradores inalámbricos de temperatura y voltaje, dataloggers de impacto triaxial y plataforma de monitoreo con alarmas.
                        </p>
                        <a href="../../madgetech" class="btn-circle btn-full mt-auto">Ver marca MadgeTech</a>
                    </article>
                </div>
            </div>
        </section>

        <!-- Artículos Relacionados -->
        <section class="container mb-5" id="articulos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">ARTÍCULOS RELACIONADOS</h2>
            <p class="st-sub">
                Casos de aplicación y notas técnicas sobre automatización y telemetría ferroviaria en nuestro blog.
            </p>

            <div class="products-grid">
                <article class="product-card">
                    <span class="area-badge">Blog Técnico</span>
                    <div class="product-img-box cover">
                        <span>Mantenimiento predictivo ferroviario</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2024/11/Mantenimiento-Predictivo-y-Monitoreo-en-Tiempo-Real-en-la-Industria-Ferroviaria.png" alt="Mantenimiento predictivo y monitoreo en tiempo real en la industria ferroviaria" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>Mantenimiento predictivo y monitoreo en tiempo real en la industria ferroviaria</h3>
                    <p>
                        Estrategias de instrumentación a bordo para anticipar fallos mecánicos y térmicos en trenes de carga y pasajeros.
                    </p>
                    <a href="https://www.logicbus.com.mx/blog/mantenimiento-predictivo-y-monitoreo-en-tiempo-real-en-la-industria-ferroviaria/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Leer artículo</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Blog Técnico</span>
                    <div class="product-img-box cover">
                        <span>Saneamiento ferroviario de alta velocidad</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2022/11/bbnn-16.png" alt="Sistema de saneamiento ferroviario de alta velocidad" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>Sistema de saneamiento ferroviario de alta velocidad</h3>
                    <p>
                        Arquitectura de automatización y control robusto para subsistemas auxiliares en trenes de alta velocidad.
                    </p>
                    <a href="https://www.logicbus.com.mx/blog/sistema-de-saneamiento-ferroviario-de-alta-velocidad-2/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Leer artículo</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Blog Técnico</span>
                    <div class="product-img-box cover">
                        <span>Control ferroviario con PLC Fatek</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2021/01/image3.png" alt="Sistema de saneamiento ferroviario de alta velocidad con Fatek" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>Sistema de saneamiento ferroviario de alta velocidad con Fatek</h3>
                    <p>
                        Implementación de controladores lógicos programables compactos resistentes a vibraciones en aplicaciones ferroviarias.
                    </p>
                    <a href="https://www.logicbus.com.mx/blog/sistema-ferroviario-velocidad-fatek-plc/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Leer artículo</a>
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
                            <span>1. ¿Qué es el mantenimiento predictivo en el sector ferroviario?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse1" class="collapse show" aria-labelledby="heading1" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Es el monitoreo en tiempo real de componentes críticos del tren, como motores, ejes y frenos, para identificar problemas antes de que se conviertan en fallos críticos, optimizando los costos de mantenimiento y reduciendo el tiempo de inactividad.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading2">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse2" role="button" aria-expanded="false" aria-controls="collapse2">
                            <span>2. ¿Qué sensores se instalan en el tren?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse2" class="collapse" aria-labelledby="heading2" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Registradores de temperatura con termopar RFTCTemp2000A, registradores de impacto y vibración Shock300, celdas de carga FUTEK LLB o LCF para peso y distribución de carga, y sensores de torque rotatorios FUTEK TRS y TRD.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading3">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse3" role="button" aria-expanded="false" aria-controls="collapse3">
                            <span>3. ¿Cómo se detecta un sobrecalentamiento en los frenos?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse3" class="collapse" aria-labelledby="heading3" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Con registradores de temperatura basados en termopares de MadgeTech en el sistema de frenado. Si hay sobrecalentamiento, el sistema envía alertas, ya que puede indicar una posible falla.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading4">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse4" role="button" aria-expanded="false" aria-controls="collapse4">
                            <span>4. ¿Cómo se mide el peso y la distribución de la carga?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse4" class="collapse" aria-labelledby="heading4" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Con celdas de carga FUTEK de las familias LLB o LCF instaladas en los ejes o en puntos estratégicos de los vagones, conectadas a una caja sumadora IAC200 y al registrador de voltaje inalámbrico RFVolt2000A.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading5">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse5" role="button" aria-expanded="false" aria-controls="collapse5">
                            <span>5. ¿Cómo llegan los datos a la nube?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse5" class="collapse" aria-labelledby="heading5" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Los sensores envían los datos al RFC1000 Cloud Relay, que los centraliza. Después, el router 4G industrial IRT5300L-5T2D-2P12_36 los transmite a la nube, donde se visualizan en MadgeTech.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading6">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse6" role="button" aria-expanded="false" aria-controls="collapse6">
                            <span>6. ¿Cómo me avisa el sistema de una anomalía?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse6" class="collapse" aria-labelledby="heading6" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            El software MadgeTech 4 permite configurar alertas visuales y sonoras, y notificaciones por correo electrónico, para que el personal de mantenimiento reaccione rápido sin importar dónde se encuentre.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading7">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse7" role="button" aria-expanded="false" aria-controls="collapse7">
                            <span>7. ¿Puedo ver los datos desde mi celular?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse7" class="collapse" aria-labelledby="heading7" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Sí. Los datos están disponibles en dispositivos móviles o en cualquier dispositivo con acceso a internet.
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Sección Final de Contacto (Formulario Odoo) -->
    <section class="section-blue text-center py-5 mt-5 st-contact-section" id="contacto">
        <div class="container mb-5">
            <h2 class="title text-white mb-3 text-uppercase">¿Necesitas ayuda con tu proyecto ferroviario?</h2>
            <p class="paragraph text-white text-max-800 mx-auto st-contact-lead">
                Cuéntanos las variables críticas a monitorear en tus locomotoras o vagones (temperatura, vibración, peso o torque), la cantidad de puntos de medición y tus requerimientos de conectividad 4G, y nuestros ingenieros te ayudarán a configurar la solución adecuada.
            </p>
            <div class="d-flex justify-content-center flex-wrap mt-4 gap-15">
                <a href="#equipos" class="btn-pill-solid">Ver equipos recomendados</a>
                <a href="https://api.whatsapp.com/send?phone=525554316718&amp;text=Hola%20Logicbus,%20me%20gustar%C3%ADa%20cotizar%20un%20sistema%20de%20mantenimiento%20predictivo%20ferroviario" target="_blank" rel="noopener noreferrer" class="btn-pill-outline">Cotizar por WhatsApp</a>
            </div>
        </div>
        <div class="container">
            <div class="card shadow-lg border-0 st-contact-card">
                <iframe loading="lazy" title="Atención a clientes Logicbus - Cotizar Mantenimiento Predictivo Ferroviario" src="https://tienda.logicbus.mx/atencion-a-clientes" allowfullscreen class="st-contact-iframe"></iframe>
            </div>
        </div>
    </section>

    <!-- Footer y Scripts Globales -->
    <?php echo isset($google_analytics) ? $google_analytics : ''; ?>
    <?php echo isset($var_headers) ? $var_headers : ''; ?>
    <?php if (file_exists("../../libreria/footer.view.php")) require("../../libreria/footer.view.php"); ?>

    <?php echo isset($jquery_js) ? $jquery_js : '<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>'; ?>
    <?php echo isset($popper_js) ? $popper_js : ''; ?>
    <?php echo isset($bootstrap_js) ? $bootstrap_js : '<script src="../../libreria/bootstrap/dist/js/bootstrap.bundle.min.js"></script>'; ?>
    <?php echo isset($own_file_js) ? $own_file_js : ''; ?>
    <?php echo isset($flickity_js) ? $flickity_js : ''; ?>

    <!-- Interactividad del diagrama ferroviario y simulador de temperatura de frenos -->
    <script>
        (function () {
            'use strict';

            var wrap = document.getElementById('gxW');
            if (!wrap) {
                return;
            }

            var order = ['tc', 'rftc', 'lcf', 'iac', 'rfv', 'sh', 'pc', 'rfc', 'rt', 'cl', 'ph'];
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

            /* Simulador de temperatura en sistema de frenado (umbral de ejemplo: > 120 °C) */
            var baseTemp = 45;
            var historyVals = [];
            var MAX_POINTS = 40;
            var THRESHOLD = 120;
            var Y_MIN = 0;
            var Y_MAX = 200;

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
                elBand.setAttribute('y', '0');
                elBand.setAttribute('height', mapY(THRESHOLD).toFixed(1));
            }

            function syncPresetButtons(temp) {
                var isOver = temp > THRESHOLD;
                if (btnOk) {
                    btnOk.classList.toggle('on', !isOver);
                }
                if (btnBad) {
                    btnBad.classList.toggle('on', isOver);
                }
            }

            function renderTemp(temp) {
                var isAlarm = temp > THRESHOLD;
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
                    elState.textContent = isAlarm ? 'Alarma' : 'Normal';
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
                    baseTemp = parseFloat(elRange.value) || 45;
                    syncPresetButtons(baseTemp);
                    renderTemp(baseTemp);
                });
            }

            if (btnOk) {
                btnOk.addEventListener('click', function () {
                    baseTemp = 45;
                    if (elRange) {
                        elRange.value = '45';
                    }
                    syncPresetButtons(baseTemp);
                    renderTemp(baseTemp);
                });
            }

            if (btnBad) {
                btnBad.addEventListener('click', function () {
                    baseTemp = 150;
                    if (elRange) {
                        elRange.value = '150';
                    }
                    syncPresetButtons(baseTemp);
                    renderTemp(baseTemp);
                });
            }

            setInterval(function () {
                if (document.hidden) {
                    return;
                }
                var jitter = Math.round(baseTemp + (Math.random() - 0.5) * 4);
                renderTemp(jitter);
            }, 1400);

            selectNode('tc');
            syncPresetButtons(baseTemp);
            renderTemp(baseTemp);
        })();
    </script>

    <?php echo isset($var_footer) ? $var_footer : ''; ?>
</body>
</html>