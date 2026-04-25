<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar Sesión — Centro Estética</title>
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body class="login">

<div class="login-card">
    <h1>Centro Estética</h1>
    <p class="subtitulo">Ingresa tus credenciales para continuar</p>

    <?php if (isset($_GET['error'])): ?>
        <?php if ($_GET['error'] === 'credenciales'): ?>
            <div class="alerta">Usuario o contraseña incorrectos.</div>
        <?php elseif ($_GET['error'] === 'campos_vacios'): ?>
            <div class="alerta">Por favor completa todos los campos.</div>
        <?php elseif ($_GET['error'] === 'sin_sesion'): ?>
            <div class="alerta">Debes iniciar sesión para continuar.</div>
        <?php endif; ?>
    <?php endif; ?>

    <form action="index.php?action=login_post" method="POST">
        <div class="campo">
            <label for="identificador">Usuario o Código</label>
            <input
                type="text"
                id="identificador"
                name="identificador"
                placeholder=""
                autocomplete="username"
                required
            >
        </div>

        <div class="campo">
            <label for="clave">Contraseña</label>
            <input
                type="password"
                id="clave"
                name="clave"
                placeholder=""
                autocomplete="current-password"
                required
            >
        </div>

        <button type="submit" class="btn-login">Ingresar</button>
    </form>
</div>

</body>
</html>