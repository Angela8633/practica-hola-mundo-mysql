<?php
$host = getenv('DB_HOST') ?: 'db';
$database = getenv('DB_NAME') ?: 'practica_db';
$user = getenv('DB_USER') ?: 'practica_user';
$password = getenv('DB_PASSWORD') ?: 'practica_pass';

$message = 'Hola mundo';
$status = 'Conectando a MySQL...';
$visitCount = null;
$error = null;

try {
    $dsn = "mysql:host={$host};dbname={$database};charset=utf8mb4";
    $pdo = new PDO($dsn, $user, $password, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    $pdo->exec(
        'CREATE TABLE IF NOT EXISTS visitas (
            id INT AUTO_INCREMENT PRIMARY KEY,
            fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )'
    );
    $pdo->exec('INSERT INTO visitas () VALUES ()');

    $visitCount = (int) $pdo->query('SELECT COUNT(*) AS total FROM visitas')->fetch()['total'];
    $status = 'Conexion exitosa a MySQL';
} catch (Throwable $exception) {
    $status = 'No se pudo conectar a MySQL';
    $error = $exception->getMessage();
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Hola mundo con MySQL</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #1f2937;
        }

        main {
            width: min(92vw, 560px);
            padding: 32px;
            border: 1px solid #dbe3ef;
            border-radius: 8px;
            background: #ffffff;
            box-shadow: 0 12px 32px rgba(31, 41, 55, 0.08);
        }

        h1 {
            margin: 0 0 12px;
            font-size: 2rem;
        }

        p {
            margin: 10px 0;
            line-height: 1.5;
        }

        .ok {
            color: #047857;
            font-weight: 700;
        }

        .error {
            color: #b91c1c;
            font-weight: 700;
        }

        code {
            display: block;
            margin-top: 12px;
            padding: 12px;
            border-radius: 6px;
            background: #f3f4f6;
            overflow-wrap: anywhere;
        }
    </style>
</head>
<body>
    <main>
        <h1><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></h1>
        <p class="<?= $error === null ? 'ok' : 'error' ?>">
            <?= htmlspecialchars($status, ENT_QUOTES, 'UTF-8') ?>
        </p>

        <?php if ($visitCount !== null): ?>
            <p>La aplicacion ha registrado <?= $visitCount ?> visita(s) en la base de datos.</p>
        <?php endif; ?>

        <?php if ($error !== null): ?>
            <code><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></code>
        <?php endif; ?>
    </main>
</body>
</html>
