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
    <title>Llenado automático de botellas y líquidos por peso | Logicbus</title>
    <meta name="description" content="Control de llenado de botellas y líquidos por peso con celdas de carga FUTEK serie LSM, controlador IDC305, pantalla IPM650, amplificador IAA105 y PLC. Reduce desperdicio y sobrellenado.">
    <meta name="keywords" content="llenado automatico de botellas por peso, llenado de liquidos por peso, celdas de carga FUTEK, serie LSM, LSM300, controlador digital IDC305, pantalla de panel IPM650, amplificador analogico IAA105, dosificacion gravimetrica, pesaje industrial en linea, control de llenado con PLC, Logicbus">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.logicbus.com.mx/aplicaciones-en-la-industria/llenado-automatico-de-botellas">

    <!-- Open Graph / Social -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Llenado automático de botellas y líquidos por peso | Logicbus">
    <meta property="og:description" content="Control de llenado de botellas y líquidos por peso con celdas de carga FUTEK serie LSM, controlador IDC305, amplificador IAA y PLC. Reduce desperdicio y sobrellenado.">
    <meta property="og:url" content="https://www.logicbus.com.mx/aplicaciones-en-la-industria/llenado-automatico-de-botellas">
    <meta property="og:locale" content="es_MX">
    <meta property="og:image" content="https://tienda.logicbus.com.mx/assets/images/36/FSH03978.jpg">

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
                "name": "Llenado automático de botellas y líquidos",
                "item": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/llenado-automatico-de-botellas"
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "HowTo",
        "name": "Cómo funciona el llenado automático de botellas por peso",
        "step": [
            {
                "@type": "HowToStep",
                "position": 1,
                "name": "Montaje de la celda de carga",
                "text": "Una celda de carga de la serie LSM se instala debajo de la plataforma que sostiene el contenedor en proceso de llenado."
            },
            {
                "@type": "HowToStep",
                "position": 2,
                "name": "Medición del peso",
                "text": "A medida que el contenedor se llena, el sensor LSM mide el peso del fluido dispensado."
            },
            {
                "@type": "HowToStep",
                "position": 3,
                "name": "Procesamiento de la señal",
                "text": "La señal de peso se envía a un controlador digital IDC305 (señal SPI), a una pantalla digital IPM650 (señal analógica amplificada) o a un amplificador analógico de la serie IAA. Estos dispositivos convierten la señal para que la lea un PLC o microcontrolador compatible."
            },
            {
                "@type": "HowToStep",
                "position": 4,
                "name": "Control de llenado",
                "text": "El PLC o microcontrolador interpreta la señal y detiene el dispensador cuando se ha alcanzado el peso exacto."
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
                "name": "¿Por qué conviene llenar botellas por peso y no por volumen?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "El peso físico es la variable más confiable frente a masa, densidad, nivel o volumen. Al pesar cada botella el sistema prácticamente cuenta moléculas, y el peso no cambia con la densidad, la temperatura, la viscosidad o la aireación del líquido. El llenado volumétrico puede dar inconsistencias de peso por las condiciones del material."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué celda de carga se recomienda para llenado de botellas?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Las celdas de carga de alta precisión de la serie LSM de FUTEK, diseñadas para aplicaciones de llenado automatizado, como la LSM300."
                }
            },
            {
                "@type": "Question",
                "name": "¿Cómo se instala la celda de carga?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Se monta debajo de la plataforma que sostiene el contenedor durante el llenado. Mide el peso del fluido dispensado a medida que el contenedor se llena."
                }
            },
            {
                "@type": "Question",
                "name": "¿Cómo se conecta la celda con el PLC?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "La señal pasa por un controlador digital IDC305 (SPI), una pantalla de panel IPM650 (analógica amplificada) o un amplificador de la serie IAA, que convierten la señal para que la lea un PLC o microcontrolador compatible."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué salidas digitales ofrece la versión OEM?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "FUTEK ofrece soluciones OEM de la serie LSM con salidas de señal I2C, RS232 y UART."
                }
            },
            {
                "@type": "Question",
                "name": "¿Sirve también para dosificar componentes químicos o farmacéuticos?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Sí. Se usa para monitorear la tasa de dosificación de cada componente y mantener una proporción química exacta, con baja no linealidad, alta repetibilidad y protección contra sobrecargas."
                }
            },
            {
                "@type": "Question",
                "name": "¿Cuánto puedo ahorrar evitando el sobrellenado?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "En bebidas, reducir el exceso de llenado en solo un gramo o mililitro por botella puede representar ahorros de miles de dólares al año por línea de producción. Usa la calculadora de esta página con los datos de tu línea."
                }
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "Llenado automático de botellas y líquidos",
        "description": "Celdas de carga FUTEK de la serie LSM para controlar el llenado de botellas y la dosificación por peso.",
        "mainEntityOfPage": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/llenado-automatico-de-botellas",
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

    <!-- Estilos exclusivos del diagrama SVG interactivo de llenado por peso, simulador y calculadora de ahorro -->
    <style>
        .gx-wrap {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 4px 22px rgba(20, 40, 60, 0.1);
            padding: 20px;
        }
        .gx-canvas {
            position: relative;
            aspect-ratio: 1000 / 960;
            width: 100%;
        }
        .gx-svg {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
        }
        .gx-g,
        .gx-proc-grid {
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
            transition: opacity 0.25s ease;
        }
        .gx-svg path.sig,
        .gx-svg circle.sig {
            opacity: 0.25;
            transition: opacity 0.25s ease;
        }
        .rt-idc .r-idc,
        .rt-iaa .r-iaa,
        .rt-ipm .r-ipm {
            opacity: 1 !important;
        }
        .gx-svg path.flow,
        .gx-svg circle.flow {
            opacity: 0.18;
        }
        .gx-run .flow {
            opacity: 1 !important;
        }
        .gx-svg path.ctl {
            opacity: 0.35;
        }
        .gx-svg circle.ctl {
            opacity: 0;
        }
        .gx-done .ctl {
            opacity: 1 !important;
        }
        .gx-d {
            fill: #ffffff;
            stroke: rgba(0, 0, 0, 0.25);
            stroke-width: 1;
        }
        .gx-d.sig {
            fill: #fff6d8;
        }
        .gx-d.ctl {
            fill: #fff1dc;
        }
        .gx-d.flow {
            fill: #e7f6fd;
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
            min-width: 132px;
            text-align: center;
            background: rgba(255, 255, 255, 0.98);
            border: 2px solid #dfe8f1;
            border-radius: 16px;
            padding: 8px 8px;
            box-shadow: 0 3px 12px rgba(20, 40, 60, 0.12);
            transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
            z-index: 2;
        }
        .gxn-disp { --x: 50; --y: 11; }
        .gxn-bot  { --x: 50; --y: 31; }
        .gxn-lsm  { --x: 50; --y: 50; }
        .gxn-iaa  { --x: 20; --y: 72.5; }
        .gxn-idc  { --x: 50; --y: 72.5; }
        .gxn-ipm  { --x: 80; --y: 72.5; }
        .gxn-plc  { --x: 50; --y: 88.5; }
        .gx-n:hover {
            transform: translate(-50%, -50%) scale(1.04);
            border-color: #9fb8cf;
        }
        .gx-n:focus-visible {
            outline: 3px solid var(--lb-primary, #22527A);
            outline-offset: 2px;
        }
        .rt-idc .gxn-idc,
        .rt-ipm .gxn-ipm,
        .rt-iaa .gxn-iaa {
            border-color: #f5b81c;
        }
        .gx-n.on {
            border-color: var(--lb-accent, #ff7e00);
            box-shadow: 0 6px 22px rgba(255, 126, 0, 0.35);
        }
        .gx-run .gxn-lsm {
            border-color: var(--lb-accent, #ff7e00);
        }
        .gx-done .gxn-plc {
            border-color: var(--lb-accent, #ff7e00);
            animation: gxBlink 0.9s infinite;
        }
        @keyframes gxBlink {
            50% {
                box-shadow: 0 0 0 10px rgba(255, 126, 0, 0.22);
            }
        }
        .gx-m {
            display: flex;
            align-items: center;
            justify-content: center;
            height: 52px;
            position: relative;
        }
        .gx-m img {
            max-width: 100%;
            max-height: 52px;
            object-fit: contain;
        }
        .gx-m img[data-miss] {
            display: none;
        }
        .gx-m svg {
            width: 48px;
            height: 48px;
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
        .gx-leg-bar--liq {
            background: #2fa7e0;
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
        .gx-sim-lbl {
            display: block;
            font-size: 0.8rem;
            font-weight: 800;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: #6b7c8d;
            margin-top: 8px;
        }
        .gx-rts {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin: 8px 0 12px;
        }
        .gx-rt-opt {
            position: relative;
            border: 2px solid #cfdbe6;
            background: #ffffff;
            border-radius: 999px;
            padding: 5px 14px;
            cursor: pointer;
            font-weight: 700;
            color: var(--lb-primary, #22527A);
            font-size: 0.85rem;
            margin-bottom: 0;
            transition: background-color 0.15s ease, color 0.15s ease, border-color 0.15s ease;
        }
        .gx-rt-opt input {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }
        .gx-rt-opt.on {
            background: var(--lb-primary, #22527A);
            color: #ffffff;
            border-color: var(--lb-primary, #22527A);
        }
        .gx-sim input[type="range"] {
            width: 100%;
            accent-color: var(--lb-accent, #ff7e00);
            cursor: pointer;
            margin-top: 6px;
        }
        .gx-sim-chips {
            justify-content: flex-start;
            margin-top: 12px;
            margin-bottom: 0;
        }
        .gx-val {
            font-size: 2rem;
            font-weight: 800;
            color: var(--lb-primary, #22527A);
        }
        .gx-st {
            display: inline-block;
            font-size: 0.8rem;
            font-weight: 800;
            padding: 4px 12px;
            border-radius: 999px;
            background: #e2ecf5;
            color: var(--lb-primary, #22527A);
            margin-left: 8px;
            vertical-align: middle;
        }
        .gx-st.run {
            background: #fff3d6;
            color: #945d00;
        }
        .gx-st.ok {
            background: #d8f5e3;
            color: #126b3a;
        }
        .bt-bar {
            height: 12px;
            background: #dbe5ee;
            border-radius: 6px;
            overflow: hidden;
            margin: 10px 0 8px;
        }
        .bt-bar-svg {
            display: block;
            width: 100%;
            height: 100%;
        }
        .bt-bar-svg rect {
            transition: width 0.08s linear;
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
            background: #e3f6e8;
            border-left: 5px solid #1fb866;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 0.88rem;
            color: #0f5a30;
            font-weight: 600;
        }
        .gx-toast.on {
            display: block;
        }
        .gx-calc {
            margin-top: 22px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 2px 14px rgba(20, 40, 60, 0.1);
            padding: 22px;
            display: grid;
            grid-template-columns: 1.3fr 1fr;
            gap: 22px;
            border-top: 4px solid var(--lb-accent, #ff7e00);
        }
        .gx-calc h3 {
            font-size: 1.15rem;
            font-weight: 800;
            color: var(--lb-primary, #22527A);
            margin: 0 0 4px;
        }
        .gx-calc p {
            color: #42505e;
            font-size: 0.9rem;
            margin: 0 0 12px;
        }
        .gx-calc-fields {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 12px;
        }
        .gx-calc label {
            display: block;
            font-size: 0.76rem;
            font-weight: 800;
            color: #6b7c8d;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            margin-bottom: 0;
        }
        .gx-calc input[type="number"] {
            display: block;
            width: 100%;
            margin-top: 4px;
            border: 2px solid #d5dfe8;
            border-radius: 10px;
            padding: 8px 10px;
            font-size: 0.98rem;
            color: var(--lb-primary, #22527A);
            font-weight: 600;
        }
        .gx-calc input[type="number"]:focus {
            outline: none;
            border-color: var(--lb-accent, #ff7e00);
        }
        .gx-calc-res {
            background: #f1f6fb;
            border-radius: 14px;
            padding: 18px;
            text-align: center;
            align-self: center;
        }
        .gx-calc-res strong {
            display: block;
            font-size: 2rem;
            font-weight: 800;
            color: var(--lb-accent, #ff7e00);
            line-height: 1.1;
        }
        .gx-calc-res span {
            display: block;
            color: #42505e;
            font-size: 0.85rem;
            margin-top: 6px;
        }
        .gx-calc-res .gx-calc-sub {
            font-size: 0.78rem;
            color: #7b8fa2;
        }

        /* Laptops compactas e iPad en horizontal (992px a 1199px) */
        @media (min-width: 992px) and (max-width: 1199.98px) {
            .gx-n {
                width: 18.5%;
                min-width: 124px;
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

        /* Tablets verticales (iPad Mini / iPad Air: 576px a 991.98px) y Móviles (< 576px) */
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
            .gx-g--fill {
                background: #f3f7fb;
                border: 2px solid #d6e2ed;
            }
            .gx-g--proc {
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
                background: #c76a00;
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
                flex: 0 0 64px;
                height: 52px;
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
            .gx-proc-grid {
                display: grid;
                grid-template-columns: repeat(3, minmax(0, 1fr));
                gap: 12px;
                width: 100%;
            }
            .gx-proc-grid .gx-n {
                max-width: none;
                flex-direction: column;
                text-align: center;
                gap: 6px;
                padding: 12px 8px;
            }
            .gx-proc-grid .gx-m {
                flex: none;
                width: 100%;
                height: 50px;
            }
            .gx-proc-grid .gx-n b {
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
            .gx-cn--b {
                background: repeating-linear-gradient(180deg, #2fa7e0 0 8px, #a9dbf2 8px 14px);
                animation: gxVertFlow 1s linear infinite;
            }
            .gx-cn--g {
                background: repeating-linear-gradient(180deg, #9aa7b4 0 4px, transparent 4px 10px);
            }
            .gx-cn--y {
                background: repeating-linear-gradient(180deg, #f5b81c 0 8px, #fde79c 8px 14px);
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
                font-size: 0.74rem;
                font-weight: 700;
                color: #42505e;
                white-space: nowrap;
            }
            .gx-jp {
                display: inline-block;
                margin-top: 12px;
                font-size: 0.78rem;
                font-weight: 700;
                padding: 5px 14px;
                border-radius: 999px;
                background: #ffe7cc;
                color: #a04d00;
                text-align: center;
            }
            .gx-done .gx-jp--o {
                background: #d8f5e3;
                color: #126b3a;
            }
            .gx-sim,
            .gx-calc {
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
            .gx-proc-grid {
                grid-template-columns: 1fr;
                gap: 10px;
            }
            .gx-proc-grid .gx-n {
                flex-direction: row;
                text-align: left;
                gap: 12px;
                padding: 10px 14px;
            }
            .gx-proc-grid .gx-m {
                flex: 0 0 64px;
                width: 64px;
            }
            .gx-detail {
                padding: 18px 16px;
            }
            .gx-sim,
            .gx-calc {
                padding: 16px 14px;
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
            <li class="breadcrumb-item active" aria-current="page">Llenado automático de botellas y líquidos</li>
        </ol>
    </nav>

    <!-- Banner Hero -->
    <section class="banner-container mb-5 st-banner">
        <div class="st-banner-inner">
            <span class="st-eyebrow">APLICACIONES EN LA INDUSTRIA &middot; ALIMENTOS, BEBIDAS, FARMACÉUTICA Y QUÍMICA</span>
            <h1 class="st-banner-title">Llenado automático de botellas y líquidos</h1>
            <p class="st-banner-sub">
                Garantiza que cada botella o bolsa cumpla con el peso exacto. Con celdas de carga de alta precisión reduces el desperdicio, cumples normativas y estándares de calidad, y ahorras miles de dólares al año por línea de producción.
            </p>
            <div class="d-flex flex-wrap gap-15">
                <a href="#diagrama" class="btn-pill-solid">Ver cómo funciona</a>
                <a href="#contacto" class="btn-pill-outline">Cotizar mi proyecto</a>
            </div>
        </div>
    </section>

    <main>
        <!-- Diagrama Interactivo, Simulador de Llenado y Calculadora de Ahorro -->
        <section class="container mb-5" id="diagrama">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">ASÍ SE CONTROLA EL LLENADO POR PESO</h2>
            <p class="st-sub">
                Toca cualquier equipo para ver qué hace, o inicia el simulador para ver el llenado en acción.
            </p>

            <div class="gx-wrap rt-idc" id="gxW">
                <div class="gx-canvas" id="gxC">
                    <svg class="gx-svg" viewBox="0 0 1000 960" preserveAspectRatio="none" aria-hidden="true">
                        <!-- Zona 1: Llenado (y = 14 a 548) -->
                        <rect x="16" y="14" width="968" height="534" rx="22" fill="#f3f7fb" stroke="#d6e2ed" stroke-width="2"></rect>
                        <g transform="translate(30,26)">
                            <rect x="0" y="0" width="154" height="26" rx="13" fill="#22527A"></rect>
                            <text x="77" y="17" text-anchor="middle" class="gx-zw">ZONA DE LLENADO</text>
                        </g>

                        <!-- Zona 2: Procesamiento y Control (y = 598 a 914) -->
                        <rect x="16" y="598" width="968" height="316" rx="22" fill="#fff8ea" stroke="#f0d9a8" stroke-width="2" stroke-dasharray="8 8"></rect>
                        <g transform="translate(30,610)">
                            <rect x="0" y="0" width="222" height="24" rx="12" fill="#c76a00"></rect>
                            <text x="111" y="16" text-anchor="middle" class="gx-zw">PROCESAMIENTO Y CONTROL</text>
                        </g>

                        <!-- Rutas de flujo, señal y control -->
                        <g class="gx-lines" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path id="q0" class="flow gxfl" d="M500 105.6 L500 297.6" stroke="#2fa7e0" stroke-width="6"></path>
                            <path id="q1" class="mech gxmc" d="M500 297.6 L500 480" stroke="#9aa7b4" stroke-width="6" stroke-dasharray="2 11"></path>
                            <path id="q2" class="sig r-idc gxsg" d="M500 480 L500 696" stroke="#f5b81c" stroke-width="6"></path>
                            <path id="q3" class="sig r-iaa gxsg" d="M500 480 L500 574 L200 574 L200 696" stroke="#f5b81c" stroke-width="6"></path>
                            <path id="q4" class="sig r-ipm gxsg" d="M500 480 L500 574 L800 574 L800 696" stroke="#f5b81c" stroke-width="6"></path>
                            <path id="q5" class="sig r-idc gxsg" d="M500 696 L500 849.6" stroke="#f5b81c" stroke-width="6"></path>
                            <path id="q6" class="sig r-iaa gxsg" d="M200 696 L200 849.6 L500 849.6" stroke="#f5b81c" stroke-width="6"></path>
                            <path id="q7" class="sig r-ipm gxsg" d="M800 696 L800 849.6 L500 849.6" stroke="#f5b81c" stroke-width="6"></path>
                            <path id="q8" class="ctl gxct" d="M500 849.6 L500 940 L956 940 L956 105.6 L500 105.6" stroke="#f08a1c" stroke-width="6"></path>
                        </g>

                        <!-- Etiquetas posicionadas en corredores libres de tarjetas -->
                        <text x="484" y="206" class="gx-lb" fill="#1d7fb0" text-anchor="end">Líquido</text>
                        <text x="514" y="566" class="gx-lb" fill="#a4780a" text-anchor="start">Señal de peso</text>
                        <text x="514" y="776" class="gx-lb" fill="#a4780a" text-anchor="start">SPI</text>
                        <text x="305" y="838" class="gx-lb" fill="#a4780a" text-anchor="middle">Analógica</text>
                        <text x="695" y="838" class="gx-lb" fill="#a4780a" text-anchor="middle">Analógica</text>
                        <text x="735" y="932" class="gx-lb" fill="#b35f00" text-anchor="middle">Orden de paro</text>

                        <!-- Partículas animadas -->
                        <g class="gx-pk">
                            <circle r="6" class="gx-d flow" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0s"><mpath href="#q0"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d flow" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.8s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0.8s"><mpath href="#q0"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-idc" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0s"><mpath href="#q2"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-idc" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="1s"><mpath href="#q2"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-iaa" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0s"><mpath href="#q3"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-iaa" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.2s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="1.2s"><mpath href="#q3"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-ipm" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.4s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0.4s"><mpath href="#q4"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-ipm" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.5s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="1.5s"><mpath href="#q4"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-idc" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.5s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0.5s"><mpath href="#q5"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-iaa" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.3s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0.3s"><mpath href="#q6"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig r-ipm" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.9s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0.9s"><mpath href="#q7"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d ctl" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0s"><mpath href="#q8"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d ctl" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.3s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="1.3s"><mpath href="#q8"></mpath></animateMotion>
                            </circle>
                        </g>
                    </svg>

                    <!-- Bloque 1: Zona de Llenado -->
                    <div class="gx-g gx-g--fill">
                        <span class="gx-gt">Zona de llenado</span>
                        <button type="button" class="gx-n gxn-disp" data-n="disp" aria-pressed="false">
                            <span class="gx-m">
                                <svg viewBox="0 0 48 48" aria-hidden="true">
                                    <rect x="14" y="3" width="20" height="22" rx="6" fill="#bfe6f7" stroke="#2fa7e0" stroke-width="2"></rect>
                                    <rect x="21" y="25" width="6" height="8" fill="#6b7c8d"></rect>
                                    <path d="M24 36v5" stroke="#2fa7e0" stroke-width="3" stroke-linecap="round"></path>
                                    <circle cx="24" cy="45" r="1.8" fill="#2fa7e0"></circle>
                                </svg>
                            </span>
                            <span class="gxt">
                                <b>Dispensador</b>
                                <small>Llena el contenedor</small>
                            </span>
                        </button>

                        <span class="gx-cn gx-cn--b" aria-hidden="true"><em>Líquido</em></span>

                        <button type="button" class="gx-n gxn-bot" data-n="bot" aria-pressed="false">
                            <span class="gx-m">
                                <svg viewBox="0 0 48 48" aria-hidden="true">
                                    <defs>
                                        <clipPath id="gxbc">
                                            <path d="M20 4h8v6c0 3 5 5 5 11v21a3 3 0 0 1-3 3H18a3 3 0 0 1-3-3V21c0-6 5-8 5-11z"></path>
                                        </clipPath>
                                    </defs>
                                    <path d="M20 4h8v6c0 3 5 5 5 11v21a3 3 0 0 1-3 3H18a3 3 0 0 1-3-3V21c0-6 5-8 5-11z" fill="#eaf6fc"></path>
                                    <rect id="gxFill" x="10" y="45" width="30" height="0" fill="#2fa7e0" clip-path="url(#gxbc)"></rect>
                                    <path d="M20 4h8v6c0 3 5 5 5 11v21a3 3 0 0 1-3 3H18a3 3 0 0 1-3-3V21c0-6 5-8 5-11z" fill="none" stroke="#2fa7e0" stroke-width="2"></path>
                                </svg>
                            </span>
                            <span class="gxt">
                                <b>Botella y plataforma</b>
                                <small>Sobre el transportador</small>
                            </span>
                        </button>

                        <span class="gx-cn gx-cn--g" aria-hidden="true"><em>Carga mecánica</em></span>

                        <button type="button" class="gx-n gxn-lsm on" data-n="lsm" aria-pressed="true">
                            <span class="gx-m">
                                <img src="https://tienda.logicbus.com.mx/assets/images/36/FSH03978.jpg" alt="Celda de carga LSM300" width="52" height="52" onerror="this.setAttribute('data-miss','1')">
                                <span class="gx-lcd" id="gxLcd">0 g</span>
                            </span>
                            <span class="gxt">
                                <b>Celda de carga LSM300</b>
                                <small>Serie LSM para llenado</small>
                            </span>
                        </button>
                    </div>

                    <span class="gx-cn gx-cn--y" aria-hidden="true"><em>Señal de peso</em></span>

                    <!-- Bloque 2: Procesamiento y Control -->
                    <div class="gx-g gx-g--proc">
                        <span class="gx-gt gx-gt--amber">Procesamiento y control &middot; Elige una opción</span>

                        <div class="gx-proc-grid">
                            <button type="button" class="gx-n gxn-iaa" data-n="iaa" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/36/fsh04453.jpg" alt="Amplificador analógico IAA105" width="52" height="52" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>IAA105</b>
                                    <small>Amplificador analógico</small>
                                </span>
                            </button>

                            <button type="button" class="gx-n gxn-idc" data-n="idc" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/36/QSH01916.jpg" alt="Controlador digital IDC305" width="52" height="52" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>IDC305</b>
                                    <small>Controlador digital</small>
                                </span>
                            </button>

                            <button type="button" class="gx-n gxn-ipm" data-n="ipm" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/fsh03633.jpg" alt="Pantalla de panel IPM650" width="52" height="52" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>IPM650</b>
                                    <small>Pantalla de panel</small>
                                </span>
                            </button>
                        </div>

                        <span class="gx-cn gx-cn--y" aria-hidden="true"><em>SPI / Analógica</em></span>

                        <button type="button" class="gx-n gxn-plc" data-n="plc" aria-pressed="false">
                            <span class="gx-m">
                                <svg viewBox="0 0 48 48" aria-hidden="true">
                                    <rect x="5" y="14" width="38" height="22" rx="4" fill="#3a3f45"></rect>
                                    <rect x="9" y="18" width="7" height="14" fill="#6b7c8d"></rect>
                                    <rect x="18" y="18" width="7" height="14" fill="#6b7c8d"></rect>
                                    <rect x="27" y="18" width="7" height="14" fill="#6b7c8d"></rect>
                                    <circle cx="38" cy="22" r="1.8" fill="#7dffb2"></circle>
                                    <circle cx="38" cy="28" r="1.8" fill="#f5b81c"></circle>
                                </svg>
                            </span>
                            <span class="gxt">
                                <b>PLC o microcontrolador</b>
                                <small>Decide cuándo parar</small>
                            </span>
                        </button>

                        <span class="gx-jp gx-jp--o" aria-hidden="true">Orden de paro hacia el dispensador</span>
                    </div>
                </div>

                <div class="gx-leg">
                    <span><i class="gx-leg-bar gx-leg-bar--sig" aria-hidden="true"></i>Señal de la celda</span>
                    <span><i class="gx-leg-bar gx-leg-bar--ctl" aria-hidden="true"></i>Control del PLC</span>
                    <span><i class="gx-leg-bar gx-leg-bar--liq" aria-hidden="true"></i>Líquido</span>
                    <span><i class="gx-leg-bar gx-leg-bar--mech" aria-hidden="true"></i>Carga mecánica</span>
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
                <div class="gx-detail" data-n="bot" role="region" aria-label="Botella y plataforma">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 1</span>
                        <h3>Botella y plataforma</h3>
                        <p>
                            Una celda de carga se instala debajo de la plataforma que sostiene el contenedor en proceso de llenado, ya sea una botella o un envase en bolsa, sobre el transportador de la máquina llenadora.
                        </p>
                        <p class="gx-ex">La carga se transmite mecánicamente a la celda (gris).</p>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split on" data-n="lsm" role="region" aria-label="Celda de carga LSM300">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 2</span>
                        <h3>Celda de carga LSM300</h3>
                        <p>
                            A medida que el contenedor se llena, el sensor LSM mide el peso del fluido dispensado. Tiene baja no linealidad y no repetibilidad, deslizamiento mínimo y protección contra sobrecarga incorporada. FUTEK ofrece versiones OEM con salidas de señal I2C, RS232 y UART.
                        </p>
                        <p class="gx-ex">El deslizamiento mínimo evita que el peso de la plataforma y del contenedor afecte la precisión.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-montaje-lateral-lsm300" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/FSH03978.jpg" alt="LSM300" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>LSM300</strong>
                            <small>Celda de carga serie LSM para llenado</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="idc" role="region" aria-label="IDC305">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 3 &middot; Opción SPI / USB / Analógica</span>
                        <h3>IDC305</h3>
                        <p>
                            Controlador digital con salida SPI, USB y analógica. Recibe la señal de la celda y la convierte para que el PLC o el microcontrolador la lea mediante señal SPI.
                        </p>
                        <p class="gx-ex">Señal hacia el PLC: SPI (digital).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/QSH01916_p_37882.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/QSH01916.jpg" alt="IDC305" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>IDC305</strong>
                            <small>Controlador digital con salida SPI, USB y analógica</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="ipm" role="region" aria-label="IPM650">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 3 &middot; Opción Indicador de Panel</span>
                        <h3>IPM650</h3>
                        <p>
                            Pantalla de montaje en panel con salida analógica amplificada. Muestra el peso en la máquina y entrega la señal al PLC o al microcontrolador.
                        </p>
                        <p class="gx-ex">Señal hacia el PLC: analógica amplificada.</p>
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

                <div class="gx-detail gx-detail--split" data-n="iaa" role="region" aria-label="IAA105">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 3 &middot; Opción Amplificador en Línea</span>
                        <h3>IAA105</h3>
                        <p>
                            Amplificador de voltaje analógico configurable digitalmente de la serie IAA. Acondiciona la señal de la celda para que sea leída por un PLC o microcontrolador compatible.
                        </p>
                        <p class="gx-ex">Señal hacia el PLC: analógica.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/FSH04453_p_36735.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/fsh04453.jpg" alt="IAA105" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>IAA105</strong>
                            <small>Amplificador de voltaje analógico configurable digitalmente</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail" data-n="plc" role="region" aria-label="PLC o microcontrolador">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Control</span>
                        <h3>PLC o microcontrolador</h3>
                        <p>
                            El PLC o microcontrolador interpreta la señal de peso y detiene el dispensador cuando se alcanza el peso exacto.
                        </p>
                        <p class="gx-ex">Cualquier PLC o microcontrolador compatible con la señal elegida.</p>
                    </div>
                </div>

                <div class="gx-detail" data-n="disp" role="region" aria-label="Dispensador">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 4</span>
                        <h3>Dispensador</h3>
                        <p>
                            El dispensador llena el contenedor. Cuando el PLC recibe el peso exacto, detiene el flujo para evitar el sobrellenado y el desperdicio.
                        </p>
                        <p class="gx-ex">Recibe la orden de paro del PLC (naranja).</p>
                    </div>
                </div>
            </div>

            <!-- Simulador de Llenado -->
            <div class="gx-sim">
                <div>
                    <h3>Simulador de llenado</h3>
                    <p>
                        Elige el peso objetivo y cómo procesar la señal, y presiona Iniciar. Verás cómo sube el peso y cómo el PLC detiene el dispensador al llegar al valor exacto.
                    </p>
                    <span class="gx-sim-lbl">Procesar la señal con</span>
                    <div class="gx-rts">
                        <label class="gx-rt-opt on">
                            <input type="radio" name="rt" value="idc" checked>
                            <span>IDC305 (SPI)</span>
                        </label>
                        <label class="gx-rt-opt">
                            <input type="radio" name="rt" value="ipm">
                            <span>IPM650</span>
                        </label>
                        <label class="gx-rt-opt">
                            <input type="radio" name="rt" value="iaa">
                            <span>IAA105</span>
                        </label>
                    </div>
                    <span class="gx-sim-lbl">Peso objetivo: <strong id="btT">500 g</strong></span>
                    <input type="range" id="btR" min="100" max="1000" step="50" value="500" aria-label="Peso objetivo en gramos">
                    <div class="st-chips gx-sim-chips">
                        <button type="button" class="st-chip on" id="btGo">Iniciar llenado</button>
                        <button type="button" class="st-chip" id="btRs">Reiniciar</button>
                    </div>
                    <div class="gx-toast" id="gxT" role="status">
                        Peso exacto alcanzado: el PLC detuvo el dispensador. Sin sobrellenado ni desperdicio.
                    </div>
                </div>

                <div>
                    <div>
                        <span class="gx-val" id="btW">0 g</span>
                        <span class="gx-st" id="btS">En espera</span>
                    </div>
                    <div class="bt-bar">
                        <svg class="bt-bar-svg" viewBox="0 0 100 6" preserveAspectRatio="none" aria-hidden="true">
                            <rect id="btB" x="0" y="0" width="0" height="6" fill="#ff7e00"></rect>
                        </svg>
                    </div>
                    <div class="gx-chart">
                        <svg viewBox="0 0 400 150" preserveAspectRatio="none" aria-label="Gráfica de peso contra tiempo">
                            <rect x="0" y="0" width="400" height="150" fill="#ffffff"></rect>
                            <line id="btL" x1="0" x2="400" y1="30" y2="30" stroke="#f08a1c" stroke-width="2" stroke-dasharray="6 5"></line>
                            <polyline id="btP" fill="none" stroke="#1f78c1" stroke-width="2.5" points=""></polyline>
                        </svg>
                        <small>Peso medido por la celda contra el tiempo. La línea punteada es el peso objetivo.</small>
                    </div>
                </div>
            </div>

            <!-- Calculadora de Ahorro Anual -->
            <div class="gx-calc">
                <div>
                    <h3>Calcula cuánto puedes ahorrar</h3>
                    <p>
                        Ejemplo editable: ajusta los datos de tu línea y verás el ahorro anual estimado al reducir el exceso de llenado.
                    </p>
                    <div class="gx-calc-fields">
                        <div>
                            <label for="cA">Botellas por minuto</label>
                            <input id="cA" type="number" min="1" value="60">
                        </div>
                        <div>
                            <label for="cB">Horas por día</label>
                            <input id="cB" type="number" min="1" max="24" value="16">
                        </div>
                        <div>
                            <label for="cC">Días al año</label>
                            <input id="cC" type="number" min="1" max="365" value="300">
                        </div>
                        <div>
                            <label for="cD">Exceso por botella (g)</label>
                            <input id="cD" type="number" min="0" step="0.1" value="1">
                        </div>
                        <div>
                            <label for="cE">Costo del producto (USD por kg)</label>
                            <input id="cE" type="number" min="0" step="0.01" value="0.5">
                        </div>
                    </div>
                </div>

                <div class="gx-calc-res">
                    <strong id="cR">$8,640</strong>
                    <span>USD de ahorro anual estimado por línea</span>
                    <span id="cU" class="gx-calc-sub">17,280,000 botellas al año</span>
                </div>
            </div>

            <!-- Píldoras de Integración y Capacidades -->
            <div class="d-flex flex-wrap justify-content-center mt-4 st-sec-badges">
                <span class="st-case-sector st-sec-pill">Celdas FUTEK Serie LSM</span>
                <span class="st-case-sector st-sec-pill">Salidas SPI, USB y Analógica</span>
                <span class="st-case-sector st-sec-pill">Opciones OEM: I2C, RS232 y UART</span>
                <span class="st-case-sector st-sec-pill">Deslizamiento Mínimo (Creep)</span>
                <span class="st-case-sector st-sec-pill">Protección Contra Sobrecarga</span>
            </div>
        </section>

        <!-- ¿Por qué pesar y no medir volumen? (Tabla Comparativa plantilla-marcas.css) -->
        <section class="container mb-5" id="comparativa">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">¿POR QUÉ PESAR Y NO MEDIR VOLUMEN?</h2>
            <p class="st-sub">
                Al pesar cada botella, el sistema de control en esencia cuenta moléculas.
            </p>

            <div class="st-compare-wrap">
                <table class="st-compare">
                    <thead>
                        <tr>
                            <th>Criterio en línea de llenado</th>
                            <th>Llenado por peso (Celda FUTEK LSM)</th>
                            <th>Llenado volumétrico tradicional</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><strong>Variable controlada</strong></td>
                            <td>El peso físico es la variable más confiable frente a masa, densidad, nivel o volumen.</td>
                            <td>Controla el flujo únicamente en función del volumen estimado.</td>
                        </tr>
                        <tr>
                            <td><strong>Condiciones del líquido</strong></td>
                            <td>No se ve afectado por la densidad del líquido, su temperatura, viscosidad o aireación.</td>
                            <td>Otros métodos de verificación pueden verse influidos por temperatura, viscosidad o aireación.</td>
                        </tr>
                        <tr>
                            <td><strong>Consistencia de envasado</strong></td>
                            <td>Precisión independiente del material y de sus características fisicoquímicas.</td>
                            <td>Puede generar inconsistencias de peso neto por las condiciones cambiantes del material.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <!-- ¿Cómo funciona? (Variante A: 4 tarjetas con número flotante) -->
        <section class="container py-4 mb-5" id="como-funciona">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">¿CÓMO FUNCIONA?</h2>
            <p class="st-sub">
                Cuatro etapas sincronizadas desde la medición gravimétrica bajo la plataforma hasta el corte exacto del dispensador.
            </p>

            <div class="row">
                <div class="col-md-6 col-lg-3 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">1</div>
                        <h5 class="mt-3 st-step-title">Montaje de la celda de carga</h5>
                        <p class="mb-0 text-muted st-step-text">
                            Una celda de carga de la serie <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-montaje-lateral-lsm300" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">LSM</a> se instala debajo de la plataforma que sostiene el contenedor en proceso de llenado.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">2</div>
                        <h5 class="mt-3 st-step-title">Medición del peso</h5>
                        <p class="mb-0 text-muted st-step-text">
                            A medida que el contenedor se llena, el sensor LSM mide de forma continua el peso del fluido dispensado.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">3</div>
                        <h5 class="mt-3 st-step-title">Procesamiento de la señal</h5>
                        <p class="mb-0 text-muted st-step-text">
                            La señal pasa por un controlador <a href="https://tienda.logicbus.com.mx/QSH01916_p_37882.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">IDC305</a> (SPI), una pantalla <a href="https://tienda.logicbus.com.mx/FSH03633_p_6809.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">IPM650</a> o un amplificador <a href="https://tienda.logicbus.com.mx/FSH04453_p_36735.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">IAA105</a> para entregarla al PLC.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-3 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">4</div>
                        <h5 class="mt-3 st-step-title">Control de llenado</h5>
                        <p class="mb-0 text-muted st-step-text">
                            El PLC o microcontrolador interpreta la señal acondicionada y detiene el dispensador cuando se alcanza el peso exacto.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Ventajas de la Serie LSM -->
        <section class="container mb-5" id="ventajas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">VENTAJAS DE LA SERIE LSM</h2>
            <p class="st-sub">
                Características metrológicas y de integración diseñadas para líneas automáticas de envasado y dosificación.
            </p>

            <div class="st-cases-grid">
                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Precisión cíclica</span>
                    </div>
                    <h4>Baja no linealidad y alta repetibilidad</h4>
                    <p>
                        Lecturas consistentes en cada ciclo de llenado para máquinas automáticas de alta velocidad.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Estabilidad bajo carga</span>
                    </div>
                    <h4>Deslizamiento mínimo</h4>
                    <p>
                        El peso muerto de la plataforma y del contenedor casi no afecta la precisión de la medición a lo largo del turno.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Seguridad mecánica</span>
                    </div>
                    <h4>Protección contra sobrecarga</h4>
                    <p>
                        Tope mecánico incorporado para resguardar el elemento sensor frente a impactos o accidentes imprevistos en línea.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Integración directa</span>
                    </div>
                    <h4>Soluciones OEM</h4>
                    <p>
                        Opciones con salidas digitales I2C, RS232 y UART para integrarla fácilmente en cualquier arquitectura de automatización.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Formulación exacta</span>
                    </div>
                    <h4>Dosificación química y farmacéutica</h4>
                    <p>
                        Monitorea la tasa de dosificación de cada componente para conservar proporciones químicas exactas y calidad uniforme.
                    </p>
                </div>
            </div>
        </section>

        <!-- Equipos Recomendados (Grilla de 4 columnas) -->
        <section class="container mb-5" id="equipos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">EQUIPOS RECOMENDADOS</h2>
            <p class="st-sub">
                Celda de carga de montaje lateral e instrumentación FUTEK para acondicionamiento digital, visual o analógico.
            </p>

            <div class="products-grid products-grid--4">
                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>IDC305</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/QSH01916.jpg" alt="Controlador digital FUTEK IDC305" width="220" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">SPI / USB</span>
                        <span class="tag-badge">Analógica</span>
                    </div>
                    <h3>IDC305</h3>
                    <p>
                        Controlador digital en línea con salida SPI, USB y analógica para integración directa con PLC o microcontroladores.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/QSH01916_p_37882.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>IPM650</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/fsh03633.jpg" alt="Pantalla de panel FUTEK IPM650" width="220" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Montaje en Panel</span>
                        <span class="tag-badge">Salida Amplificada</span>
                    </div>
                    <h3>IPM650</h3>
                    <p>
                        Pantalla digital de montaje en panel que muestra el peso en sitio y entrega salida analógica amplificada o USB.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/FSH03633_p_6809.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>IAA105</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/fsh04453.jpg" alt="Amplificador analógico FUTEK IAA105" width="220" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Voltaje Analógico</span>
                        <span class="tag-badge">Riel DIN</span>
                    </div>
                    <h3>IAA105</h3>
                    <p>
                        Amplificador de voltaje analógico configurable digitalmente para puentes extensométricos y celdas de carga.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/FSH04453_p_36735.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FUTEK</span>
                    <div class="product-img-box">
                        <span>LSM300</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/36/FSH03978.jpg" alt="Celda de carga FUTEK LSM300" width="220" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Montaje Lateral</span>
                        <span class="tag-badge">Protección Sobrecarga</span>
                    </div>
                    <h3>LSM300</h3>
                    <p>
                        Celda de carga tipo viga de alta precisión serie LSM con deslizamiento mínimo para plataformas de llenado y pesaje.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/sensores-y-transductores-sensores-celdas-de-carga-futek-montaje-lateral-lsm300" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>
            </div>
        </section>

        <!-- Marcas Recomendadas -->
        <section class="container mb-5" id="marcas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">MARCAS RECOMENDADAS</h2>
            <p class="st-sub">
                Instrumentación estadounidense de alta precisión para medición de fuerza, peso y torque distribuida por Logicbus.
            </p>

            <div class="row justify-content-center">
                <div class="col-sm-8 col-md-6 col-lg-4">
                    <article class="product-card h-100 text-center">
                        <div class="product-img-box">
                            <span>FUTEK</span>
                            <img loading="lazy" src="../images/nuestras_marcas/webp/futek.webp" alt="FUTEK" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                        </div>
                        <h3>FUTEK</h3>
                        <p>
                            Especialista en celdas de carga miniatura y de plataforma, sensores de torque, amplificadores e indicadores digitales para automatización y OEM.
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
                Lectura técnica complementaria en el blog de ingeniería de Logicbus.
            </p>

            <div class="row justify-content-center">
                <div class="col-sm-10 col-md-6 col-lg-4">
                    <article class="product-card h-100">
                        <span class="area-badge">Blog Técnico</span>
                        <div class="product-img-box cover">
                            <span>Celdas de carga en el control de procesos</span>
                            <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2024/01/CELDAS-DE-CARGA-EN-EL-CONTROL-DE-PROCESOS.png" alt="Celdas de carga en el control de procesos" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                        </div>
                        <h3>Celdas de carga en el control de procesos</h3>
                        <p>
                            Conoce cómo seleccionar e integrar celdas de carga en líneas automatizadas de pesaje, dosificación e inspección de calidad.
                        </p>
                        <a href="https://www.logicbus.com.mx/blog/celdas-de-carga-en-el-control-de-procesos/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Leer artículo</a>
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
                            <span>1. ¿Por qué conviene llenar botellas por peso y no por volumen?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse1" class="collapse show" aria-labelledby="heading1" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            El peso físico es la variable más confiable frente a masa, densidad, nivel o volumen. Al pesar cada botella el sistema prácticamente cuenta moléculas, y el peso no cambia con la densidad, la temperatura, la viscosidad o la aireación del líquido. El llenado volumétrico puede dar inconsistencias de peso por las condiciones del material.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading2">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse2" role="button" aria-expanded="false" aria-controls="collapse2">
                            <span>2. ¿Qué celda de carga se recomienda para llenado de botellas?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse2" class="collapse" aria-labelledby="heading2" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Las celdas de carga de alta precisión de la serie LSM de FUTEK, diseñadas para aplicaciones de llenado automatizado, como la LSM300.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading3">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse3" role="button" aria-expanded="false" aria-controls="collapse3">
                            <span>3. ¿Cómo se instala la celda de carga?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse3" class="collapse" aria-labelledby="heading3" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Se monta debajo de la plataforma que sostiene el contenedor durante el llenado. Mide el peso del fluido dispensado a medida que el contenedor se llena.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading4">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse4" role="button" aria-expanded="false" aria-controls="collapse4">
                            <span>4. ¿Cómo se conecta la celda con el PLC?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse4" class="collapse" aria-labelledby="heading4" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            La señal pasa por un controlador digital IDC305 (SPI), una pantalla de panel IPM650 (analógica amplificada) o un amplificador de la serie IAA, que convierten la señal para que la lea un PLC o microcontrolador compatible.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading5">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse5" role="button" aria-expanded="false" aria-controls="collapse5">
                            <span>5. ¿Qué salidas digitales ofrece la versión OEM?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse5" class="collapse" aria-labelledby="heading5" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            FUTEK ofrece soluciones OEM de la serie LSM con salidas de señal I2C, RS232 y UART.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading6">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse6" role="button" aria-expanded="false" aria-controls="collapse6">
                            <span>6. ¿Sirve también para dosificar componentes químicos o farmacéuticos?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse6" class="collapse" aria-labelledby="heading6" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Sí. Se usa para monitorear la tasa de dosificación de cada componente y mantener una proporción química exacta, con baja no linealidad, alta repetibilidad y protección contra sobrecargas.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading7">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse7" role="button" aria-expanded="false" aria-controls="collapse7">
                            <span>7. ¿Cuánto puedo ahorrar evitando el sobrellenado?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse7" class="collapse" aria-labelledby="heading7" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            En bebidas, reducir el exceso de llenado en solo un gramo o mililitro por botella puede representar ahorros de miles de dólares al año por línea de producción. Usa la calculadora de esta página con los datos de tu línea.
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
                Cuéntanos tu aplicación de llenado o dosificación, el rango de peso a medir, la velocidad de tu línea y el espacio disponible, y nuestros ingenieros te recomiendan el modelo FUTEK adecuado.
            </p>
            <div class="d-flex justify-content-center flex-wrap mt-4 gap-15">
                <a href="#equipos" class="btn-pill-solid">Ver equipos recomendados</a>
                <a href="https://api.whatsapp.com/send?phone=525554316718&amp;text=Hola%20Logicbus,%20me%20gustar%C3%ADa%20cotizar%20celdas%20de%20carga%20FUTEK%20para%20llenado%20autom%C3%A1tico%20de%20botellas%20y%20l%C3%ADquidos" target="_blank" rel="noopener noreferrer" class="btn-pill-outline">Cotizar por WhatsApp</a>
            </div>
        </div>
        <div class="container">
            <div class="card shadow-lg border-0 st-contact-card">
                <iframe loading="lazy" title="Atención a clientes Logicbus - Cotizar Celdas de Carga FUTEK para Llenado" src="https://tienda.logicbus.mx/atencion-a-clientes" allowfullscreen class="st-contact-iframe"></iframe>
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

    <!-- Interactividad del diagrama de llenado por peso, simulador y calculadora de ahorro -->
    <script>
        (function () {
            'use strict';

            var wrap = document.getElementById('gxW');
            if (!wrap) {
                return;
            }

            var order = ['bot', 'lsm', 'idc', 'ipm', 'iaa', 'plc', 'disp'];
            var cur = 1;
            var tourTimer = null;

            var nodes = Array.prototype.slice.call(document.querySelectorAll('.gx-n'));
            var details = Array.prototype.slice.call(document.querySelectorAll('#ioDet .gx-detail'));
            var radios = Array.prototype.slice.call(document.querySelectorAll('input[name="rt"]'));
            var btnPlay = document.getElementById('ioPlay');
            var btnPrev = document.getElementById('ioPrev');
            var btnNext = document.getElementById('ioNext');

            function setSignalRoute(rtVal) {
                wrap.classList.remove('rt-idc', 'rt-ipm', 'rt-iaa');
                wrap.classList.add('rt-' + rtVal);
                radios.forEach(function (radio) {
                    var isChecked = radio.value === rtVal;
                    radio.checked = isChecked;
                    if (radio.parentNode) {
                        radio.parentNode.classList.toggle('on', isChecked);
                    }
                });
            }

            function selectNode(id) {
                var idx = order.indexOf(id);
                if (idx !== -1) {
                    cur = idx;
                }
                if (id === 'idc' || id === 'ipm' || id === 'iaa') {
                    setSignalRoute(id);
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

            radios.forEach(function (radio) {
                radio.addEventListener('change', function () {
                    stopTour();
                    setSignalRoute(radio.value);
                    selectNode(radio.value);
                });
            });

            /* Simulador de llenado por peso */
            var targetWeight = 500;
            var currentWeight = 0;
            var isRunning = false;
            var simTimer = null;
            var weightPoints = [0];

            var elFill = document.getElementById('gxFill');
            var elLcd = document.getElementById('gxLcd');
            var elWeight = document.getElementById('btW');
            var elState = document.getElementById('btS');
            var elBar = document.getElementById('btB');
            var elTargetLine = document.getElementById('btL');
            var elPolyline = document.getElementById('btP');
            var elToast = document.getElementById('gxT');
            var elTargetText = document.getElementById('btT');
            var elRange = document.getElementById('btR');
            var btnGo = document.getElementById('btGo');
            var btnReset = document.getElementById('btRs');

            function mapWeightY(val) {
                return 140 - (val / (targetWeight * 1.15)) * 130;
            }

            function drawSim() {
                var ratio = Math.max(0, Math.min(1, currentWeight / targetWeight));
                var rounded = Math.round(currentWeight) + ' g';

                if (elFill) {
                    elFill.setAttribute('y', (45 - ratio * 38).toFixed(1));
                    elFill.setAttribute('height', (ratio * 38).toFixed(1));
                }
                if (elWeight) {
                    elWeight.textContent = rounded;
                }
                if (elLcd) {
                    elLcd.textContent = rounded;
                }
                if (elBar) {
                    elBar.setAttribute('width', (ratio * 100).toFixed(1));
                }
                if (elTargetLine) {
                    var targetY = mapWeightY(targetWeight).toFixed(1);
                    elTargetLine.setAttribute('y1', targetY);
                    elTargetLine.setAttribute('y2', targetY);
                }
                if (elPolyline) {
                    var span = Math.max(60, weightPoints.length - 1);
                    var polyPts = weightPoints.map(function (pt, idx) {
                        var xPos = (idx * (400 / span)).toFixed(1);
                        var yPos = mapWeightY(pt).toFixed(1);
                        return xPos + ',' + yPos;
                    }).join(' ');
                    elPolyline.setAttribute('points', polyPts);
                }
            }

            function resetSim() {
                if (simTimer) {
                    clearInterval(simTimer);
                    simTimer = null;
                }
                isRunning = false;
                currentWeight = 0;
                weightPoints = [0];
                wrap.classList.remove('gx-run', 'gx-done');
                if (elToast) {
                    elToast.classList.remove('on');
                }
                if (elState) {
                    elState.textContent = 'En espera';
                    elState.classList.remove('run', 'ok');
                }
                if (btnGo) {
                    btnGo.textContent = 'Iniciar llenado';
                }
                drawSim();
            }

            function finishSim() {
                if (simTimer) {
                    clearInterval(simTimer);
                    simTimer = null;
                }
                isRunning = false;
                currentWeight = targetWeight;
                wrap.classList.remove('gx-run');
                wrap.classList.add('gx-done');
                if (elToast) {
                    elToast.classList.add('on');
                }
                if (elState) {
                    elState.textContent = 'Completo';
                    elState.classList.remove('run');
                    elState.classList.add('ok');
                }
                if (btnGo) {
                    btnGo.textContent = 'Iniciar llenado';
                }
                drawSim();
            }

            if (btnGo) {
                btnGo.addEventListener('click', function () {
                    if (isRunning) {
                        return;
                    }
                    resetSim();
                    isRunning = true;
                    wrap.classList.add('gx-run');
                    if (elState) {
                        elState.textContent = 'Llenando';
                        elState.classList.add('run');
                    }
                    btnGo.textContent = 'Llenando...';
                    simTimer = setInterval(function () {
                        currentWeight += targetWeight / 110 + Math.random() * 0.6;
                        if (currentWeight >= targetWeight) {
                            weightPoints.push(targetWeight);
                            finishSim();
                        } else {
                            weightPoints.push(currentWeight);
                            drawSim();
                        }
                    }, 70);
                });
            }

            if (btnReset) {
                btnReset.addEventListener('click', resetSim);
            }

            if (elRange) {
                elRange.addEventListener('input', function () {
                    targetWeight = parseFloat(elRange.value) || 500;
                    if (elTargetText) {
                        elTargetText.textContent = targetWeight + ' g';
                    }
                    resetSim();
                });
            }

            /* Calculadora de ahorro anual por reducción de sobrellenado */
            var inputIds = ['cA', 'cB', 'cC', 'cD', 'cE'];
            var elSavings = document.getElementById('cR');
            var elBottles = document.getElementById('cU');

            function readPositive(id) {
                var el = document.getElementById(id);
                if (!el) {
                    return 0;
                }
                var num = parseFloat(el.value);
                return isNaN(num) || num < 0 ? 0 : num;
            }

            function calcSavings() {
                var perMin = readPositive('cA');
                var hoursDay = readPositive('cB');
                var daysYear = readPositive('cC');
                var overfillG = readPositive('cD');
                var costPerKg = readPositive('cE');

                var annualBottles = perMin * 60 * hoursDay * daysYear;
                var annualUsd = annualBottles * (overfillG / 1000) * costPerKg;

                if (elSavings) {
                    elSavings.textContent = '$' + Math.round(annualUsd).toLocaleString('en-US');
                }
                if (elBottles) {
                    elBottles.textContent = Math.round(annualBottles).toLocaleString('en-US') + ' botellas al año';
                }
            }

            inputIds.forEach(function (id) {
                var inputEl = document.getElementById(id);
                if (inputEl) {
                    inputEl.addEventListener('input', calcSavings);
                }
            });

            selectNode('lsm');
            resetSim();
            calcSavings();
        })();
    </script>

    <?php echo isset($var_footer) ? $var_footer : ''; ?>
</body>
</html>