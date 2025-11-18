<?php
session_start();
require_once __DIR__ . '/../models/UrlModel.php';
global $pdo;
$model = new UrlModel($pdo);
$total = $model->getTotalCount();
$active = $model->getActiveCount();
$clicks = $model->getTotalClicks();

$mensaje = '';
$clearInput = false;

// Procesamiento seguro POST/Redirect/GET
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['url'])) {
    $originalUrl = trim($_POST['url']);
    if (filter_var($originalUrl, FILTER_VALIDATE_URL)) {
        $hash = $model->create($originalUrl);
        $config = require __DIR__ . '/../config/config.php';
        $urlCorta = htmlspecialchars($config['base_url'] . $hash);
        $_SESSION['mensaje'] = '<div class="mensaje">Your short URL: <span class="url-corta"><a href="' . $urlCorta . '" target="_blank" rel="noopener">' . $urlCorta . '</a></span> <button class="copy-btn" type="button" data-url="' . $urlCorta . '">Copy</button></div>';
        $_SESSION['clearInput'] = true;
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit;
    } else {
        $_SESSION['mensaje'] = '<div class="mensaje error">The entered URL is not valid.</div>';
        $_SESSION['clearInput'] = false;
        header("Location: " . $_SERVER['REQUEST_URI']);
        exit;
    }
}
if (isset($_SESSION['mensaje'])) {
    $mensaje = $_SESSION['mensaje'];
    $clearInput = $_SESSION['clearInput'];
    unset($_SESSION['mensaje'], $_SESSION['clearInput']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cutlx - URL Shortener</title>
    <meta name="description" content="Shorten your links quickly and easily with Cutlx. Share short and secure URLs.">
    <meta property="og:title" content="Cutlx - URL Shortener" />
    <meta property="og:description" content="Shorten your links quickly and easily with Cutlx." />
    <meta property="og:type" content="website" />
    <meta property="og:url" content="<?php echo htmlspecialchars((isset($config['base_url']) ? $config['base_url'] : '')); ?>" />
    <link rel="canonical" href="<?php echo htmlspecialchars((isset($config['base_url']) ? $config['base_url'] : '')); ?>" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            background: linear-gradient(120deg, #2563eb 0%, #6ee7b7 100%);
            min-height: 100vh;
            margin: 0;
            font-family: 'Segoe UI', Arial, sans-serif;
            display: flex;
            flex-direction: column;
        }
        header {
            background: rgba(255,255,255,0.97);
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            padding: 1.2rem 0 0.7rem 0;
            text-align: center;
        }
        header h1 {
            margin: 0;
            font-size: 2rem;
            color: #2563eb;
            letter-spacing: 1px;
            font-weight: 700;
        }
        .stats {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            margin: 0.5rem 0 0.2rem 0;
            font-size: 0.95rem;
        }
        .stat {
            background: #f1f5f9;
            border-radius: 0.6rem;
            padding: 0.5rem 1rem;
            color: #2563eb;
            box-shadow: 0 1px 4px rgba(37,99,235,0.07);
            font-weight: 500;
            min-width: 90px;
            text-align: center;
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
            padding: 1.2rem 1.2rem;
            border-radius: 1rem;
            box-shadow: 0 2px 16px rgba(0,0,0,0.10);
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
            min-width: 260px;
            max-width: 95vw;
            margin-top: 0.5rem;
        }
        label {
            font-weight: 500;
            color: #2563eb;
            font-size: 1rem;
            margin-bottom: 0.2rem;
        }
        input[type="url"] {
            padding: 0.6rem 0.9rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.5rem;
            font-size: 1rem;
            transition: border 0.2s;
            box-shadow: 0 1px 4px rgba(37,99,235,0.04);
        }
        input[type="url"]:focus {
            border: 1.5px solid #2563eb;
            outline: none;
            background: #f0f9ff;
        }
        button {
            background: linear-gradient(90deg, #2563eb 0%, #6ee7b7 100%);
            color: #fff;
            border: none;
            border-radius: 0.5rem;
            padding: 0.7rem 0;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: background 0.2s;
            margin-top: 0.2rem;
        }
        button:hover {
            background: linear-gradient(90deg, #1e40af 0%, #34d399 100%);
        }
        .mensaje {
            margin-top: 1rem;
            padding: 0.7rem 1rem;
            border-radius: 0.7rem;
            background: #f0fdf4;
            color: #166534;
            font-size: 1rem;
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
        .copy-btn {
            margin-left: 0.5rem;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 0.4rem;
            padding: 0.3rem 0.7rem;
            font-size: 0.95rem;
            cursor: pointer;
            transition: background 0.2s;
        }
        .copy-btn:hover {
            background: #1e40af;
        }
        footer {
            background: rgba(255,255,255,0.97);
            text-align: center;
            padding: 0.8rem 0 0.5rem 0;
            font-size: 0.95rem;
            color: #64748b;
            letter-spacing: 0.5px;
        }
        @media (max-width: 600px) {
            form {
                min-width: 95vw;
                padding: 0.8rem 0.3rem;
            }
            header h1 {
                font-size: 1.2rem;
            }
            .stats {
                flex-direction: column;
                gap: 0.5rem;
            }
        }
    </style>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const urlInput = document.getElementById('url');
            if (urlInput) urlInput.focus();

            urlInput.addEventListener('paste', function(e) {
                setTimeout(() => urlInput.value = urlInput.value.trim(), 10);
            });

            urlInput.addEventListener('drop', function(e) {
                e.preventDefault();
                const data = e.dataTransfer.getData('text');
                urlInput.value = data.trim();
                urlInput.dispatchEvent(new Event('input', { bubbles: true }));
            });

            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('copy-btn')) {
                    const url = e.target.getAttribute('data-url');
                    navigator.clipboard.writeText(url).then(() => {
                        e.target.textContent = 'Copied!';
                        e.target.disabled = true;
                        setTimeout(() => {
                            e.target.textContent = 'Copy';
                            e.target.disabled = false;
                        }, 1200);
                    });
                }
            });
        });
    </script>
</head>
<body>
    <header>
        <h1>Shorten your URL</h1>
        <div class="stats">
            <div class="stat">Total URLs<br><b><?php echo $total; ?></b></div>
            <div class="stat">Active<br><b><?php echo $active; ?></b></div>
            <div class="stat">Clicks<br><b><?php echo $clicks; ?></b></div>
        </div>
    </header>
    <main>
        <form method="post" action="" autocomplete="off">
            <label for="url">Paste, drag or type your URL:</label>
            <input type="url" id="url" name="url" placeholder="Paste your URL here" required value="<?php echo isset($_POST['url']) ? htmlspecialchars($_POST['url']) : ''; ?>">
            <button type="submit">Shorten</button>
        </form>
        <?php
        if ($mensaje) {
            echo $mensaje;
        }
        ?>
        <?php if ($clearInput): ?>
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const urlInput = document.getElementById('url');
                if (urlInput) urlInput.value = '';
            });
        </script>
        <?php endif; ?>
    </main>
    <footer>
        <p>&copy; <?php echo date('Y'); ?> Cutlx. All rights reserved.</p>
    </footer>
</body>
</html>
