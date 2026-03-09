<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($titulo) ? $titulo . ' - ' . APP_NAME : APP_NAME; ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo ViewHelper::asset('css/app.css'); ?>">
    <?php if (isset($cssAdicional)): ?>
        <?php foreach ($cssAdicional as $css): ?>
            <link rel="stylesheet" href="<?php echo $css; ?>">
        <?php endforeach; ?>
    <?php endif; ?>
</head>
<body class="cas-body">
    <header class="cas-header">
        <div class="cas-header-content">
            <h1 class="visually-hidden">Acceso a sistemas - CAS -</h1>
            <a href="/">
                <img id="cas-logo" class="cas-logo" alt="Portal Santa Fe" src="https://www.santafe.gov.ar/assets/standard/images/marca-footer.png">
            </a>
        </div>
    </header>

    <div class="cas-main-content">
        <main class="contenedor mdc-card">
            <?php if (isset($contenido)): ?>
                <?php echo $contenido; ?>
            <?php endif; ?>
        </main>
    </div>

    <footer class="cas-footer">
        <span id="copyright" class="footer-texto">Atribución-CompartirIgual 2.5 Argentina</span>
        <img src="https://www.santafe.gov.ar/assets/standard/images/santafe-gris.png" alt="logo Santa Fe provincia">
        <span class="footer-texto">
            <p>Atención telefónica: 0800-777-0801</p>
            <p>Lunes a viernes de 8 a 18 hs</p>
        </span>
        <div style="width: 100%; text-align: center; font-size: 0.75rem; color: #888; margin-top: 15px;">
            * Aclaración: Esta página se hizo exclusivamente con fines educativos y no tiene ninguna relación oficial con el Gobierno de la Provincia de Santa Fe.
        </div>
    </footer>

    <script src="<?php echo ViewHelper::asset('js/app.js'); ?>"></script>
    <?php if (isset($jsAdicional)): ?>
        <?php foreach ($jsAdicional as $js): ?>
            <script src="<?php echo $js; ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
