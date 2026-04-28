<?php

$errors = [];
$data = null;

// Procesar el formulario cuando se envía
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // 1. Sanitización y recolección de datos
    $company_name = trim($_POST['company_name'] ?? '');
    $description = trim($_POST['description'] ?? '');

    // Validar secciones
    $raw_sections = $_POST['sections'] ?? [];
    $valid_sections = ['about', 'gallery', 'contact'];
    $sections = is_array($raw_sections) ? array_intersect($raw_sections, $valid_sections) : [];

    // Validar color principal (formato HEX)
    $theme_color = $_POST['theme_color'] ?? '#4f46e5';
    if (!preg_match('/^#[a-fA-F0-9]{6}$/', $theme_color)) {
        $theme_color = '#4f46e5';
    }

    // Validar fuente
    $valid_fonts = [
        "'Arial', sans-serif" => 'Arial',
        "'Georgia', serif" => 'Georgia',
        "'Verdana', sans-serif" => 'Verdana',
        "'Tahoma', sans-serif" => 'Tahoma',
        "'Trebuchet MS', sans-serif" => 'Trebuchet MS'
    ];
    $font_family = $_POST['font_family'] ?? "'Arial', sans-serif";
    if (!array_key_exists($font_family, $valid_fonts)) {
        $font_family = "'Arial', sans-serif";
    }

    // Validar modo oscuro/claro
    $theme_mode = $_POST['theme_mode'] ?? 'light';
    if (!in_array($theme_mode, ['light', 'dark'])) {
        $theme_mode = 'light';
    }

    // 2. Validaciones obligatorias
    if (empty($company_name)) {
        $errors[] = "El nombre de la empresa es obligatorio.";
    }
    if (empty($description)) {
        $errors[] = "La descripción de la empresa es obligatoria.";
    }

    // 3. Procesar imagen
    $logo_base64 = '';
    if (isset($_FILES['logo']) && $_FILES['logo']['error'] === UPLOAD_ERR_OK) {
        $file_tmp = $_FILES['logo']['tmp_name'];

        // Verificar que sea realmente una imagen
        $file_type = mime_content_type($file_tmp);
        if ($file_type && strpos($file_type, 'image/') === 0) {
            $logo_data = file_get_contents($file_tmp);
            $logo_base64 = 'data:' . $file_type . ';base64,' . base64_encode($logo_data);
        } else {
            $errors[] = "El archivo subido para el logotipo no es una imagen válida.";
        }
    } elseif (isset($_FILES['logo']) && $_FILES['logo']['error'] !== UPLOAD_ERR_NO_FILE) {
        $errors[] = "Hubo un error al subir el logotipo.";
    }

    // 4. Si no hay errores, preparar los datos para renderizar la página
    if (empty($errors)) {
        $data = [
            'company_name' => htmlspecialchars($company_name),
            'description' => htmlspecialchars($description),
            'logo' => $logo_base64,
            'sections' => $sections,
            'theme_color' => htmlspecialchars($theme_color),
            'font_family' => htmlspecialchars($font_family),
            'theme_mode' => htmlspecialchars($theme_mode),
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $data ? $data['company_name'] . " - Inicio" : "Generador Corporativo" ?></title>

    <style>
        /* =========================================
           VARIABLES CSS DINÁMICAS
           ========================================= */
        :root {
            /* Variables configurables */
            --theme-color:
                <?= $data ? $data['theme_color'] : '#4f46e5' ?>
            ;
            --font-family:
                <?= $data ? $data['font_family'] : "'Segoe UI', Roboto, Helvetica, Arial, sans-serif" ?>
            ;

            /* Variables de modo (Claro por defecto para formulario) */
            <?php
            $mode = $data ? $data['theme_mode'] : 'light';
            if ($mode === 'dark'):
                ?>
                --bg-color: #0f172a;
                --surface-color: #1e293b;
                --text-primary: #f8fafc;
                --text-secondary: #94a3b8;
                --border-color: #334155;
                --shadow-color: rgba(0, 0, 0, 0.3);
                --input-bg: #0f172a;
            <?php else: ?>
                --bg-color: #f8fafc;
                --surface-color: #ffffff;
                --text-primary: #0f172a;
                --text-secondary: #64748b;
                --border-color: #e2e8f0;
                --shadow-color: rgba(0, 0, 0, 0.05);
                --input-bg: #ffffff;
            <?php endif; ?>
        }

        /* =========================================
           ESTILOS GLOBALES
           ========================================= */
        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-family);
            background-color: var(--bg-color);
            color: var(--text-primary);
            margin: 0;
            padding: 0;
            line-height: 1.6;
            transition: background-color 0.3s, color 0.3s;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            margin-top: 0;
            color: var(--text-primary);
        }

        a {
            text-decoration: none;
            color: var(--theme-color);
            transition: filter 0.2s;
        }

        a:hover {
            filter: brightness(0.8);
        }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .btn {
            display: inline-block;
            padding: 14px 28px;
            background-color: var(--theme-color);
            color: #ffffff !important;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s, filter 0.2s;
            text-align: center;
            font-family: inherit;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 16px var(--shadow-color);
            filter: brightness(1.1);
        }

        /* =========================================
           VISTA 1: FORMULARIO DE CONFIGURACIÓN
           ========================================= */
        .config-wrapper {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            background: linear-gradient(135deg, var(--bg-color) 0%, var(--border-color) 100%);
        }

        .config-card {
            background: var(--surface-color);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 20px 40px var(--shadow-color);
            width: 100%;
            max-width: 800px;
        }

        .config-card h2 {
            text-align: center;
            margin-bottom: 10px;
            color: var(--theme-color);
            font-size: 2rem;
        }

        .config-card p.subtitle {
            text-align: center;
            color: var(--text-secondary);
            margin-bottom: 30px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .form-group {
            margin-bottom: 24px;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: var(--text-primary);
        }

        .form-control {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            background: var(--input-bg);
            color: var(--text-primary);
            font-family: inherit;
            font-size: 1rem;
            transition: border-color 0.2s, box-shadow 0.2s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--theme-color);
            box-shadow: 0 0 0 3px rgba(0, 0, 0, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 120px;
        }

        input[type="color"].form-control {
            padding: 4px;
            height: 48px;
            cursor: pointer;
        }

        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            background: var(--input-bg);
            padding: 15px;
            border-radius: 8px;
            border: 1px solid var(--border-color);
        }

        .checkbox-label {
            display: flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            color: var(--text-secondary);
            font-weight: 500;
        }

        .checkbox-label input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--theme-color);
        }

        .error-box {
            background: #fee2e2;
            color: #991b1b;
            padding: 16px;
            border-radius: 8px;
            margin-bottom: 24px;
            border: 1px solid #f87171;
        }

        .error-box ul {
            margin: 0;
            padding-left: 20px;
        }

        @media (max-width: 600px) {
            .form-grid {
                grid-template-columns: 1fr;
            }

            .form-group.full-width {
                grid-column: 1 / -1;
            }
        }

        /* =========================================
           VISTA 2: PÁGINA CORPORATIVA GENERADA
           ========================================= */
        .navbar {
            padding: 20px 0;
            background: var(--surface-color);
            box-shadow: 0 2px 10px var(--shadow-color);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .navbar .container {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-primary);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .navbar-brand img {
            height: 40px;
            width: auto;
            border-radius: 6px;
        }

        .navbar-nav {
            display: flex;
            gap: 24px;
        }

        .navbar-nav a {
            font-weight: 500;
            color: var(--text-secondary);
        }

        .navbar-nav a:hover {
            color: var(--theme-color);
        }

        @media (max-width: 768px) {
            .navbar-nav {
                display: none;
            }
        }

        /* Hero Section */
        .hero {
            padding: 120px 20px;
            text-align: center;
            background: linear-gradient(to bottom, var(--surface-color), var(--bg-color));
            border-bottom: 1px solid var(--border-color);
        }

        .hero img.hero-logo {
            max-height: 140px;
            border-radius: 16px;
            margin-bottom: 30px;
            box-shadow: 0 10px 25px var(--shadow-color);
        }

        .hero h1 {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 20px;
            letter-spacing: -1px;
            line-height: 1.2;
        }

        .hero h1 span {
            color: var(--theme-color);
        }

        .hero p {
            font-size: 1.25rem;
            color: var(--text-secondary);
            max-width: 700px;
            margin: 0 auto 40px;
        }

        /* Secciones Generales */
        .section {
            padding: 100px 20px;
        }

        .section-alt {
            background: var(--surface-color);
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 60px;
        }

        .section-title::after {
            content: '';
            display: block;
            width: 60px;
            height: 4px;
            background: var(--theme-color);
            margin: 20px auto 0;
            border-radius: 2px;
        }

        /* About Section */
        .about-content {
            max-width: 800px;
            margin: 0 auto;
            text-align: center;
            font-size: 1.15rem;
            color: var(--text-secondary);
        }

        .about-content p {
            margin-bottom: 20px;
        }

        /* Gallery Section */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 30px;
        }

        .gallery-card {
            border-radius: 12px;
            overflow: hidden;
            background: var(--surface-color);
            box-shadow: 0 4px 15px var(--shadow-color);
            transition: transform 0.3s;
        }

        .gallery-card:hover {
            transform: translateY(-8px);
        }

        .gallery-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
            transition: transform 0.5s;
        }

        .gallery-card:hover img {
            transform: scale(1.05);
        }

        /* Contact Section */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            max-width: 1000px;
            margin: 0 auto;
        }

        @media (max-width: 768px) {
            .contact-grid {
                grid-template-columns: 1fr;
            }
        }

        .contact-info {
            padding: 40px;
            background: var(--surface-color);
            border-radius: 16px;
            box-shadow: 0 10px 30px var(--shadow-color);
            border: 1px solid var(--border-color);
        }

        .contact-info h3 {
            font-size: 1.5rem;
            margin-bottom: 24px;
            color: var(--theme-color);
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
            gap: 15px;
            margin-bottom: 20px;
            color: var(--text-secondary);
        }

        .contact-item span.icon {
            font-size: 1.2rem;
        }

        /* Footer */
        .footer {
            padding: 40px 20px;
            text-align: center;
            background: var(--surface-color);
            color: var(--text-secondary);
        }
    </style>
