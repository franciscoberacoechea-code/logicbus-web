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
    <title>Verificación de etiquetas transparentes y Farmacode en viales | Logicbus</title>
    <meta name="description" content="Detecta viales de vidrio transparentes y verifica el Farmacode a alta velocidad con sensores RSRC-1, SEBF1 y PLC FATEK. Rechazo automático antes del encartonado.">
    <meta name="keywords" content="verificacion de etiquetas transparentes, Farmacode en viales, deteccion de viales de vidrio, sensor para objetos transparentes, Tri-Tronics RSRC-1, reflector AR6151, sensor de contraste SEBF1, SmartEYE MARK II, PLC FATEK FBs-20MCR2-AC, empaquetado farmaceutico, rechazo automatico en linea, Logicbus">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="https://www.logicbus.com.mx/aplicaciones-en-la-industria/Verificacion-de-Etiquetas-Transparentes-y-Farmacode-en-Viales">

    <!-- Open Graph / Social -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Verificación de etiquetas transparentes y Farmacode en viales | Logicbus">
    <meta property="og:description" content="Detecta viales de vidrio transparentes y verifica el Farmacode a alta velocidad con sensores RSRC-1, SEBF1 y PLC FATEK. Rechazo automático antes del encartonado.">
    <meta property="og:url" content="https://www.logicbus.com.mx/aplicaciones-en-la-industria/Verificacion-de-Etiquetas-Transparentes-y-Farmacode-en-Viales">
    <meta property="og:locale" content="es_MX">
    <meta property="og:image" content="https://tienda.logicbus.com.mx/assets/images/226/RSRC-1.jpg">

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
                "name": "Verificación de etiquetas transparentes y Farmacode en viales",
                "item": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/Verificacion-de-Etiquetas-Transparentes-y-Farmacode-en-Viales"
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "HowTo",
        "name": "Cómo verificar etiquetas transparentes y Farmacode en viales",
        "step": [
            {
                "@type": "HowToStep",
                "position": 1,
                "name": "Detección de lo invisible",
                "text": "Mientras los viales de vidrio pasan por la banda, el sensor retrorreflectivo para objetos transparentes RSRC-1, junto con su reflector AR6151, detecta cada vial cuando interrumpe el haz de luz."
            },
            {
                "@type": "HowToStep",
                "position": 2,
                "name": "Verificación del código",
                "text": "Un segundo sensor de contraste SEBF1 con fibra óptica verifica la presencia del Farmacode, el código de barras farmacéutico, para confirmar que el vial esté etiquetado."
            },
            {
                "@type": "HowToStep",
                "position": 3,
                "name": "Rechazo automático",
                "text": "Si a un vial le falta el código de barras farmacéutico, el sistema envía una señal al PLC FBs-20MCR2-AC para expulsar el vial defectuoso antes del encartonado final."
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
                "name": "¿Cómo se detecta un vial de vidrio transparente en la banda?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Con un sensor fotoeléctrico retrorreflectivo para objetos transparentes RSRC-1 y su reflector AR6151. El vial interrumpe el haz de luz y el sensor registra su presencia."
                }
            },
            {
                "@type": "Question",
                "name": "¿Cómo se verifica que el vial tenga el Farmacode?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Un sensor de contraste SEBF1 con fibra óptica verifica la presencia del código de barras farmacéutico. Responde en 50 microsegundos, apto para líneas de alta velocidad."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué pasa si a un vial le falta el código de barras?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "El sistema envía una señal digital al PLC FBs-20MCR2-AC, que activa un actuador neumático para expulsar el vial antes del encartonado final."
                }
            },
            {
                "@type": "Question",
                "name": "¿Por qué no basta un sensor fotoeléctrico estándar?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Los sensores estándar fallan con objetos transparentes y con ciertos Farmacode. Esta aplicación usa sensores diseñados para esos casos."
                }
            },
            {
                "@type": "Question",
                "name": "¿Qué beneficio tiene para el cumplimiento normativo?",
                "acceptedAnswer": {
                    "@type": "Answer",
                    "text": "Ayuda a cumplir con las normas de etiquetado y a evitar retiros de producto (recalls) al impedir que viales sin etiqueta lleguen al encartonado."
                }
            }
        ]
    }
    </script>
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "Article",
        "headline": "Verificación de etiquetas transparentes y Farmacode en viales",
        "description": "Sensores RSRC-1 y SEBF1 con PLC FATEK para detectar viales transparentes y verificar el Farmacode a alta velocidad.",
        "mainEntityOfPage": "https://www.logicbus.com.mx/aplicaciones-en-la-industria/Verificacion-de-Etiquetas-Transparentes-y-Farmacode-en-Viales",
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

    <!-- Estilos exclusivos del Hero de aplicación, diagrama SVG de inspección de viales y simulador de banda -->
    <style>
        .st-banner.st-banner--viales {
            background-image: linear-gradient(100deg, rgba(14, 36, 58, 0.92) 0%, rgba(34, 82, 122, 0.84) 55%, rgba(20, 50, 80, 0.66) 100%), url("https://www.logicbus.com.mx/aplicaciones-en-la-industria/img/aplicaciones-en-la-industria.png");
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        @media (max-width: 767.98px) {
            .st-banner.st-banner--viales {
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
            transition: opacity 0.25s ease;
        }
        .gx-svg path.beam,
        .gx-svg circle.beam {
            opacity: 0.92;
        }
        .gx-svg path.sig,
        .gx-svg circle.sig,
        .gx-svg path.ctl,
        .gx-svg circle.ctl {
            opacity: 0.35;
        }
        .gx-run .sig,
        .gx-run .ctl {
            opacity: 1 !important;
        }
        .gx-svg path.mech,
        .gx-svg circle.mech {
            opacity: 0.42;
        }
        .gx-rej .mech {
            opacity: 1 !important;
        }
        .gx-d {
            fill: #ffffff;
            stroke: rgba(0, 0, 0, 0.25);
            stroke-width: 1;
        }
        .gx-d.beam {
            fill: #ffd4d6;
        }
        .gx-d.sig,
        .gx-d.ctl {
            fill: #fff6d8;
        }
        .gx-d.mech {
            fill: #ffffff;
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
            min-width: 126px;
            text-align: center;
            background: rgba(255, 255, 255, 0.98);
            border: 2px solid #dfe8f1;
            border-radius: 16px;
            padding: 8px 8px;
            box-shadow: 0 3px 12px rgba(20, 40, 60, 0.12);
            transition: transform 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease;
            z-index: 2;
        }
        .gxn-rsrc { --x: 22; --y: 19; }
        .gxn-vial { --x: 50; --y: 19; }
        .gxn-ar   { --x: 78; --y: 19; }
        .gxn-sebf { --x: 50; --y: 41; }
        .gxn-plc  { --x: 50; --y: 66; }
        .gxn-act  { --x: 50; --y: 87.5; }
        .gxn-rej  { --x: 78; --y: 87.5; }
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
        .gx-n.hl {
            border-color: var(--lb-accent, #ff7e00);
            box-shadow: 0 0 0 5px rgba(255, 126, 0, 0.25);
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
        .gx-leg-bar--beam {
            background: #e5383b;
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
        .gx-sim-chips {
            justify-content: flex-start;
            margin-top: 10px;
            margin-bottom: 0;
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
        .vs-strip {
            background: #e9eff5;
            border: 1px solid #d5e0eb;
            border-radius: 14px;
            overflow: hidden;
        }
        .vs-svg {
            display: block;
            width: 100%;
            height: auto;
        }
        .vs-st-lbl {
            font: 700 9.5px 'Segoe UI', Arial, sans-serif;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            fill: #5b6b7a;
        }
        .vs-vial-glass {
            fill: #eaf6fc;
            stroke: #2fa7e0;
            stroke-width: 2;
        }
        .vs-vial.bad .vs-vial-glass {
            fill: #ffe3e4;
            stroke: #e5383b;
        }
        .vs-cnt {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            margin-top: 12px;
            font-weight: 800;
            color: var(--lb-primary, #22527A);
        }
        .vs-cnt strong {
            font-size: 1.5rem;
            color: var(--lb-accent, #ff7e00);
            margin-right: 4px;
        }
        .vs-log {
            margin-top: 8px;
            font-size: 0.88rem;
            color: #42505e;
            min-height: 2.4em;
        }

        /* Laptops compactas e iPad en horizontal (992px a 1199.98px) */
        @media (min-width: 992px) and (max-width: 1199.98px) {
            .gx-n {
                width: 18%;
                min-width: 118px;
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
            .gx-g--det {
                background: #f3f7fb;
                border: 2px solid #d6e2ed;
            }
            .gx-g--ver {
                background: #f3f7fb;
                border: 2px solid #d6e2ed;
            }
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
                max-width: 340px;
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
            .gx-subgrid-3 .gx-n {
                max-width: none;
                flex-direction: column;
                text-align: center;
                gap: 6px;
                padding: 12px 8px;
            }
            .gx-subgrid-3 .gx-m {
                flex: none;
                width: 100%;
                height: 50px;
            }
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
            .gx-cn--sub {
                display: none;
            }
            .gx-cn--r {
                background: repeating-linear-gradient(180deg, #e5383b 0 8px, #ffb3b5 8px 14px);
                animation: gxVertFlow 1s linear infinite;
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
            .gx-subgrid-3 {
                display: flex;
                flex-direction: column;
                align-items: center;
                gap: 0;
            }
            .gx-subgrid-3 .gx-n {
                flex-direction: row;
                text-align: left;
                gap: 12px;
                padding: 10px 14px;
            }
            .gx-subgrid-3 .gx-m {
                flex: 0 0 64px;
                width: 64px;
            }
            .gx-cn--sub {
                display: flex;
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
    <?php if (file_exists("../libreria/header.view.php")) require("../libreria/header.view.php"); ?>

    <!-- Breadcrumb -->
    <nav class="container mt-4 mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-transparent">
            <li class="breadcrumb-item"><a href="../" class="blue link-orange">Inicio</a></li>
            <li class="breadcrumb-item"><a href="./" class="blue link-orange">Aplicaciones en la Industria</a></li>
            <li class="breadcrumb-item active" aria-current="page">Verificación de etiquetas transparentes y Farmacode en viales</li>
        </ol>
    </nav>

    <!-- Banner Hero con imágenes desktop y móvil de aplicaciones -->
    <section class="banner-container mb-5 st-banner st-banner--viales">
        <div class="st-banner-inner">
            <span class="st-eyebrow">APLICACIONES EN LA INDUSTRIA &middot; EMPAQUETADO FARMACÉUTICO</span>
            <h1 class="st-banner-title">Verificación de etiquetas transparentes y Farmacode en viales</h1>
            <p class="st-banner-sub">
                En la línea de empaquetado farmacéutico, verificar que los viales de vidrio tengan su etiqueta y que sea la correcta es un reto. Esta aplicación lo resuelve a alta velocidad, con sensores diseñados para objetos transparentes.
            </p>
            <div class="d-flex flex-wrap gap-15">
                <a href="#diagrama" class="btn-pill-solid">Ver cómo funciona</a>
                <a href="#contacto" class="btn-pill-outline">Cotizar mi proyecto</a>
            </div>
        </div>
    </section>

    <main>
        <!-- Diagrama Interactivo y Simulador de Inspección en Banda -->
        <section class="container mb-5" id="diagrama">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">ASÍ SE INSPECCIONA CADA VIAL</h2>
            <p class="st-sub">
                Toca cualquier equipo para ver qué hace, o inicia el simulador para ver la inspección en acción.
            </p>

            <div class="gx-wrap" id="gxW">
                <div class="gx-canvas" id="gxC">
                    <svg class="gx-svg" viewBox="0 0 1000 880" preserveAspectRatio="none" aria-hidden="true">
                        <!-- Zona 1: Detección y Verificación (y = 16 a 460) -->
                        <rect x="16" y="16" width="968" height="444" rx="22" fill="#f3f7fb" stroke="#d6e2ed" stroke-width="2"></rect>
                        <g transform="translate(32,28)">
                            <rect x="0" y="0" width="218" height="24" rx="12" fill="#22527A"></rect>
                            <text x="109" y="16" text-anchor="middle" class="gx-zw">DETECCIÓN Y VERIFICACIÓN</text>
                        </g>

                        <!-- Zona 2: Control y Rechazo (y = 508 a 864) -->
                        <rect x="16" y="508" width="968" height="356" rx="22" fill="#fff8ea" stroke="#f0d9a8" stroke-width="2" stroke-dasharray="8 8"></rect>
                        <g transform="translate(32,520)">
                            <rect x="0" y="0" width="164" height="24" rx="12" fill="#b7791f"></rect>
                            <text x="82" y="16" text-anchor="middle" class="gx-zw">CONTROL Y RECHAZO</text>
                        </g>

                        <!-- Trazos ópticos, señales digitales y expulsión mecánica -->
                        <g class="gx-lines" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path id="q0" class="beam gxbm" d="M220 167.2 L500 167.2" stroke="#e5383b" stroke-width="6" stroke-dasharray="10 8"></path>
                            <path id="q1" class="beam gxbm" d="M500 167.2 L780 167.2" stroke="#e5383b" stroke-width="6" stroke-dasharray="10 8"></path>
                            <path id="q6" class="mech gxmc" d="M500 167.2 L500 360.8" stroke="#9aa7b4" stroke-width="6" stroke-dasharray="2 11"></path>
                            <path id="q2" class="sig gxsg" d="M220 167.2 L220 580.8 L500 580.8" stroke="#f5b81c" stroke-width="6"></path>
                            <path id="q3" class="sig gxsg" d="M500 360.8 L500 580.8" stroke="#f5b81c" stroke-width="6"></path>
                            <path id="q4" class="ctl gxct" d="M500 580.8 L500 770" stroke="#f5b81c" stroke-width="6"></path>
                            <path id="q5" class="mech gxmc" d="M500 770 L780 770" stroke="#9aa7b4" stroke-width="6" stroke-dasharray="2 11"></path>
                        </g>

                        <!-- Etiquetas en corredores despejados -->
                        <text x="360" y="150" class="gx-lb" fill="#b32026" text-anchor="middle">Haz</text>
                        <text x="640" y="150" class="gx-lb" fill="#b32026" text-anchor="middle">Haz</text>
                        <text x="516" y="268" class="gx-lb" fill="#6b7c8d" text-anchor="start">Lee el Farmacode</text>
                        <text x="325" y="566" class="gx-lb" fill="#a4780a" text-anchor="middle">Digital</text>
                        <text x="516" y="488" class="gx-lb" fill="#a4780a" text-anchor="start">Digital</text>
                        <text x="516" y="680" class="gx-lb" fill="#a4780a" text-anchor="start">Digital</text>
                        <text x="640" y="754" class="gx-lb" fill="#6b7c8d" text-anchor="middle">Expulsa</text>

                        <!-- Partículas animadas -->
                        <g class="gx-pk">
                            <circle r="6" class="gx-d beam" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0s"><mpath href="#q0"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d beam" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.2s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="1.2s"><mpath href="#q0"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d beam" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.6s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0.6s"><mpath href="#q1"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d beam" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.8s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="1.8s"><mpath href="#q1"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0s"><mpath href="#q2"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.3s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="1.3s"><mpath href="#q2"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.4s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0.4s"><mpath href="#q3"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d sig" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.6s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="1.6s"><mpath href="#q3"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d ctl" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0s"><mpath href="#q4"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d ctl" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="1.2s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="1.2s"><mpath href="#q4"></mpath></animateMotion>
                            </circle>
                            <circle r="6" class="gx-d mech" visibility="hidden">
                                <set attributeName="visibility" to="visible" begin="0.5s"></set>
                                <animateMotion dur="2.4s" repeatCount="indefinite" begin="0.5s"><mpath href="#q5"></mpath></animateMotion>
                            </circle>
                        </g>
                    </svg>

                    <!-- Bloque 1: Detección de viales transparentes -->
                    <div class="gx-g gx-g--det">
                        <span class="gx-gt">Detección de viales transparentes</span>
                        <div class="gx-subgrid-3">
                            <button type="button" class="gx-n gxn-rsrc on" data-n="rsrc" aria-pressed="true">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/226/RSRC-1.jpg" alt="Sensor retrorreflectivo RSRC-1" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>RSRC-1</b>
                                    <small>Sensor retrorreflectivo</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--r gx-cn--sub" aria-hidden="true"><em>Haz de luz</em></span>

                            <button type="button" class="gx-n gxn-vial" data-n="vial" aria-pressed="false">
                                <span class="gx-m">
                                    <svg viewBox="0 0 48 48" aria-hidden="true">
                                        <rect x="16" y="4" width="16" height="6" rx="2" fill="#6b7c8d"></rect>
                                        <path d="M18 10h12v30a4 4 0 0 1-4 4h-4a4 4 0 0 1-4-4z" fill="#eaf6fc" stroke="#2fa7e0" stroke-width="2"></path>
                                        <rect x="21" y="18" width="6" height="14" fill="#ffffff" stroke="#3a3f45" stroke-width="1"></rect>
                                        <path d="M22 20v10M24 20v10M26 20v10" stroke="#3a3f45" stroke-width="1"></path>
                                    </svg>
                                </span>
                                <span class="gxt">
                                    <b>Viales en la banda</b>
                                    <small>Vidrio transparente</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--r gx-cn--sub" aria-hidden="true"><em>Haz reflejado</em></span>

                            <button type="button" class="gx-n gxn-ar" data-n="ar" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/226/AR6151.jpg" alt="Reflector AR6151" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>Reflector AR6151</b>
                                    <small>Devuelve el haz</small>
                                </span>
                            </button>
                        </div>
                        <span class="gx-jp" aria-hidden="true">Señal digital hacia el PLC</span>
                    </div>

                    <span class="gx-cn gx-cn--g" aria-hidden="true"><em>Lee el Farmacode</em></span>

                    <!-- Bloque 2: Verificación del Farmacode -->
                    <div class="gx-g gx-g--ver">
                        <span class="gx-gt">Verificación del Farmacode</span>
                        <button type="button" class="gx-n gxn-sebf" data-n="sebf" aria-pressed="false">
                            <span class="gx-m">
                                <img src="https://tienda.logicbus.com.mx/assets/images/226/SEBF1.jpg" alt="Sensor de contraste SEBF1" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                            </span>
                            <span class="gxt">
                                <b>SEBF1</b>
                                <small>Sensor de contraste</small>
                            </span>
                        </button>
                    </div>

                    <span class="gx-cn gx-cn--y" aria-hidden="true"><em>Señales digitales al PLC</em></span>

                    <!-- Bloque 3: Control y Rechazo -->
                    <div class="gx-g gx-g--ctl">
                        <span class="gx-gt gx-gt--amber">Control y rechazo</span>
                        <div class="gx-subgrid-3">
                            <button type="button" class="gx-n gxn-plc" data-n="plc" aria-pressed="false">
                                <span class="gx-m">
                                    <img src="https://tienda.logicbus.com.mx/assets/images/FBs-20MCR2-AC.jpg" alt="PLC FATEK FBs-20MCR2-AC" width="54" height="54" onerror="this.setAttribute('data-miss','1')">
                                </span>
                                <span class="gxt">
                                    <b>PLC FBs-20MCR2-AC</b>
                                    <small>Recibe y decide</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--y gx-cn--sub" aria-hidden="true"><em>Digital</em></span>

                            <button type="button" class="gx-n gxn-act" data-n="act" aria-pressed="false">
                                <span class="gx-m">
                                    <svg viewBox="0 0 48 48" aria-hidden="true">
                                        <rect x="4" y="18" width="26" height="12" rx="3" fill="#8b97a3"></rect>
                                        <rect x="30" y="22" width="14" height="4" fill="#c8d1da"></rect>
                                        <rect x="40" y="16" width="4" height="16" rx="1" fill="#6b7c8d"></rect>
                                        <circle cx="9" cy="24" r="2" fill="#ffffff"></circle>
                                    </svg>
                                </span>
                                <span class="gxt">
                                    <b>Actuador neumático</b>
                                    <small>Expulsa el vial</small>
                                </span>
                            </button>

                            <span class="gx-cn gx-cn--g gx-cn--sub" aria-hidden="true"><em>Expulsa</em></span>

                            <button type="button" class="gx-n gxn-rej" data-n="rej" aria-pressed="false">
                                <span class="gx-m">
                                    <svg viewBox="0 0 48 48" aria-hidden="true">
                                        <path d="M8 18h32l-4 24H12z" fill="#c8d1da" stroke="#6b7c8d" stroke-width="2"></path>
                                        <path d="M18 8l12 8M30 8l-12 8" stroke="#e5383b" stroke-width="3" stroke-linecap="round"></path>
                                    </svg>
                                </span>
                                <span class="gxt">
                                    <b>Vial rechazado</b>
                                    <small>Antes del encartonado</small>
                                </span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="gx-leg">
                    <span><i class="gx-leg-bar gx-leg-bar--sig" aria-hidden="true"></i>Señal digital</span>
                    <span><i class="gx-leg-bar gx-leg-bar--beam" aria-hidden="true"></i>Haz de luz</span>
                    <span><i class="gx-leg-bar gx-leg-bar--mech" aria-hidden="true"></i>Movimiento del vial</span>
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
                <div class="gx-detail gx-detail--split on" data-n="rsrc" role="region" aria-label="RSRC-1">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 1</span>
                        <h3>RSRC-1</h3>
                        <p>
                            Un sensor fotoeléctrico retrorreflectivo para objetos transparentes RSRC-1 emite un haz de luz. Cada vial de vidrio que pasa por la banda interrumpe ese haz, así se detecta la presencia de objetos transparentes que otros sensores no ven.
                        </p>
                        <p class="gx-ex">Salida digital hacia el PLC (amarillo).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/RSRC-1_p_11241.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/226/RSRC-1.jpg" alt="RSRC-1" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>RSRC-1</strong>
                            <small>Sensor retrorreflectante RetroSmart para objetos transparentes</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail" data-n="vial" role="region" aria-label="Viales en la banda">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 1</span>
                        <h3>Viales en la banda</h3>
                        <p>
                            Los viales de vidrio avanzan por la banda transportadora hacia el encartonado. Al ser transparentes, son difíciles de detectar con sensores fotoeléctricos estándar.
                        </p>
                        <p class="gx-ex">El haz atraviesa el recorrido de los viales (rojo).</p>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="ar" role="region" aria-label="Reflector AR6151">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 1</span>
                        <h3>Reflector AR6151</h3>
                        <p>
                            El reflector AR6151 se instala frente al sensor y regresa el haz de luz. Cuando un vial lo interrumpe, el RSRC-1 lo registra como presencia.
                        </p>
                        <p class="gx-ex">Trabaja en conjunto con el RSRC-1.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/AR6151_p_10465.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/226/AR6151.jpg" alt="AR6151" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>AR6151</strong>
                            <small>Reflector para sensor fotoeléctrico retrorreflectivo</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="sebf" role="region" aria-label="SEBF1">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 2</span>
                        <h3>SEBF1</h3>
                        <p>
                            Un segundo sensor de contraste SEBF1 con fibra óptica verifica la presencia del Farmacode, el código de barras farmacéutico, para confirmar que el vial esté etiquetado. Respuesta de 50 microsegundos, apta para líneas de alta velocidad.
                        </p>
                        <p class="gx-ex">Salida digital hacia el PLC (amarillo).</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/SEBF1_p_11372.html" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/226/SEBF1.jpg" alt="SEBF1" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>SEBF1</strong>
                            <small>SmartEYE MARK II con LED azul, fibra óptica F1 y respuesta de 50 &micro;s</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail gx-detail--split" data-n="plc" role="region" aria-label="PLC FBs-20MCR2-AC">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 3</span>
                        <h3>PLC FBs-20MCR2-AC</h3>
                        <p>
                            El PLC recibe las dos señales digitales. Si a un vial le falta el código de barras farmacéutico, envía una señal para expulsarlo antes del encartonado final.
                        </p>
                        <p class="gx-ex">Señales digitales de entrada de alta velocidad y salida a actuador.</p>
                    </div>
                    <div>
                        <p class="gx-mini-label">Equipo recomendado</p>
                        <a class="gx-mini-prod" href="https://tienda.logicbus.com.mx/automatizacion-y-control-de-procesos-plc-fatek-plc-expandibles-serie-fbs-unidad-principal-unidades-principales-avanzadas-fbs-20mcr2-ac" target="_blank" rel="noopener noreferrer">
                            <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/FBs-20MCR2-AC.jpg" alt="FBs-20MCR2-AC" width="180" height="96" onerror="this.setAttribute('data-miss','1')">
                            <strong>FBs-20MCR2-AC</strong>
                            <small>PLC FATEK serie FBs de 20 puntos (100~240 VAC)</small>
                            <span class="gx-mini-cta">Comprar &rarr;</span>
                        </a>
                    </div>
                </div>

                <div class="gx-detail" data-n="act" role="region" aria-label="Actuador neumático">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Paso 4</span>
                        <h3>Actuador neumático</h3>
                        <p>
                            El actuador neumático recibe la señal digital del PLC y retira el vial defectuoso de la línea.
                        </p>
                        <p class="gx-ex">Salida digital desde el PLC (amarillo).</p>
                    </div>
                </div>

                <div class="gx-detail" data-n="rej" role="region" aria-label="Vial rechazado">
                    <div class="gx-dt">
                        <span class="gx-dt-step">Resultado</span>
                        <h3>Vial rechazado</h3>
                        <p>
                            El vial sin Farmacode sale de la línea antes del encartonado final, lo que ayuda a evitar retiros de producto (recalls).
                        </p>
                    </div>
                </div>
            </div>

            <!-- Simulador de Inspección en Banda -->
            <div class="gx-sim">
                <div>
                    <h3>Simulador de inspección</h3>
                    <p>
                        Pasa viales por la línea. Cada uno es detectado, se verifica su Farmacode y, si falta, el PLC activa el actuador y lo expulsa.
                    </p>
                    <div class="st-chips gx-sim-chips">
                        <button type="button" class="st-chip on" id="vsOk">Pasar vial etiquetado</button>
                        <button type="button" class="st-chip" id="vsNo">Pasar vial sin Farmacode</button>
                        <button type="button" class="st-chip" id="vsAuto">Línea continua</button>
                        <button type="button" class="st-chip" id="vsRs">Reiniciar</button>
                    </div>
                    <div class="gx-toast" id="gxT" role="status">
                        Vial sin Farmacode detectado: el PLC activó el actuador y lo expulsó antes del encartonado.
                    </div>
                </div>

                <div>
                    <div class="vs-strip">
                        <svg class="vs-svg" id="vsSvg" viewBox="0 0 600 112" aria-label="Simulación de banda transportadora de viales">
                            <defs>
                                <pattern id="vsBelt" width="24" height="16" patternUnits="userSpaceOnUse">
                                    <rect width="18" height="16" fill="#8b97a3"></rect>
                                    <rect x="18" width="6" height="16" fill="#768390"></rect>
                                </pattern>
                            </defs>

                            <!-- Guías de estaciones de inspección -->
                            <line x1="150" y1="22" x2="150" y2="94" stroke="#e5383b" stroke-width="2" stroke-dasharray="4 4" opacity="0.65"></line>
                            <text x="150" y="15" text-anchor="middle" class="vs-st-lbl">1. RSRC-1</text>

                            <line x1="300" y1="22" x2="300" y2="94" stroke="#1f78c1" stroke-width="2" stroke-dasharray="4 4" opacity="0.65"></line>
                            <text x="300" y="15" text-anchor="middle" class="vs-st-lbl">2. SEBF1</text>

                            <line x1="396" y1="22" x2="396" y2="94" stroke="#ff7e00" stroke-width="2" stroke-dasharray="4 4" opacity="0.65"></line>
                            <text x="396" y="15" text-anchor="middle" class="vs-st-lbl">3. Expulsión</text>

                            <!-- Banda transportadora -->
                            <rect x="0" y="94" width="600" height="18" fill="url(#vsBelt)"></rect>

                            <!-- Capa dinámica de viales -->
                            <g id="vsLayer"></g>
                        </svg>
                    </div>
                    <div class="vs-cnt">
                        <span><strong id="vsN">0</strong>inspeccionados</span>
                        <span><strong id="vsR">0</strong>rechazados</span>
                    </div>
                    <div class="vs-log" id="vsL">En espera. Los valores son un ejemplo de simulación.</div>
                </div>
            </div>

            <!-- Píldoras de Capacidades Técnicas -->
            <div class="d-flex flex-wrap justify-content-center mt-4 st-sec-badges">
                <span class="st-case-sector st-sec-pill">Detección de Vidrio Transparente</span>
                <span class="st-case-sector st-sec-pill">Lectura de Contraste LED Azul (50 &micro;s)</span>
                <span class="st-case-sector st-sec-pill">Entradas PLC Alta Velocidad (200 kHz)</span>
                <span class="st-case-sector st-sec-pill">Salidas NPN / PNP 12 a 24 VCD</span>
                <span class="st-case-sector st-sec-pill">Prevención de Recalls en Empaque</span>
            </div>
        </section>

        <!-- ¿Cómo funciona? (Variante A: 3 tarjetas con número flotante) -->
        <section class="container py-4 mb-5" id="como-funciona">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">¿CÓMO FUNCIONA?</h2>
            <p class="st-sub">
                Secuencia automatizada en tres etapas para validar presencia de envase, código farmacéutico y descarte inmediato.
            </p>

            <div class="row justify-content-center">
                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">1</div>
                        <h5 class="mt-3 st-step-title">Detección de lo invisible</h5>
                        <p class="mb-0 text-muted st-step-text">
                            Mientras los viales de vidrio pasan por la banda, el sensor retrorreflectivo para objetos transparentes <a href="https://tienda.logicbus.com.mx/RSRC-1_p_11241.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">RSRC-1</a>, junto con su reflector <a href="https://tienda.logicbus.com.mx/AR6151_p_10465.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">AR6151</a>, detecta cada vial cuando interrumpe el haz de luz.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">2</div>
                        <h5 class="mt-3 st-step-title">Verificación del código</h5>
                        <p class="mb-0 text-muted st-step-text">
                            Un segundo sensor de contraste <a href="https://tienda.logicbus.com.mx/SEBF1_p_11372.html" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">SEBF1</a> con fibra óptica verifica la presencia del Farmacode, el código de barras farmacéutico, para confirmar que el vial esté etiquetado.
                        </p>
                    </article>
                </div>

                <div class="col-md-6 col-lg-4 mb-4">
                    <article class="product-card h-100 position-relative mt-3">
                        <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">3</div>
                        <h5 class="mt-3 st-step-title">Rechazo automático</h5>
                        <p class="mb-0 text-muted st-step-text">
                            Si a un vial le falta el código de barras farmacéutico, el sistema envía una señal al PLC <a href="https://tienda.logicbus.com.mx/automatizacion-y-control-de-procesos-plc-fatek-plc-expandibles-serie-fbs-unidad-principal-unidades-principales-avanzadas-fbs-20mcr2-ac" target="_blank" rel="noopener noreferrer" class="blue link-orange font-weight-bold">FBs-20MCR2-AC</a> para expulsar el vial defectuoso antes del encartonado final.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Ventajas de la Aplicación -->
        <section class="container mb-5" id="ventajas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">VENTAJAS DE LA APLICACIÓN</h2>
            <p class="st-sub">
                Beneficios operativos y regulatorios para líneas de envasado y etiquetado farmacéutico de alta cadencia.
            </p>

            <div class="st-cases-grid">
                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Lectura de contraste</span>
                    </div>
                    <h4>Detección confiable del Farmacode</h4>
                    <p>
                        Resuelve casos complejos de contraste e impresión farmacéutica que suelen fallar con sensores fotoeléctricos estándar.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Aseguramiento de calidad</span>
                    </div>
                    <h4>Cumplimiento de etiquetado</h4>
                    <p>
                        Alineado con normas estrictas de etiquetado farmacéutico para evitar retiros de lotes en mercado (recalls).
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Respuesta en 50 &micro;s</span>
                    </div>
                    <h4>Alta velocidad de respuesta</h4>
                    <p>
                        Apta para líneas de producción masiva; el sensor de contraste SEBF1 responde en apenas 50 microsegundos.
                    </p>
                </div>

                <div class="st-case-card">
                    <div class="st-case-meta">
                        <span class="st-case-sector">Óptica especializada</span>
                    </div>
                    <h4>Visión de lo transparente</h4>
                    <p>
                        El sensor RSRC-1 junto con el reflector AR6151 detecta vidrio claro y envases translúcidos sin falsos disparos.
                    </p>
                </div>
            </div>
        </section>

        <!-- Equipos Recomendados (Grilla de 4 columnas) -->
        <section class="container mb-5" id="equipos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">EQUIPOS RECOMENDADOS</h2>
            <p class="st-sub">
                Sensórica óptica de alta velocidad Tri-Tronics y control lógico FATEK seleccionados para esta estación de inspección.
            </p>

            <div class="products-grid products-grid--4">
                <article class="product-card">
                    <span class="area-badge">Tri-Tronics</span>
                    <div class="product-img-box">
                        <span>RSRC-1</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/226/RSRC-1.jpg" alt="Sensor retrorreflectivo Tri-Tronics RSRC-1" width="220" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">RetroSmart</span>
                        <span class="tag-badge">Objetos Transparentes</span>
                    </div>
                    <h3>RSRC-1</h3>
                    <p>
                        Sensor fotoeléctrico retrorreflectante RetroSmart diseñado especialmente para detectar envases de vidrio y películas transparentes.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/RSRC-1_p_11241.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Tri-Tronics</span>
                    <div class="product-img-box">
                        <span>AR6151</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/226/AR6151.jpg" alt="Reflector óptico Tri-Tronics AR6151" width="220" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">Reflector Óptico</span>
                        <span class="tag-badge">Par de RSRC-1</span>
                    </div>
                    <h3>AR6151</h3>
                    <p>
                        Reflector prismático de alta eficiencia para sensores fotoeléctricos retrorreflectivos en bandas de envasado.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/AR6151_p_10465.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Tri-Tronics</span>
                    <div class="product-img-box">
                        <span>SEBF1</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/226/SEBF1.jpg" alt="Sensor de contraste SmartEYE MARK II SEBF1" width="220" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">LED Azul / Fibra F1</span>
                        <span class="tag-badge">50 &micro;s</span>
                    </div>
                    <h3>SEBF1</h3>
                    <p>
                        Sensor de contraste SmartEYE MARK II con LED azul, bloque de fibra óptica F1, salidas NPN/PNP (12 a 24 VCD) y respuesta de 50 &micro;s.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/SEBF1_p_11372.html" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">FATEK</span>
                    <div class="product-img-box">
                        <span>FBs-20MCR2-AC</span>
                        <img loading="lazy" src="https://tienda.logicbus.com.mx/assets/images/FBs-20MCR2-AC.jpg" alt="PLC FATEK FBs-20MCR2-AC" width="220" height="190" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <div class="tags-container">
                        <span class="tag-badge">12 ED (hasta 200 kHz)</span>
                        <span class="tag-badge">8 Salidas Relevador</span>
                    </div>
                    <h3>FBs-20MCR2-AC</h3>
                    <p>
                        PLC industrial serie FBs de 20 puntos con entradas rápidas de 24 VDC (hasta 200 kHz), puerto RS-232 y alimentación 100~240 VAC.
                    </p>
                    <a href="https://tienda.logicbus.com.mx/automatizacion-y-control-de-procesos-plc-fatek-plc-expandibles-serie-fbs-unidad-principal-unidades-principales-avanzadas-fbs-20mcr2-ac" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Comprar en tienda</a>
                </article>
            </div>
        </section>

        <!-- Marcas Recomendadas -->
        <section class="container mb-5" id="marcas">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">MARCAS RECOMENDADAS</h2>
            <p class="st-sub">
                Especialistas en sensores fotoeléctricos de alta velocidad y automatización compacta distribuidos por Logicbus.
            </p>

            <div class="row justify-content-center">
                <div class="col-sm-6 col-md-5 col-lg-4 mb-4">
                    <article class="product-card h-100 text-center">
                        <div class="product-img-box">
                            <span>Tri-Tronics</span>
                            <img loading="lazy" src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/tri-tronics.webp" alt="Tri-Tronics" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                        </div>
                        <h3>Tri-Tronics</h3>
                        <p>
                            Sensores fotoeléctricos de contraste, etiquetas transparentes, luminiscencia y color diseñados para líneas de empaque de alta velocidad.
                        </p>
                        <a href="../tri-tronics" class="btn-circle btn-full mt-auto">Ver marca Tri-Tronics</a>
                    </article>
                </div>

                <div class="col-sm-6 col-md-5 col-lg-4 mb-4">
                    <article class="product-card h-100 text-center">
                        <div class="product-img-box">
                            <span>FATEK</span>
                            <img loading="lazy" src="https://www.logicbus.com.mx/images/nuestras_marcas/webp/fatek.webp" alt="FATEK" width="200" height="100" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                        </div>
                        <h3>FATEK</h3>
                        <p>
                            Controladores lógicos programables (PLC) con entradas de conteo ultrarrápidas, módulos de expansión e interfaces HMI industriales.
                        </p>
                        <a href="../fatek" class="btn-circle btn-full mt-auto">Ver marca FATEK</a>
                    </article>
                </div>
            </div>
        </section>

        <!-- Artículos Relacionados -->
        <section class="container mb-5" id="articulos">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">ARTÍCULOS RELACIONADOS</h2>
            <p class="st-sub">
                Guías técnicas sobre detección de etiquetas transparentes y control de maquinaria en nuestro blog.
            </p>

            <div class="products-grid">
                <article class="product-card">
                    <span class="area-badge">Blog Técnico</span>
                    <div class="product-img-box cover">
                        <span>Verificación de etiquetas y Farmacode</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2025/12/Verificacion-de-Etiquetas-Transparentes-y-Farmacode-en-Viales-2048x1024.webp" alt="Verificación de etiquetas transparentes y Farmacode en viales" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>Verificación de etiquetas transparentes y Farmacode en viales</h3>
                    <p>
                        Análisis detallado de la arquitectura óptica y lógica para descartar envases sin etiquetar antes del encartonado.
                    </p>
                    <a href="https://www.logicbus.com.mx/blog/verificacion-de-etiquetas-transparentes-y-farmacode-en-viales/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Leer artículo</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Blog Técnico</span>
                    <div class="product-img-box cover">
                        <span>Sensor de etiquetas transparentes</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2022/08/BANNER-77-scaled.png" alt="Por qué elegir el sensor de etiquetas transparentes" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>Por qué elegir el sensor de etiquetas transparentes</h3>
                    <p>
                        Comparativa entre sensores capacitivos/ópticos para películas claras frente a sensores de horquilla convencionales.
                    </p>
                    <a href="https://www.logicbus.com.mx/blog/por-que-elegiria-el-sensor-de-etiquetas-transparentes-en-lugar-del-sensor-de-etiquetas-estandar/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Leer artículo</a>
                </article>

                <article class="product-card">
                    <span class="area-badge">Blog Técnico</span>
                    <div class="product-img-box cover">
                        <span>Sincronización de máquinas dosificadoras</span>
                        <img loading="lazy" src="https://www.logicbus.com.mx/blog/wp-content/uploads/2025/07/Sincronizacion-de-Maquinas-Dosificadoras-en-Procesos-Multiproducto-scaled.jpg" alt="Sincronización de máquinas dosificadoras en procesos multiproducto" width="360" height="200" onerror="this.setAttribute('data-miss','1');this.previousElementSibling.style.display='block';">
                    </div>
                    <h3>Sincronización de máquinas dosificadoras en procesos multiproducto</h3>
                    <p>
                        Integración de control por PLC y sensores rápidos para coordinar estaciones de llenado, etiquetado y empaque.
                    </p>
                    <a href="https://www.logicbus.com.mx/blog/sincronizacion-de-maquinas-dosificadoras-en-procesos-multiproducto-2/" target="_blank" rel="noopener noreferrer" class="btn-circle btn-full mt-auto">Leer artículo</a>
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
                            <span>1. ¿Cómo se detecta un vial de vidrio transparente en la banda?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse1" class="collapse show" aria-labelledby="heading1" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Con un sensor fotoeléctrico retrorreflectivo para objetos transparentes RSRC-1 y su reflector AR6151. El vial interrumpe el haz de luz y el sensor registra su presencia.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading2">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse2" role="button" aria-expanded="false" aria-controls="collapse2">
                            <span>2. ¿Cómo se verifica que el vial tenga el Farmacode?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse2" class="collapse" aria-labelledby="heading2" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Un sensor de contraste SEBF1 con fibra óptica verifica la presencia del código de barras farmacéutico. Responde en 50 microsegundos, apto para líneas de alta velocidad.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading3">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse3" role="button" aria-expanded="false" aria-controls="collapse3">
                            <span>3. ¿Qué pasa si a un vial le falta el código de barras?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse3" class="collapse" aria-labelledby="heading3" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            El sistema envía una señal digital al PLC FBs-20MCR2-AC, que activa un actuador neumático para expulsar el vial antes del encartonado final.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading4">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse4" role="button" aria-expanded="false" aria-controls="collapse4">
                            <span>4. ¿Por qué no basta un sensor fotoeléctrico estándar?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse4" class="collapse" aria-labelledby="heading4" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Los sensores estándar fallan con objetos transparentes y con ciertos Farmacode. Esta aplicación usa sensores diseñados para esos casos.
                        </div>
                    </div>
                </div>

                <div class="card mb-2 border-0 shadow-sm">
                    <div class="card-header bg-white" id="heading5">
                        <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse5" role="button" aria-expanded="false" aria-controls="collapse5">
                            <span>5. ¿Qué beneficio tiene para el cumplimiento normativo?</span>
                            <i class="fa fa-caret-down" aria-hidden="true"></i>
                        </a>
                    </div>
                    <div id="collapse5" class="collapse" aria-labelledby="heading5" data-parent="#accordionFAQs">
                        <div class="card-body text-muted">
                            Ayuda a cumplir con las normas de etiquetado y a evitar retiros de producto (recalls) al impedir que viales sin etiqueta lleguen al encartonado.
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- Sección Final de Contacto (Formulario Odoo) -->
    <section class="section-blue text-center py-5 mt-5 st-contact-section" id="contacto">
        <div class="container mb-5">
            <h2 class="title text-white mb-3 text-uppercase">¿Necesitas ayuda con tu línea de inspección y empaque?</h2>
            <p class="paragraph text-white text-max-800 mx-auto st-contact-lead">
                Cuéntanos el tipo de vial o envase transparente, el color de impresión del Farmacode y la velocidad en piezas por minuto de tu banda, y nuestros ingenieros te recomendarán la configuración óptica Tri-Tronics y el PLC FATEK adecuados.
            </p>
            <div class="d-flex justify-content-center flex-wrap mt-4 gap-15">
                <a href="#equipos" class="btn-pill-solid">Ver equipos recomendados</a>
                <a href="https://api.whatsapp.com/send?phone=525554316718&amp;text=Hola%20Logicbus,%20me%20gustar%C3%ADa%20cotizar%20sensores%20para%20verificaci%C3%B3n%20de%20etiquetas%20transparentes%20y%20Farmacode%20en%20viales" target="_blank" rel="noopener noreferrer" class="btn-pill-outline">Cotizar por WhatsApp</a>
            </div>
        </div>
        <div class="container">
            <div class="card shadow-lg border-0 st-contact-card">
                <iframe loading="lazy" title="Atención a clientes Logicbus - Cotizar Verificación de Etiquetas y Farmacode" src="https://tienda.logicbus.mx/atencion-a-clientes" allowfullscreen class="st-contact-iframe"></iframe>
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

    <!-- Interactividad del diagrama óptico y simulador SVG de inspección de viales -->
    <script>
        (function () {
            'use strict';

            var wrap = document.getElementById('gxW');
            if (!wrap) {
                return;
            }

            var order = ['rsrc', 'vial', 'ar', 'sebf', 'plc', 'act', 'rej'];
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

            /* Simulador de inspección de viales en banda SVG (coordenadas 0..600) */
            var SVG_NS = 'http://www.w3.org/2000/svg';
            var layer = document.getElementById('vsLayer');
            var elCountOk = document.getElementById('vsN');
            var elCountRej = document.getElementById('vsR');
            var elLog = document.getElementById('vsL');
            var elToast = document.getElementById('gxT');
            var btnVialOk = document.getElementById('vsOk');
            var btnVialNo = document.getElementById('vsNo');
            var btnAuto = document.getElementById('vsAuto');
            var btnReset = document.getElementById('vsRs');

            var vials = [];
            var totalInspected = 0;
            var totalRejected = 0;
            var autoInterval = null;
            var toastTimeout = null;
            var rafId = null;
            var lastTs = 0;
            var activeTimers = [];

            function createSvgEl(tag, attrs) {
                var el = document.createElementNS(SVG_NS, tag);
                Object.keys(attrs).forEach(function (k) {
                    el.setAttribute(k, attrs[k]);
                });
                return el;
            }

            function buildVialNode(hasCode) {
                var g = createSvgEl('g', {
                    'class': 'vs-vial',
                    'transform': 'translate(-34, 34)'
                });

                var cap = createSvgEl('rect', {
                    x: '5',
                    y: '0',
                    width: '18',
                    height: '7',
                    rx: '2',
                    fill: '#6b7c8d'
                });
                var glass = createSvgEl('rect', {
                    x: '2',
                    y: '7',
                    width: '24',
                    height: '52',
                    rx: '5',
                    'class': 'vs-vial-glass'
                });
                var label = createSvgEl('rect', {
                    x: '5',
                    y: '20',
                    width: '18',
                    height: '22',
                    fill: '#ffffff',
                    stroke: '#3a3f45',
                    'stroke-width': '1',
                    opacity: hasCode ? '1' : '0.35'
                });

                g.appendChild(cap);
                g.appendChild(glass);
                g.appendChild(label);

                if (hasCode) {
                    var bars = createSvgEl('path', {
                        d: 'M8 24v14M11 24v14M14 24v14M18 24v14M20 24v14',
                        stroke: '#222222',
                        'stroke-width': '1.5'
                    });
                    g.appendChild(bars);
                }

                return g;
            }

            function highlightNodes(ids, durationMs) {
                ids.forEach(function (id) {
                    var n = document.querySelector('.gxn-' + id);
                    if (n) {
                        n.classList.add('hl');
                    }
                });
                activeTimers.push(setTimeout(function () {
                    ids.forEach(function (id) {
                        var n = document.querySelector('.gxn-' + id);
                        if (n) {
                            n.classList.remove('hl');
                        }
                    });
                }, durationMs));
            }

            function setLog(msg) {
                if (elLog) {
                    elLog.textContent = msg;
                }
            }

            function showRejectToast() {
                if (!elToast) {
                    return;
                }
                elToast.classList.add('on');
                if (toastTimeout) {
                    clearTimeout(toastTimeout);
                }
                toastTimeout = setTimeout(function () {
                    elToast.classList.remove('on');
                }, 4200);
            }

            function updateVialTransform(v) {
                v.el.setAttribute(
                    'transform',
                    'translate(' + v.x.toFixed(1) + ',' + v.y.toFixed(1) + ') rotate(' + v.rot.toFixed(1) + ', 14, 30)'
                );
                v.el.setAttribute('opacity', v.op.toFixed(2));
            }

            function tick(ts) {
                var dt = Math.min(40, ts - lastTs) / 1000;
                lastTs = ts;

                vials.forEach(function (v) {
                    if (v.pause > 0) {
                        v.pause -= dt;
                        return;
                    }

                    if (v.stage === 3) {
                        v.ejeTime += dt;
                        var p = Math.min(1, v.ejeTime / 0.5);
                        v.x += dt * 55;
                        v.y = 34 + p * 68;
                        v.rot = p * 42;
                        v.op = 1 - p;
                        updateVialTransform(v);
                        if (p >= 1) {
                            if (v.el.parentNode) {
                                v.el.parentNode.removeChild(v.el);
                            }
                            v.dead = true;
                        }
                        return;
                    }

                    v.x += dt * 105;
                    updateVialTransform(v);

                    /* Estación 1: RSRC-1 + AR6151 (x = 136) */
                    if (v.stage === 0 && v.x >= 136) {
                        v.stage = 1;
                        highlightNodes(['rsrc', 'vial', 'ar'], 900);
                        setLog('Vial detectado: el RSRC-1 registra la interrupción del haz.');
                    }

                    /* Estación 2: SEBF1 Farmacode (x = 286) */
                    if (v.stage === 1 && v.x >= 286) {
                        v.stage = 2;
                        totalInspected += 1;
                        if (elCountOk) {
                            elCountOk.textContent = String(totalInspected);
                        }
                        highlightNodes(['sebf'], 900);

                        if (v.ok) {
                            setLog('Farmacode verificado por el SEBF1 (50 \u00b5s).');
                        } else {
                            setLog('El SEBF1 no encuentra el Farmacode.');
                            v.pause = 0.75;
                            totalRejected += 1;
                            if (elCountRej) {
                                elCountRej.textContent = String(totalRejected);
                            }
                            v.el.setAttribute('class', 'vs-vial bad');
                            showRejectToast();
                            wrap.classList.add('gx-run', 'gx-rej');
                            highlightNodes(['plc', 'act', 'rej'], 1400);
                            activeTimers.push(setTimeout(function () {
                                wrap.classList.remove('gx-run', 'gx-rej');
                            }, 1600));
                            activeTimers.push(setTimeout(function () {
                                setLog('El PLC activó el actuador: vial expulsado antes del encartonado.');
                            }, 650));
                        }
                    }

                    /* Estación 3: Expulsión neumática (x = 382) */
                    if (v.stage === 2 && !v.ok && v.x >= 382) {
                        v.stage = 3;
                        v.ejeTime = 0;
                    }

                    if (v.x > 630) {
                        if (v.el.parentNode) {
                            v.el.parentNode.removeChild(v.el);
                        }
                        v.dead = true;
                    }
                });

                vials = vials.filter(function (v) {
                    return !v.dead;
                });

                if (vials.length > 0 || autoInterval) {
                    rafId = requestAnimationFrame(tick);
                } else {
                    rafId = null;
                }
            }

            function spawnVial(hasCode) {
                if (!layer) {
                    return;
                }
                var node = buildVialNode(hasCode);
                layer.appendChild(node);
                vials.push({
                    el: node,
                    x: -34,
                    y: 34,
                    rot: 0,
                    op: 1,
                    ok: hasCode,
                    stage: 0,
                    pause: 0,
                    ejeTime: 0,
                    dead: false
                });
                if (!rafId) {
                    lastTs = performance.now();
                    rafId = requestAnimationFrame(tick);
                }
            }

            if (btnVialOk) {
                btnVialOk.addEventListener('click', function () {
                    spawnVial(true);
                });
            }

            if (btnVialNo) {
                btnVialNo.addEventListener('click', function () {
                    spawnVial(false);
                });
            }

            if (btnAuto) {
                btnAuto.addEventListener('click', function () {
                    if (autoInterval) {
                        clearInterval(autoInterval);
                        autoInterval = null;
                        btnAuto.textContent = 'Línea continua';
                        btnAuto.classList.remove('on');
                        return;
                    }
                    btnAuto.textContent = 'Detener línea';
                    btnAuto.classList.add('on');
                    spawnVial(true);
                    autoInterval = setInterval(function () {
                        if (document.hidden) {
                            return;
                        }
                        spawnVial(Math.random() > 0.25);
                    }, 1400);
                });
            }

            if (btnReset) {
                btnReset.addEventListener('click', function () {
                    if (autoInterval) {
                        clearInterval(autoInterval);
                        autoInterval = null;
                    }
                    if (btnAuto) {
                        btnAuto.textContent = 'Línea continua';
                        btnAuto.classList.remove('on');
                    }
                    if (toastTimeout) {
                        clearTimeout(toastTimeout);
                    }
                    if (elToast) {
                        elToast.classList.remove('on');
                    }
                    activeTimers.forEach(clearTimeout);
                    activeTimers = [];
                    nodes.forEach(function (n) {
                        n.classList.remove('hl');
                    });
                    vials.forEach(function (v) {
                        if (v.el.parentNode) {
                            v.el.parentNode.removeChild(v.el);
                        }
                    });
                    vials = [];
                    totalInspected = 0;
                    totalRejected = 0;
                    if (elCountOk) {
                        elCountOk.textContent = '0';
                    }
                    if (elCountRej) {
                        elCountRej.textContent = '0';
                    }
                    wrap.classList.remove('gx-run', 'gx-rej');
                    setLog('En espera. Los valores son un ejemplo de simulación.');
                });
            }

            selectNode('rsrc');
        })();
    </script>

    <?php echo isset($var_footer) ? $var_footer : ''; ?>
</body>
</html>