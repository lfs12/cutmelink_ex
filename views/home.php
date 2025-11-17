<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cutmelink - Acortador de URLs</title>
    <meta name="description" content="Acorta tus enlaces de forma rápida y sencilla con Cutmelink. Comparte URLs cortas y seguras.">
    <meta property="og:title" content="Cutmelink - Acortador de URLs" />
    <meta property="og:description" content="Acorta tus enlaces de forma rápida y sencilla con Cutmelink." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo htmlspecialchars((isset($config['base_url']) ? $config['base_url'] : '')); ?>" />
    <link rel="canonical" href="<?php echo htmlspecialchars((isset($config['base_url']) ? $config['base_url'] : '')); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            background: linear-gradient(135deg, #4f8cff 0%, #6ee7b7 100%);
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            flex-direction: column;
        }
        header {
            background: rgba(255,255,255,0.95);
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            padding: 2rem 0 1rem 0;
            text-align: center;
        }
        header h1 {
            margin: 0;
            font-size: 2.5rem;
            color: #2563eb;
            letter-spacing: 1px;
        }
        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }
        form {
            background: #fff;
            padding: 2rem 2.5rem;
            border-radius: 1.2rem;
            box-shadow: 0 4px 24px rgba(0,0,0,0.08);
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
            min-width: 320px;
            max-width: 90vw;
        }
        label {
            font-weight: 500;
            color: #2563eb;
        }
        input[type="url"] {
            padding: 0.7rem 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.6rem;
            font-size: 1rem;
            transition: border 0.2s;
        }
        input[type="url"]:focus {
            border: 1.5px solid #2563eb;
            outline: none;
        }
        button {
            background: linear-gradient(90deg, #2563eb 0%, #6ee7b7 100%);
            color: #fff;
            border: none;
            border-radius: 0.6rem;
            padding: 0.8rem 0;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
        }
        button:hover {
            background: linear-gradient(90deg, #1e40af 0%, #34d399 100%);
        }
        .mensaje {
            margin-top: 1.5rem;
            padding: 1rem 1.5rem;
            border-radius: 0.8rem;
            background: #f0fdf4;
            color: #166534;
            font-size: 1.1rem;
            box-shadow: 0 2px 8px rgba(22,101,52,0.04);
            text-align: center;
        }
        .mensaje.error {
            background: #fef2f2;
            color: #b91c1c;
            box-shadow: 0 2px 8px rgba(185,28,28,0.04);
        }
        .url-corta {
            font-weight: bold;
            color: #2563eb;
            word-break: break-all;
        }
        footer {
            background: rgba(255,255,255,0.95);
            text-align: center;
            padding: 1.2rem 0 0.7rem 0;
            font-size: 1rem;
            color: #64748b;
            letter-spacing: 0.5px;
        }
        @media (max-width: 600px) {
            form {
                min-width: 90vw;
                padding: 1.2rem 0.5rem;
            }
            header h1 {
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Acorta tu URL</h1>
    </header>
    <main>
        <form method="post" action="" autocomplete="off">
            <label for="url">URL a acortar:</label>
            <input type="url" id="url" name="url" placeholder="Pega tu URL aquí" required>
            <button type="submit">Acortar</button>
        </form>
        <?php
        $mensaje = '';
        $urlCorta = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['url'])) {
            global $pdo;
            $model = new UrlModel($pdo);
            $originalUrl = trim($_POST['url']);
            if (filter_var($originalUrl, FILTER_VALIDATE_URL)) {
                $hash = $model->create($originalUrl);
                $config = require __DIR__ . '/../config/config.php';
                $urlCorta = htmlspecialchars($config['base_url'] . $hash);
                $mensaje = '<div class="mensaje">Tu URL corta: <span class="url-corta"><a href="' . $urlCorta . '" target="_blank" rel="noopener">' . $urlCorta . '</a></span></div>';
            } else {
                $mensaje = '<div class="mensaje error">La URL ingresada no es válida.</div>';
            }
        }
        if ($mensaje) {
            echo $mensaje;
        }
        ?>
    </main>
    <footer>
        <p>&copy; <?php echo date('Y'); ?> Cutmelink. Todos los derechos reservados.</p>
    </footer>
</body>
</html>