</head>

<body>

    <?php if ($data === null): ?>
        <!-- =======================================================
         VISTA 1: FORMULARIO
         ======================================================= -->
        <div class="config-wrapper">
            <div class="config-card">
                <h2>¡Configura tu página a tu gusto!</h2>
                <p class="subtitle">Introduce los datos de tu empresa para generar tu página web automáticamente.</p>

                <?php if (!empty($errors)): ?>
                    <div class="error-box">
                        <strong>Por favor, corrige los siguientes errores:</strong>
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="" enctype="multipart/form-data">

                    <div class="form-grid">
                        <div class="form-group full-width">
                            <label class="form-label" for="company_name">Nombre de la empresa *</label>
                            <input type="text" id="company_name" name="company_name" class="form-control"
                                value="<?= htmlspecialchars($_POST['company_name'] ?? '') ?>" placeholder="Ej. Acme Corp"
                                required>
                        </div>

                        <div class="form-group full-width">
                            <label class="form-label" for="description">Descripción (Hero) *</label>
                            <textarea id="description" name="description" class="form-control"
                                placeholder="Escribe el texto principal de presentación..."
                                required><?= htmlspecialchars($_POST['description'] ?? '') ?></textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="logo">Logotipo de la empresa</label>
                            <input type="file" id="logo" name="logo" class="form-control" accept="image/*">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="theme_color">Color principal de la web</label>
                            <input type="color" id="theme_color" name="theme_color" class="form-control"
                                value="<?= htmlspecialchars($_POST['theme_color'] ?? '#4f46e5') ?>">
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="font_family">Fuente para los párrafos</label>
                            <select id="font_family" name="font_family" class="form-control">
                                <option value="'Arial', sans-serif">Arial</option>
                                <option value="'Georgia', serif">Georgia</option>
                                <option value="'Verdana', sans-serif">Verdana</option>
                                <option value="'Tahoma', sans-serif">Tahoma</option>
                                <option value="'Trebuchet MS', sans-serif">Trebuchet MS</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="theme_mode">Modo de diseño</label>
                            <select id="theme_mode" name="theme_mode" class="form-control">
                                <option value="light">Claro</option>
                                <option value="dark">Oscuro</option>
                            </select>
                        </div>

                        <div class="form-group full-width">
                            <label class="form-label">Secciones visibles en la página</label>
                            <div class="checkbox-group">
                                <label class="checkbox-label">
                                    <input type="checkbox" name="sections[]" value="about" checked> Quienes Somos
                                </label>
                                <label class="checkbox-label">
                                    <input type="checkbox" name="sections[]" value="gallery" checked> Galería
                                </label>
                                <label class="checkbox-label">
                                    <input type="checkbox" name="sections[]" value="contact" checked> Contacto
                                </label>
                            </div>
                        </div>

                        <div class="form-group full-width" style="text-align: right; margin-top: 10px;">
                            <button type="submit" class="btn" style="width: 100%; padding: 16px; font-size: 1.1rem;">
                                Generar página web
                            </button>
                        </div>
                    </div>

                </form>
            </div>
        </div>

    <?php else: ?>
        <!-- =======================================================
         VISTA 2: PÁGINA CORPORATIVA GENERADA
         ======================================================= -->

        <!-- Navegación -->
        <nav class="navbar">
            <div class="container">
                <a href="#" class="navbar-brand">
                    <?php if ($data['logo']): ?>
                        <img src="<?= $data['logo'] ?>" alt="Logotipo">
                    <?php endif; ?>
                    <span><?= $data['company_name'] ?></span>
                </a>
                <div class="navbar-nav">
                    <?php if (in_array('about', $data['sections'])): ?>
                        <a href="#about">Quienes Somos</a>
                    <?php endif; ?>
                    <?php if (in_array('gallery', $data['sections'])): ?>
                        <a href="#gallery">Galería</a>
                    <?php endif; ?>
                    <?php if (in_array('contact', $data['sections'])): ?>
                        <a href="#contact">Contacto</a>
                    <?php endif; ?>
                </div>
            </div>
        </nav>

        <!-- Header / Hero -->
        <header class="hero">
            <div class="container">
                <?php if ($data['logo']): ?>
                    <img src="<?= $data['logo'] ?>" alt="Logotipo" class="hero-logo">
                <?php endif; ?>
                <h1><?= $data['company_name'] ?></h1>
                <p><?= nl2br($data['description']) ?></p>
                <a href="#about" class="btn">Conocer más</a>
            </div>
        </header>

        <!-- Sección: Quienes Somos -->
        <?php if (in_array('about', $data['sections'])): ?>
            <section id="about" class="section section-alt">
                <div class="container">
                    <h2 class="section-title">Quienes Somos</h2>
                    <div class="about-content">
                        <p>En <strong><?= $data['company_name'] ?></strong>, nos dedicamos a ofrecer soluciones innovadoras y de
                            alta calidad para satisfacer las necesidades de nuestros clientes. Años de experiencia nos respaldan
                            como líderes en nuestro sector.</p>
                        <p>Nuestra misión es aportar valor y construir relaciones duraderas, manteniendo siempre el compromiso
                            con la excelencia y la sostenibilidad en todo lo que hacemos.</p>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- Sección: Galería -->
        <?php if (in_array('gallery', $data['sections'])): ?>
            <section id="gallery" class="section">
                <div class="container">
                    <h2 class="section-title">Nuestra Galería</h2>
                    <div class="gallery-grid">
                        <?php for ($i = 1; $i <= 6; $i++): ?>
                            <div class="gallery-card">
                                <!-- Placeholder de imágenes usando picsum -->
                                <img src="https://picsum.photos/seed/<?= md5($data['company_name'] . $i) ?>/600/400"
                                    alt="Imagen de galería <?= $i ?>">
                            </div>
                        <?php endfor; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- Sección: Contacto -->
        <?php if (in_array('contact', $data['sections'])): ?>
            <section id="contact" class="section section-alt">
                <div class="container">
                    <h2 class="section-title">Contacto</h2>
                    <div class="contact-grid">
                        <div class="contact-info">
                            <h3>Información de contacto</h3>
                            <div class="contact-item">
                                <span class="icon">📍</span>
                                <span>Calle Principal 123, Ciudad<br>País, Código Postal 10000</span>
                            </div>
                            <div class="contact-item">
                                <span class="icon">📞</span>
                                <span>+34 900 123 456</span>
                            </div>
                            <div class="contact-item">
                                <span class="icon">✉️</span>
                                <span>contacto@<?= strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $data['company_name'])) ?>.com</span>
                            </div>
                        </div>

                        <div class="contact-form">
                            <form onsubmit="event.preventDefault(); alert('Mensaje enviado. (Demo)');">
                                <div class="form-group">
                                    <label class="form-label" for="c_name">Nombre completo</label>
                                    <input type="text" id="c_name" class="form-control" placeholder="Tu nombre" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="c_email">Correo electrónico</label>
                                    <input type="email" id="c_email" class="form-control" placeholder="tu@email.com" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label" for="c_message">Mensaje</label>
                                    <textarea id="c_message" class="form-control" placeholder="¿En qué podemos ayudarte?"
                                        required></textarea>
                                </div>
                                <button type="submit" class="btn">Enviar Mensaje</button>
                            </form>
                        </div>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- Footer -->
        <footer class="footer">
            <p>&copy; <?= date('Y') ?>     <?= $data['company_name'] ?>. Todos los derechos reservados.</p>
        </footer>

    <?php endif; ?>

</body>

</html>