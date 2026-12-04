<?php
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

if (!empty($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit;
}

require_once __DIR__ . '/includes/csrf.php';

$error = $_SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#173b63">
    <title>Iniciar sesión | <?= e(APP_NAME) ?></title>
    <link rel="stylesheet" href="assets/css/app.css?v=3">
</head>
<body class="login-page">

<main class="login-shell">
    <section class="login-card" aria-labelledby="login-title">

        <div class="brand-mark" aria-hidden="true">
            <svg viewBox="0 0 48 48">
                <path d="M24 3 41 9v13c0 11-7 18-17 23C14 40 7 33 7 22V9L24 3Z"
                      fill="none" stroke="currentColor" stroke-width="2.8"/>
                <path d="m15 24 6 6 13-14"
                      fill="none" stroke="currentColor" stroke-width="3"
                      stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </div>

        <p class="eyebrow">ALCALDÍA DE EL CARMEN DE VIBORAL</p>

        <h1 id="login-title">OBS SANIDAD</h1>

        <p class="login-subtitle">
            Observatorio de Sanidad Municipal
        </p>

        <div class="separator"></div>

        <h2>Bienvenido</h2>
        <p class="muted">Ingresa tus credenciales para continuar</p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error" role="alert">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php" autocomplete="on">
            <input
                type="hidden"
                name="csrf_token"
                value="<?= e(csrf_token()) ?>"
            >

            <div class="login-field">
                <label for="cedula">Cédula</label>

                <div class="input-wrap">
                    <span class="input-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <circle cx="12" cy="8" r="4"/>
                            <path d="M4 21c0-4.2 3.2-7 8-7s8 2.8 8 7"/>
                        </svg>
                    </span>

                    <input
                        id="cedula"
                        name="cedula"
                        type="text"
                        inputmode="numeric"
                        autocomplete="username"
                        maxlength="50"
                        placeholder="Ingresa tu número de cédula"
                        required
                        autofocus
                    >
                </div>
            </div>

            <div class="login-field">
                <label for="password">Contraseña</label>

                <div class="input-wrap">
                    <span class="input-icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24">
                            <rect x="4" y="10" width="16" height="11" rx="2"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3"/>
                        </svg>
                    </span>

                    <input
                        id="password"
                        name="password"
                        type="password"
                        autocomplete="current-password"
                        placeholder="Ingresa tu contraseña"
                        required
                    >

                    <button
                        class="toggle-password"
                        type="button"
                        id="togglePassword"
                        aria-label="Mostrar contraseña"
                        aria-pressed="false"
                    >
                        <svg viewBox="0 0 24 24" aria-hidden="true">
                            <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
            </div>

            <button class="btn-primary" type="submit">
                INICIAR SESIÓN
                <span aria-hidden="true">→</span>
            </button>
        </form>

        <p class="login-footer">
            Sistema de gestión de inspección y vigilancia sanitaria
        </p>

    </section>
</main>

<script src="assets/js/app.js?v=3"></script>
</body>
</html>