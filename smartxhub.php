<?php
require("admin/config.php");
include("libreria/libreria.php");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>SmartX Hub | Plataforma AIoT empresarial - Logicbus</title>
    <meta name="description" content="Plataforma AIoT empresarial SmartX Hub. Conecta cada activo, persona y vehículo con localización y seguridad en una sola plataforma. Cotiza con Logicbus.">
    <meta name="keywords" content="SmartX Hub, AIoT, internet de las cosas, gestión de activos, sensores IoT, Logicbus">

    <!-- Hojas de Estilo Globales -->
    <?php echo isset($favicon) ? $favicon : ''; ?>
    <?php echo isset($boostrap_css) ? $boostrap_css : '<link href="libreria/bootstrap/dist/css/bootstrap.min.css" rel="stylesheet">'; ?>
    <?php echo isset($own_file_css) ? $own_file_css : '<link rel="stylesheet" type="text/css" href="libreria/estilos.css">'; ?>
    <?php echo isset($subcategorias) ? $subcategorias : ''; ?>
    <?php echo isset($menu) ? $menu : ''; ?>
    <?php echo isset($estilos) ? $estilos : '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">'; ?>
    <?php echo isset($footer_css) ? $footer_css : ''; ?>
    <?php echo isset($flickity_css) ? $flickity_css : ''; ?>

    <!-- Plantilla Global de Marcas y Soluciones -->
    <link rel="stylesheet" href="libreria/plantilla-marcas.css?v=<?php echo file_exists('libreria/plantilla-marcas.css') ? filemtime('libreria/plantilla-marcas.css') : '1'; ?>">

    <!-- Estilos Exclusivos de SmartX Hub (Diagrama SVG) -->
    <style>
        .st-hub {
            max-width: 1000px;
            margin: 10px auto 40px;
            padding: 25px 25px 15px;
            background: #ffffff;
            border: 1px solid #e6ebf0;
            border-radius: 16px;
            box-shadow: 0 4px 15px rgba(20, 40, 60, 0.05);
        }

        .st-hub svg {
            width: 100%;
            height: auto;
            display: block;
        }

        .st-hub-note {
            text-align: center;
            font-size: 0.78rem;
            color: #8b98a5;
            padding: 10px 0 4px;
        }

        .st-hub-list {
            display: none;
            margin: 0;
            padding: 6px 6px 10px 22px;
            color: #444455;
            line-height: 1.9;
        }

        .st-hub-line {
            stroke: var(--lb-accent, #ff7e00);
            stroke-width: 2.5;
            fill: none;
            stroke-dasharray: 1;
            stroke-dashoffset: 1;
            stroke-linecap: round;
            animation: stDraw 9s ease-in-out infinite;
        }

        .st-hub-node rect {
            fill: #ffffff;
            stroke: #c9d5df;
            stroke-width: 2;
            animation: stNode 9s ease-in-out infinite;
        }

        .st-hub-node text {
            font: 700 14px 'Segoe UI', Arial, sans-serif;
            fill: var(--lb-primary, #22527A);
            text-anchor: middle;
        }

        .st-hub-core {
            fill: var(--lb-primary, #22527A);
        }

        .st-hub-ring {
            fill: none;
            stroke: var(--lb-accent, #ff7e00);
            stroke-width: 3;
            transform-box: fill-box;
            transform-origin: center;
            animation: stRing 9s ease-out infinite;
        }

        .st-d0 { animation-delay: 0.00s !important; }
        .st-d1 { animation-delay: 0.25s !important; }
        .st-d2 { animation-delay: 0.50s !important; }
        .st-d3 { animation-delay: 0.75s !important; }
        .st-d4 { animation-delay: 1.00s !important; }
        .st-d5 { animation-delay: 1.25s !important; }
        .st-d6 { animation-delay: 1.50s !important; }
        .st-d7 { animation-delay: 1.75s !important; }

        @keyframes stDraw {
            0% { stroke-dashoffset: 1; opacity: 1; }
            14% { stroke-dashoffset: 0; opacity: 1; }
            62% { stroke-dashoffset: 0; opacity: 1; }
            76%, 100% { stroke-dashoffset: 0; opacity: 0; }
        }

        @keyframes stNode {
            0%, 12% { fill: #ffffff; stroke: #c9d5df; }
            18%, 62% { fill: #fff3e6; stroke: var(--lb-accent, #ff7e00); }
            76%, 100% { fill: #ffffff; stroke: #c9d5df; }
        }

        @keyframes stRing {
            0% { transform: scale(1); opacity: 0.9; }
            18% { transform: scale(1.9); opacity: 0; }
            100% { transform: scale(1.9); opacity: 0; }
        }

        @media (max-width: 700px) {
            .st-hub svg {
                display: none;
            }

            .st-hub-list {
                display: block;
            }
        }
    </style>
</head>
<body onload="if (typeof menu_actual === 'function') menu_actual();">
    <?php echo isset($var_body) ? $var_body : ''; ?>
    <?php if (file_exists("libreria/header.view.php")) require("libreria/header.view.php"); ?>

    <!-- Breadcrumb -->
    <nav class="container mt-4 mb-3" aria-label="breadcrumb">
        <ol class="breadcrumb breadcrumb-transparent">
            <li class="breadcrumb-item"><a href="productos" class="blue link-orange">Productos</a></li>
            <li class="breadcrumb-item"><a href="tecnologia-cloud-iot" class="blue link-orange">Internet de las Cosas (IoT)</a></li>
            <li class="breadcrumb-item active" aria-current="page">SmartX Hub</li>
        </ol>
    </nav>

    <!-- Banner Principal con Video -->
    <section class="banner-container mb-5 st-banner">
        <video class="st-banner-video" autoplay muted loop playsinline>
            <source src="https://www.logicbus.com.mx/assets/videos/smartxhub-banner.mp4" type="video/mp4">
        </video>
        <div class="st-banner-fade"></div>
        <div class="st-banner-inner">
            <span class="st-eyebrow">Plataforma AIoT empresarial</span>
            <div class="st-banner-title">
                Conecta cada activo y cada persona.
                <span>DECIDE EN TIEMPO REAL</span>
            </div>
            <p class="st-banner-sub">Activos, personas, vehículos, sensores, contenedores y EPP comparten un solo registro operativo, con localización, mantenimiento, logística y seguridad en una sola plataforma.</p>
        </div>
    </section>

    <!-- Introducción -->
    <section class="container mb-5 mt-4 text-center">
        <h1 class="main-title">
            <span class="title-primary">Plataforma de Rastreo de Activos, Mantenimiento y Seguridad Laboral con</span>
            <span class="title-accent">UN SOLO REGISTRO OPERATIVO</span>
        </h1>
        <p class="intro-text text-justify mx-auto mt-4 text-max-1100">
            <strong>SmartX HUB</strong> es una plataforma industrial de IoT con inteligencia artificial (AIoT) desarrollada por SmartX Technology, empresa fundada en 2014 con sede en Kissimmee, Florida, que nació del programa de incubación de negocios de la Universidad de Florida Central. Reúne en un solo sistema la localización en tiempo real (RTLS), la gestión de activos y el mantenimiento (CMMS), la logística y cadena de suministro, los sensores IoT y la seguridad del personal.
        </p>
        <p class="intro-text text-justify mx-auto text-max-1100">
            Su diferencia es que no suma sistemas aislados. Los activos, las personas, los vehículos, los sensores, los contenedores y el EPP comparten una misma identidad, un mismo modelo de ubicación y una misma cadena de custodia. Por eso una sola lectura RFID actualiza el registro del activo, escribe la auditoría, evalúa las reglas de notificación y aparece en el gemelo digital, sin proyectos de integración entre módulos.
        </p>
        <p class="intro-text text-justify mx-auto text-max-1100">
            Es agnóstica al hardware, con nueve tecnologías de identificación, se integra con SAP, Oracle e IFS y se despliega en nube, nube privada u on-premise. Con Logicbus puedes iniciar con un piloto: cuéntanos qué flujo te cuesta más hoy y te ayudamos a definir el alcance, los dispositivos y las métricas para medirlo.
        </p>
    </section>

    <!-- Navegación Interna -->
    <nav class="container text-center my-5" aria-label="Secciones de SmartX Hub">
        <div class="btn-navigation d-flex flex-wrap justify-content-center gap-15">
            <a class="btn-circle" href="#contacto">Solicitar demo</a>
            <a class="btn-circle" href="#plataforma">Plataforma</a>
            <a class="btn-circle" href="#productos">Soluciones</a>
            <a class="btn-circle" href="#aplicaciones">Industrias</a>
            <a class="btn-circle" href="#casos">Casos de éxito</a>
            <a class="btn-circle" href="#faqs">FAQs</a>
        </div>
    </nav>

    <!-- Franja de Cifras -->
    <section class="st-stats-band mb-5" aria-label="Indicadores clave de SmartX Hub">
        <div class="st-stats-grid">
            <div class="st-stat">
                <strong>29</strong>
                <span>implementaciones documentadas</span>
            </div>
            <div class="st-stat">
                <strong>40<em>+</em></strong>
                <span>módulos funcionales sobre un mismo modelo de objetos</span>
            </div>
            <div class="st-stat">
                <strong>1,000<em>+</em></strong>
                <span>endpoints de API REST documentados</span>
            </div>
            <div class="st-stat">
                <strong>9</strong>
                <span>tecnologías de identificación y localización</span>
            </div>
        </div>
        <p class="st-stats-note">Datos publicados por SmartX HUB. Los resultados dependen de la operación de cada cliente.</p>
    </section>

    <!-- Diagrama: Una lectura, ocho efectos -->
    <section class="container mt-5 mb-5" id="plataforma">
        <h2 class="section-title text-center section-title-spaced text-uppercase">Una lectura, ocho efectos</h2>
        <p class="st-sub">
            Cada lectura RFID, evento de sensor o escaneo de gafete actualiza varios módulos al mismo tiempo, porque todos resuelven al mismo registro.
        </p>

        <div class="st-hub">
            <svg viewBox="0 0 900 420" role="img" aria-label="Diagrama animado: una lectura RFID actualiza ocho efectos al mismo tiempo sobre un mismo registro">
                <!-- Líneas conectoras naranjas animadas -->
                <line class="st-hub-line st-d0" pathLength="1" x1="450" y1="210" x2="210" y2="50"/>
                <line class="st-hub-line st-d1" pathLength="1" x1="450" y1="210" x2="210" y2="150"/>
                <line class="st-hub-line st-d2" pathLength="1" x1="450" y1="210" x2="210" y2="270"/>
                <line class="st-hub-line st-d3" pathLength="1" x1="450" y1="210" x2="210" y2="370"/>
                <line class="st-hub-line st-d4" pathLength="1" x1="450" y1="210" x2="690" y2="50"/>
                <line class="st-hub-line st-d5" pathLength="1" x1="450" y1="210" x2="690" y2="150"/>
                <line class="st-hub-line st-d6" pathLength="1" x1="450" y1="210" x2="690" y2="270"/>
                <line class="st-hub-line st-d7" pathLength="1" x1="450" y1="210" x2="690" y2="370"/>

                <!-- Círculo central pulsante -->
                <circle class="st-hub-ring" cx="450" cy="210" r="64"/>
                <circle class="st-hub-core" cx="450" cy="210" r="64"/>
                <text x="450" y="205" fill="#fff" font-size="18" font-weight="800" text-anchor="middle" font-family="Segoe UI,Arial,sans-serif">1 lectura</text>
                <text x="450" y="226" fill="#cfe0ee" font-size="11" text-anchor="middle" font-family="Segoe UI,Arial,sans-serif">RFID, sensor o gafete</text>

                <!-- Nodos izquierdos -->
                <g class="st-hub-node"><rect class="st-d0" x="40" y="28" width="170" height="44" rx="10"/><text x="125" y="55">Registro del activo</text></g>
                <g class="st-hub-node"><rect class="st-d1" x="40" y="128" width="170" height="44" rx="10"/><text x="125" y="155">Entrada de auditoría</text></g>
                <g class="st-hub-node"><rect class="st-d2" x="40" y="248" width="170" height="44" rx="10"/><text x="125" y="275">Reglas de notificación</text></g>
                <g class="st-hub-node"><rect class="st-d3" x="40" y="348" width="170" height="44" rx="10"/><text x="125" y="375">Gemelo digital</text></g>

                <!-- Nodos derechos -->
                <g class="st-hub-node"><rect class="st-d4" x="690" y="28" width="170" height="44" rx="10"/><text x="775" y="55">Custodia</text></g>
                <g class="st-hub-node"><rect class="st-d5" x="690" y="128" width="170" height="44" rx="10"/><text x="775" y="155">Orden de trabajo</text></g>
                <g class="st-hub-node"><rect class="st-d6" x="690" y="248" width="170" height="44" rx="10"/><text x="775" y="275">Alerta</text></g>
                <g class="st-hub-node"><rect class="st-d7" x="690" y="348" width="170" height="44" rx="10"/><text x="775" y="375">ERP (SAP, Oracle, IFS)</text></g>
            </svg>

            <!-- Lista alternativa para pantallas pequeñas -->
            <ol class="st-hub-list">
                <li>Registro del activo</li>
                <li>Entrada de auditoría</li>
                <li>Reglas de notificación</li>
                <li>Gemelo digital</li>
                <li>Custodia</li>
                <li>Orden de trabajo</li>
                <li>Alerta</li>
                <li>ERP (SAP, Oracle, IFS)</li>
            </ol>
            <div class="st-hub-note">Ilustración conceptual del principio de registro único.</div>
        </div>
    </section>

    <!-- Nuestras Soluciones -->
    <section class="container mt-5 mb-5" id="productos">
        <div class="text-center mb-5">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">Nuestras Soluciones</h2>
            <p class="st-sub">
                Más de 20 soluciones en cuatro familias. Empieza donde duele y el resto ya está conectado por debajo.
            </p>
        </div>

        <div class="products-grid products-grid--4">
            <!-- Tarjeta 1: Visibilidad de Activos -->
            <div class="product-card d-flex flex-column h-100">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartxhub/Visibilidad-de-Activos.webp" alt="Visibilidad de Activos" class="product-img">
                <span class="area-badge">Rastrear y gestionar</span>
                <h4>Visibilidad de Activos</h4>
                <div class="tags-container">
                    <span class="tag-badge">RTLS</span>
                    <span class="tag-badge">EAM</span>
                    <span class="tag-badge">Antipérdida</span>
                </div>
                <p>Sabe dónde está cada activo, en qué condición está y quién lo tiene, con RFID, BLE, UWB, GPS y más tecnologías sobre un mismo mapa.</p>
                <p class="small text-muted mb-3"><strong>Incluye:</strong> Localización en tiempo real (RTLS) · Gestión empresarial de activos (EAM) · Prevención de pérdidas · Rastreo de herramientas RFID y MRO · Gestión de calibración · Analítica predictiva · Utilización de activos · Gabinetes inteligentes</p>
                <a class="btn-circle btn-full mt-auto" href="#contacto">Solicitar demo</a>
            </div>

            <!-- Tarjeta 2: Producción y Suministro -->
            <div class="product-card d-flex flex-column h-100">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartxhub/Produccion-y-Suministro.webp" alt="Producción y Suministro" class="product-img">
                <span class="area-badge">Inventario y suministro</span>
                <h4>Producción y Suministro</h4>
                <div class="tags-container">
                    <span class="tag-badge">WIP</span>
                    <span class="tag-badge">Patios</span>
                    <span class="tag-badge">Cadena de frío</span>
                </div>
                <p>Material que recorre la planta sin perder su historial: producción en proceso, de andén a andén, empaque retornable y cadena de frío.</p>
                <p class="small text-muted mb-3"><strong>Incluye:</strong> Control de producción (WIP) · Automatización de la cadena de suministro · Gestión de patios · Rastreo de contenedores y tarimas (RTI) · Inocuidad y cadena de frío · Trazabilidad de uniformes y EPP · Inventario en quirófano</p>
                <a class="btn-circle btn-full mt-auto" href="#contacto">Solicitar demo</a>
            </div>

            <!-- Tarjeta 3: Mantenimiento y Confiabilidad -->
            <div class="product-card d-flex flex-column h-100">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartxhub/Mantenimiento-y-Confiabilidad.webp" alt="Mantenimiento y Confiabilidad" class="product-img">
                <span class="area-badge">Mantenimiento y confiabilidad</span>
                <h4>Mantenimiento y Confiabilidad</h4>
                <div class="tags-container">
                    <span class="tag-badge">CMMS</span>
                    <span class="tag-badge">Predictivo</span>
                    <span class="tag-badge">Vibración</span>
                </div>
                <p>De la orden de trabajo de esta mañana a la frecuencia de falla del rodamiento que anticipa qué máquina fallará el próximo mes, todo sobre el mismo registro del activo.</p>
                <p class="small text-muted mb-3"><strong>Incluye:</strong> Mantenimiento (CMMS) · Gestión de órdenes de trabajo · Mantenimiento preventivo · Inventario de refacciones · Monitoreo de condición (vibración ISO 10816-3 y vida útil restante) · Inspecciones y rondas</p>
                <a class="btn-circle btn-full mt-auto" href="#contacto">Solicitar demo</a>
            </div>

            <!-- Tarjeta 4: Seguridad del Personal -->
            <div class="product-card d-flex flex-column h-100">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartxhub/Seguridad-del-Personal.webp" alt="Seguridad del Personal" class="product-img">
                <span class="area-badge">Seguridad del personal</span>
                <h4>Seguridad del Personal</h4>
                <div class="tags-container">
                    <span class="tag-badge">Trabajador conectado</span>
                    <span class="tag-badge">EHS</span>
                    <span class="tag-badge">Emergencias</span>
                </div>
                <p>Todos ubicados, protegidos y contabilizados: pase de lista en segundos, alertas de emergencia que llegan a alguien y evidencia que acepta un auditor.</p>
                <p class="small text-muted mb-3"><strong>Incluye:</strong> Trabajador conectado RTLS · Software EHS · Control de acceso y reconocimiento facial · Pase de lista de emergencia · Monitoreo ambiental · Botón de pánico · Trabajador solitario · Gestión de incidentes · Capacitación y certificaciones · Rastreo de contactos · Cámaras frías</p>
                <a class="btn-circle btn-full mt-auto" href="#contacto">Solicitar demo</a>
            </div>
        </div>
    </section>

    <!-- Mantenimiento + Rastreo -->
    <section class="container mt-5 mb-5">
        <div class="text-center mb-4">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">Rastreo y mantenimiento en un mismo registro</h2>
            <p class="st-sub">
                En muchas plantas el sistema de ubicación y el de mantenimiento son dos productos con dos listas de activos. Aquí son uno solo.
            </p>
        </div>

        <div class="st-cases-grid">
            <div class="st-case-card">
                <h4>Las horas reales mandan</h4>
                <p>Un intervalo de servicio se dispara por las horas efectivamente trabajadas, no por un estimado capturado un viernes por la tarde.</p>
            </div>

            <div class="st-case-card">
                <h4>Indicadores que reflejan el piso</h4>
                <p>MTTR, MTBF y disponibilidad se calculan con lo que ocurrió en planta, no con lo que alguien escribió después.</p>
            </div>

            <div class="st-case-card">
                <h4>Órdenes sin duplicados</h4>
                <p>Cuando un medidor llega al 100%, se crea la orden de trabajo automáticamente, con un control de enfriamiento para que una ráfaga de lecturas no genere órdenes repetidas.</p>
            </div>
        </div>
    </section>

    <!-- Comparativa: Plataforma unificada vs. sistemas aislados -->
    <section class="container mt-5 mb-5">
        <h2 class="section-title text-center text-uppercase">Plataforma unificada vs. sistemas aislados</h2>

        <div class="st-compare-wrap mt-4">
            <table class="st-compare">
                <thead>
                    <tr>
                        <th>Criterio</th>
                        <th>SmartX HUB</th>
                        <th>Sistemas aislados</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Rastreo RFID</td>
                        <td>Una lectura actualiza estatus, custodia, flujo de envío o empaque retornable, gemelo digital, alertas y webhooks al ERP.</td>
                        <td>Solo registra lecturas</td>
                    </tr>
                    <tr>
                        <td>Mantenimiento</td>
                        <td>Mantenimiento conectado con sensores, diagnóstico de vibración, refacciones, historial del activo, notificaciones y ejecución móvil.</td>
                        <td>Solo maneja órdenes de trabajo</td>
                    </tr>
                    <tr>
                        <td>Patios</td>
                        <td>Puerta, andenes, citas, portal de transportistas, estadías y monitoreo de reefers en un mismo flujo.</td>
                        <td>Solo muestra cajones de remolques</td>
                    </tr>
                    <tr>
                        <td>Localización</td>
                        <td>La ubicación dispara reglas de geocercas, capacidad, proximidad, respuesta de seguridad y replay de movimientos.</td>
                        <td>Solo dice dónde está</td>
                    </tr>
                    <tr>
                        <td>Cumplimiento</td>
                        <td>Calibración, EPP, inspecciones y firmas generan evidencia ligada al evento que la originó.</td>
                        <td>Una carpeta de documentos</td>
                    </tr>
                    <tr>
                        <td>Inteligencia artificial</td>
                        <td>IA integrada en el contexto de cada módulo (activos, mantenimiento, sensores, vibración, mesa de servicio), con inferencia on-premise disponible.</td>
                        <td>Un chatbot genérico al costado</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Tecnologías de localización -->
    <section class="container mt-5 mb-5">
        <div class="text-center mb-4">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">Tecnologías de localización</h2>
            <p class="st-sub">
                Cada entorno pide una tecnología distinta, y las mejores implementaciones combinan varias. Valores típicos de planeación.
            </p>
        </div>

        <div class="st-compare-wrap mt-4">
            <table class="st-compare st-tech">
                <thead>
                    <tr>
                        <th>Tecnología</th>
                        <th>Precisión típica</th>
                        <th>Alcance</th>
                        <th>Batería</th>
                        <th>Costo relativo</th>
                        <th>Ideal para</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>RFID pasivo</td>
                        <td>Punto de lectura</td>
                        <td>Hasta ~10 m</td>
                        <td>Sin batería</td>
                        <td>Más bajo</td>
                        <td>Conteos de inventario, control de acceso, lecturas en puntos de control</td>
                    </tr>
                    <tr>
                        <td>BLE</td>
                        <td>1 a 5 m (RSSI), submétrica con AoA</td>
                        <td>~10 a 30 m</td>
                        <td>2 a 4 años</td>
                        <td>Bajo</td>
                        <td>Rastreo interior de activos y personas a escala</td>
                    </tr>
                    <tr>
                        <td>UWB</td>
                        <td>10 a 30 cm</td>
                        <td>~50 m</td>
                        <td>1 a 3 años</td>
                        <td>Alto</td>
                        <td>Alta precisión y zonas críticas de seguridad</td>
                    </tr>
                    <tr>
                        <td>LoRaWAN</td>
                        <td>Zona o área</td>
                        <td>Varios km</td>
                        <td>5 a 10 años</td>
                        <td>Bajo a medio</td>
                        <td>Sitios amplios, patios y activos en exteriores</td>
                    </tr>
                    <tr>
                        <td>GPS</td>
                        <td>3 a 5 m (exterior)</td>
                        <td>Global (exterior)</td>
                        <td>Varía</td>
                        <td>Medio</td>
                        <td>Flotas, vehículos y activos en tránsito</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <!-- Dispositivos y sensores -->
    <section class="container mt-5 mb-5">
        <div class="text-center mb-4">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">Dispositivos y sensores</h2>
            <p class="st-sub">
                Una sola capa física administrada desde un solo panel: lectores, gateways, anclas, impresoras y terminales.
            </p>
        </div>

        <div class="st-cases-grid mt-4">
            <div class="st-case-card">
                <div class="st-case-meta">
                    <span class="st-case-sector">RFID</span>
                </div>
                <h4>Lectores, antenas y handhelds</h4>
                <p>Portales fijos en puertas y andenes, y handhelds para conteos cíclicos y auditorías, con etiquetas pasivas para activos, herramientas, tarimas y prendas, incluidas versiones para metal y uso industrial.</p>
            </div>

            <div class="st-case-card">
                <div class="st-case-meta">
                    <span class="st-case-sector">BLE y UWB</span>
                </div>
                <h4>Anclas y etiquetas activas</h4>
                <p>Etiquetas con batería e infraestructura de anclas para ubicación continua, cuando saber la zona no basta y se requiere la posición.</p>
            </div>

            <div class="st-case-card">
                <div class="st-case-meta">
                    <span class="st-case-sector">Sensores</span>
                </div>
                <h4>Monitoreo ambiental</h4>
                <p>Registradores inalámbricos de temperatura y humedad para cadena de frío y calidad en almacenes.</p>
            </div>

            <div class="st-case-card">
                <div class="st-case-meta">
                    <span class="st-case-sector">Trabajador conectado</span>
                </div>
                <h4>Gafetes y wearables</h4>
                <p>Dispositivos portados por el trabajador para ubicación, pase de lista y alertas de emergencia en operaciones de alto riesgo.</p>
            </div>

            <div class="st-case-card">
                <div class="st-case-meta">
                    <span class="st-case-sector">Acceso y visión</span>
                </div>
                <h4>Reconocimiento facial y cámaras</h4>
                <p>Identificación sin contacto en accesos y áreas controladas, y detección de EPP con visión artificial.</p>
            </div>

            <div class="st-case-card">
                <div class="st-case-meta">
                    <span class="st-case-sector">LoRaWAN</span>
                </div>
                <h4>Gateways para sitios amplios</h4>
                <p>Cobertura de largo alcance y bajo consumo para patios, redes distribuidas y activos en exteriores.</p>
            </div>

            <div class="st-case-card">
                <div class="st-case-meta">
                    <span class="st-case-sector">QR, NFC y códigos</span>
                </div>
                <h4>Captura desde el celular</h4>
                <p>El punto de entrada de menor costo, que se lee desde cualquier teléfono sin desplegar lectores.</p>
            </div>
        </div>
    </section>

    <!-- Industrias -->
    <section class="container mt-5 mb-5" id="aplicaciones">
        <div class="text-center mb-4">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">Industrias</h2>
            <p class="st-sub">
                Aplicaciones típicas por sector. SmartX cuenta además con soluciones para el sector salud.
            </p>
        </div>

        <div class="apps-grid mt-4">
            <div class="app-card app-bg-1">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartxhub/manufactura.webp" alt="Manufactura">
                <div class="app-text-overlay">
                    <h3>Manufactura</h3>
                    <p>Rastrea producción en proceso, componentes, herramientas y retornables, verifica partes en línea y confirma certificaciones antes de operar una máquina.</p>
                </div>
            </div>

            <div class="app-card app-bg-2">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartxhub/automotriz.webp" alt="Automotriz">
                <div class="app-text-overlay">
                    <h3>Automotriz</h3>
                    <p>Controla empaque retornable y lo concilia contra el ERP, como Nissan Brasil con SAP, o Motherson con 75% menos tiempo de conciliación.</p>
                </div>
            </div>

            <div class="app-card app-bg-3">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartxhub/almacenes-y-distribucion.webp" alt="Almacenes y Distribución">
                <div class="app-text-overlay">
                    <h3>Almacenes y Distribución</h3>
                    <p>Automatiza lecturas en andenes y puertas, verificación de embarques y gestión de patios, sin captura manual.</p>
                </div>
            </div>

            <div class="app-card app-bg-4">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartxhub/petroleo-y-gas.webp" alt="Petróleo y Gas">
                <div class="app-text-overlay">
                    <h3>Petróleo y Gas</h3>
                    <p>Ubica y protege al personal en áreas de riesgo con gafetes de varias radios y pases de lista de emergencia, como en el proyecto de Petrobras.</p>
                </div>
            </div>

            <div class="app-card app-bg-5">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartxhub/mineria.webp" alt="Minería">
                <div class="app-text-overlay">
                    <h3>Minería</h3>
                    <p>Audita activos con códigos QR sin desplegar lectores, como Rio Tinto con auditorías 90% más rápidas, y protege al personal en campo.</p>
                </div>
            </div>

            <div class="app-card app-bg-1">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartxhub/quimica.webp" alt="Química">
                <div class="app-text-overlay">
                    <h3>Química</h3>
                    <p>Seguridad del personal, pase de lista de emergencia, control de acceso por zona y monitoreo ambiental con sensores.</p>
                </div>
            </div>

            <div class="app-card app-bg-2">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartxhub/servicios-publicos-y-agua.webp" alt="Servicios Públicos y Agua">
                <div class="app-text-overlay">
                    <h3>Servicios Públicos y Agua</h3>
                    <p>Inspecciones y rondas digitales, mantenimiento y rastreo de activos distribuidos en instalaciones extensas.</p>
                </div>
            </div>

            <div class="app-card app-bg-3">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartxhub/construccion.webp" alt="Construcción">
                <div class="app-text-overlay">
                    <h3>Construcción</h3>
                    <p>Control de acceso y capacitación del personal, rastreo de herramientas y equipo, y seguridad en obra.</p>
                </div>
            </div>

            <div class="app-card app-bg-4">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartxhub/aeroespacial-y-defensa.webp" alt="Aeroespacial y Defensa">
                <div class="app-text-overlay">
                    <h3>Aeroespacial y Defensa</h3>
                    <p>Trazabilidad RFID de piezas dentro del flujo de producción y gabinetes inteligentes para el préstamo de herramientas, como en Embraer.</p>
                </div>
            </div>

            <div class="app-card app-bg-5">
                <img loading="lazy" src="https://www.logicbus.com.mx/images/smartxhub/gestion-de-instalaciones.webp" alt="Gestión de Instalaciones">
                <div class="app-text-overlay">
                    <h3>Gestión de Instalaciones</h3>
                    <p>Rondas, órdenes de trabajo y mantenimiento preventivo para edificios e instalaciones, con visibilidad de activos y personas.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Casos de Éxito -->
    <section class="container mt-5 mb-5" id="casos">
        <div class="text-center mb-4">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">Casos de Éxito</h2>
            <p class="st-sub">
                Implementaciones documentadas de SmartX HUB en distintos sectores y países.
            </p>
        </div>

        <div class="st-cases-grid mt-4">
            <div class="st-case-card">
                <div class="st-case-meta">
                    <span class="st-case-sector">Minería</span>
                </div>
                <h4>90% más rápidas las auditorías de activos</h4>
                <div class="st-case-client">Rio Tinto</div>
                <p>El rastreo con códigos QR sustituyó un ciclo de auditoría manual en operaciones mineras. Es la entrada de menor costo a la plataforma y la más rápida de comprobar.</p>
            </div>

            <div class="st-case-card">
                <div class="st-case-meta">
                    <span class="st-case-sector">Aeroespacial</span>
                </div>
                <h4>Socio homologado para trazabilidad</h4>
                <div class="st-case-client">Embraer</div>
                <p>Rastreo RFID de piezas en el flujo de producción y gabinete inteligente para el préstamo automatizado de herramientas, aprobado para tecnología pasiva y activa.</p>
            </div>

            <div class="st-case-card">
                <div class="st-case-meta">
                    <span class="st-case-sector">Automotriz</span>
                </div>
                <h4>Retornables integrados con SAP</h4>
                <div class="st-case-client">Nissan Brasil</div>
                <p>Los contenedores retornables se rastrean y concilian contra el ERP, para dimensionar la flota de empaque con lo que realmente circula y no con lo que se compró.</p>
            </div>

            <div class="st-case-card">
                <div class="st-case-meta">
                    <span class="st-case-sector">Servicios profesionales</span>
                </div>
                <h4>Más de 100,000 activos fijos en 18 ubicaciones</h4>
                <div class="st-case-client">PwC</div>
                <p>Más de 100,000 activos fijos gestionados sobre un solo registro, con visibilidad entre sitios.</p>
            </div>

            <div class="st-case-card">
                <div class="st-case-meta">
                    <span class="st-case-sector">Salud</span>
                </div>
                <h4>US$300 mil ahorrados al año</h4>
                <div class="st-case-client">Hospital Albert Einstein</div>
                <p>Rastreo RFID de activos y ropería hospitalaria para reducir pérdidas y ahorrar cada año.</p>
            </div>

            <div class="st-case-card">
                <div class="st-case-meta">
                    <span class="st-case-sector">Cámaras frías</span>
                </div>
                <h4>Exposición al frío medida por RFID</h4>
                <div class="st-case-client">Friato</div>
                <p>3,000 trabajadores con tiempo individual y 7,500 etiquetas en cascos y orejeras. El coordinador recibe el nombre de quien excede su tiempo, no un total.</p>
            </div>
        </div>

        <div class="text-center mt-5 mb-4">
            <a class="btn-circle" href="https://smartxhub.com/case-studies/" target="_blank" rel="noopener noreferrer">
                Ver los 29 casos de éxito
            </a>
        </div>
    </section>

    <!-- Proyecto Paso a Paso -->
    <section class="container mt-5 mb-5" id="proceso">
        <div class="text-center mb-5">
            <h2 class="section-title mx-auto section-title-spaced text-uppercase">Tu proyecto paso a paso</h2>
            <p class="st-sub">
                Se empieza con un flujo y se crece sin reconstruir nada.
            </p>
        </div>

        <!-- Fila 1: Pasos secuenciales numerados (1 al 4) -->
        <div class="row mt-4">
            <div class="col-md-6 col-lg-3 mb-4">
                <article class="product-card h-100 position-relative mt-3">
                    <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">1</div>
                    <h5 class="mt-3 st-step-title">Define alcance y línea base</h5>
                    <p class="mb-0 text-muted st-step-text">Elige un flujo, un sitio y las métricas que ya mides, para que el resultado sea comparable y no anecdótico.</p>
                </article>
            </div>

            <div class="col-md-6 col-lg-3 mb-4">
                <article class="product-card h-100 position-relative mt-3">
                    <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">2</div>
                    <h5 class="mt-3 st-step-title">Pon en marcha el sitio</h5>
                    <p class="mb-0 text-muted st-step-text">Se etiquetan los objetos, se colocan lectores, anclas o gateways y se valida la cobertura antes de depender de ella.</p>
                </article>
            </div>

            <div class="col-md-6 col-lg-3 mb-4">
                <article class="product-card h-100 position-relative mt-3">
                    <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">3</div>
                    <h5 class="mt-3 st-step-title">Configura e integra</h5>
                    <p class="mb-0 text-muted st-step-text">Se definen campos, reglas, umbrales, roles y tableros, y se conectan los endpoints y webhooks que tus sistemas necesiten.</p>
                </article>
            </div>

            <div class="col-md-6 col-lg-3 mb-4">
                <article class="product-card h-100 position-relative mt-3">
                    <div class="position-absolute d-flex justify-content-center align-items-center shadow-sm float-step-num">4</div>
                    <h5 class="mt-3 st-step-title">Mide y expande</h5>
                    <p class="mb-0 text-muted st-step-text">Compara contra tu línea base y activa la siguiente familia de capacidades sobre el mismo núcleo, sin replataformar.</p>
                </article>
            </div>
        </div>

        <!-- Fila 2: Etapas de despliegue -->
        <div class="st-cases-grid mt-5">
            <div class="st-case-card">
                <div class="st-case-meta">
                    <span class="st-case-sector">Etapa 1</span>
                </div>
                <h4>Piloto o prueba de concepto</h4>
                <p>Un área, una clase de activo y una pregunta que hoy no puedes responder, con una medida de éxito acordada de antemano.</p>
            </div>

            <div class="st-case-card">
                <div class="st-case-meta">
                    <span class="st-case-sector">Etapa 2</span>
                </div>
                <h4>Despliegue en un sitio</h4>
                <p>Una planta operando en producción con los procesos que realmente dependen del sistema, y una primera integración, normalmente al ERP.</p>
            </div>

            <div class="st-case-card">
                <div class="st-case-meta">
                    <span class="st-case-sector">Etapa 3</span>
                </div>
                <h4>Despliegue empresarial</h4>
                <p>Varios sitios en una sola plataforma, gobernados de forma central, con variaciones locales resueltas por configuración.</p>
            </div>
        </div>
    </section>

    <!-- Integraciones y Seguridad -->
    <section class="container mt-5 mb-5" id="seguridad">
        <h2 class="section-title text-center text-uppercase">Integraciones y seguridad</h2>

        <div class="d-flex flex-wrap justify-content-center mt-4 st-sec-badges">
            <span class="st-case-sector st-sec-pill">SAP</span>
            <span class="st-case-sector st-sec-pill">Oracle</span>
            <span class="st-case-sector st-sec-pill">IFS</span>
            <span class="st-case-sector st-sec-pill">API REST con más de 1,000 endpoints</span>
            <span class="st-case-sector st-sec-pill">Webhooks firmados</span>
            <span class="st-case-sector st-sec-pill">Ingesta por HTTP, MQTT y SQL</span>
            <span class="st-case-sector st-sec-pill">SSO (SAML 2.0, Azure AD, Google Workspace, LDAP)</span>
            <span class="st-case-sector st-sec-pill">Autenticación en dos pasos</span>
            <span class="st-case-sector st-sec-pill">TLS 1.3</span>
            <span class="st-case-sector st-sec-pill">AES-256-GCM</span>
            <span class="st-case-sector st-sec-pill">Nube, nube privada u on-premise</span>
        </div>

        <p class="text-muted text-center mx-auto mt-4 st-sec-note">
            SmartX HUB opera sobre Google Cloud Platform y no presenta como propias las certificaciones de esa nube. Si tu revisión requiere un marco específico, SmartX responde con lo que puede evidenciar hoy.
        </p>
    </section>

    <!-- Preguntas Frecuentes -->
    <section class="container py-5" id="faqs">
        <h2 class="section-title text-center mx-auto st-faq-heading">
            PREGUNTAS FRECUENTES
        </h2>

        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-8">
                <div class="accordion" id="accordionFAQs">

                    <!-- FAQ 1 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq1">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none st-faq-btn" data-toggle="collapse" href="#collapse1" role="button" aria-expanded="true" aria-controls="collapse1">
                                <span>1. ¿Qué es una plataforma AIoT empresarial y en qué se diferencia de un tablero IoT?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse1" class="collapse show" aria-labelledby="faq1" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                Un tablero IoT visualiza telemetría. Una plataforma AIoT empresarial convierte esa telemetría en acción operativa sobre el mismo registro: una lectura RFID, un evento de sensor o un escaneo de gafete puede actualizar al mismo tiempo la ubicación, la custodia, el estatus, las órdenes de trabajo, las alertas y tu ERP.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 2 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq2">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none collapsed st-faq-btn" data-toggle="collapse" href="#collapse2" role="button" aria-expanded="false" aria-controls="collapse2">
                                <span>2. ¿En qué se diferencia de comprar un RTLS o un CMMS por separado?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse2" class="collapse" aria-labelledby="faq2" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                Un sistema de localización dice dónde está algo y uno de mantenimiento dice qué trabajo toca, pero comprados por separado cada uno tiene su propia lista de activos y su propia versión de la verdad. En SmartX HUB todo comparte un solo registro, así que sumar mantenimiento a un proyecto de rastreo es una decisión de configuración y no un segundo proyecto.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 3 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq3">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none collapsed st-faq-btn" data-toggle="collapse" href="#collapse3" role="button" aria-expanded="false" aria-controls="collapse3">
                                <span>3. ¿Qué tecnologías de identificación y localización soporta?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse3" class="collapse" aria-labelledby="faq3" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                Nueve: RFID UHF (basado en el estándar abierto GS1 EPC), BLE, AoA, UWB, GPS, LoRaWAN, código de barras y QR, NFC y visión artificial. La plataforma es agnóstica al hardware: la tecnología se elige por entorno y por la precisión que cada proceso necesita, zona o submétrica, y no se impone una sola a todo el sitio.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 4 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq4">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none collapsed st-faq-btn" data-toggle="collapse" href="#collapse4" role="button" aria-expanded="false" aria-controls="collapse4">
                                <span>4. ¿Puedo empezar con un solo caso de uso y crecer después?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse4" class="collapse" aria-labelledby="faq4" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                Sí, y es el enfoque recomendado: un flujo en un sitio, medido contra tu línea base. La ruta habitual es piloto, despliegue en un sitio y despliegue empresarial, y nada de lo configurado se desecha al pasar de una etapa a otra.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 5 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq5">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none collapsed st-faq-btn" data-toggle="collapse" href="#collapse5" role="button" aria-expanded="false" aria-controls="collapse5">
                                <span>5. ¿Cómo se integra con mi ERP, WMS, TMS o SCADA?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse5" class="collapse" aria-labelledby="faq5" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                Mediante una API REST de más de 1,000 endpoints documentada con OpenAPI, webhooks salientes con autenticación OAuth2 o llave de API y reintento automático, tres puertos de ingesta para dispositivos (HTTP, MQTT y SQL) y seis canales de notificación. Hay integraciones en operación con SAP, Oracle e IFS. El alcance exacto se confirma según tu versión y los módulos contratados.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 6 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq6">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none collapsed st-faq-btn" data-toggle="collapse" href="#collapse6" role="button" aria-expanded="false" aria-controls="collapse6">
                                <span>6. ¿Puede operar on-premise y cómo se controla el acceso?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse6" class="collapse" aria-labelledby="faq6" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                La plataforma corre en tres modelos: nube operada por SmartX HUB, nube privada en tu propio tenant o centro de datos on-premise, con el mismo código y el mismo modelo de seguridad. El acceso se gobierna con autenticación en dos pasos, inicio de sesión único, doce perfiles de rol, filtros de datos por grupo, control de acceso por campo, aislamiento multiinquilino y bitácora de auditoría.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 7 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq7">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none collapsed st-faq-btn" data-toggle="collapse" href="#collapse7" role="button" aria-expanded="false" aria-controls="collapse7">
                                <span>7. ¿Cómo funciona el mantenimiento predictivo?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse7" class="collapse" aria-labelledby="faq7" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                Combina disparadores de mantenimiento por medidor con detección de anomalías en sensores y un motor de análisis de vibración que usa frecuencias de falla de rodamientos, clasificación por zonas ISO 10816-3 y vida útil restante. Cuando un medidor llega al 100%, la orden de trabajo se crea sola, con un control para evitar duplicados.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 8 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq8">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none collapsed st-faq-btn" data-toggle="collapse" href="#collapse8" role="button" aria-expanded="false" aria-controls="collapse8">
                                <span>8. ¿La seguridad del personal es un producto aparte o parte de la misma plataforma?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse8" class="collapse" aria-labelledby="faq8" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                Es parte de la misma plataforma y del mismo registro. Incluye botón de pánico y detección de hombre caído, pase de lista de emergencia, EPP reutilizable, control de acceso ligado a capacitación y certificaciones, rondas digitales y gestión de incidentes. Al localizar personas, SmartX HUB documenta también las consideraciones de privacidad y consentimiento.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 9 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq9">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none collapsed st-faq-btn" data-toggle="collapse" href="#collapse9" role="button" aria-expanded="false" aria-controls="collapse9">
                                <span>9. ¿Cuánto cuesta?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse9" class="collapse" aria-labelledby="faq9" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                SmartX HUB no publica una lista de precios porque la cotización se arma por despliegue. Las variables que más mueven el número son el número de sitios, los activos y personas a rastrear, los módulos, la tecnología de localización, el hardware, las integraciones, el modelo nube u on-premise y la implementación. Cuéntanos tu alcance y te ayudamos a estimar el orden de magnitud con Logicbus.
                            </div>
                        </div>
                    </div>

                    <!-- FAQ 10 -->
                    <div class="card mb-2 border-0 shadow-sm">
                        <div class="card-header bg-white" id="faq10">
                            <a class="paragraph blue d-flex justify-content-between text-decoration-none collapsed st-faq-btn" data-toggle="collapse" href="#collapse10" role="button" aria-expanded="false" aria-controls="collapse10">
                                <span>10. ¿Tengo que comprar el hardware a SmartX?</span>
                                <i class="fa fa-caret-down" aria-hidden="true"></i>
                            </a>
                        </div>
                        <div id="collapse10" class="collapse" aria-labelledby="faq10" data-parent="#accordionFAQs">
                            <div class="card-body text-muted">
                                No necesariamente. La identificación se basa en estándares abiertos GS1 EPC, por lo que etiquetas y lectores pueden conseguirse de forma competitiva y no solo con el fabricante de la plataforma. Aun así, SmartX HUB cuenta con un portafolio propio de software, wearables, sensores de área y etiquetas de activos.
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <!-- Contacto (Odoo) -->
    <section class="section-blue text-center py-5 mt-5 st-contact-section" id="contacto">
        <div class="container mb-5">
            <h2 class="title text-white mb-3 text-uppercase">Conoce más sobre SmartX Hub</h2>
            <p class="paragraph text-white text-max-800 mx-auto st-contact-lead">
                Comunícate con nuestros ingenieros para encontrar la solución ideal de conectividad y gestión AIoT para tu empresa.
            </p>
            <div class="d-flex justify-content-center flex-wrap mt-4 gap-15">
                <a href="#contacto" class="btn-pill-solid">Solicitar cotización</a>
                <a href="https://tienda.logicbus.com.mx" target="_blank" rel="noopener noreferrer" class="btn-pill-outline">Ver en tienda</a>
            </div>
        </div>

        <div class="container">
            <div class="card shadow-lg border-0 st-contact-card">
                <iframe loading="lazy" title="Atención a clientes Logicbus - Cotizar SmartX Hub" src="https://tienda.logicbus.mx/atencion-a-clientes" allowfullscreen class="st-contact-iframe"></iframe>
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
    <?php echo isset($var_footer) ? $var_footer : ''; ?>
</body>
</html>