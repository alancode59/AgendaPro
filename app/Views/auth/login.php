<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
    <style>
        body {
            font-family: system-ui, sans-serif;
            background: #FAF8FF;
            display: grid;
            place-items: center;
            min-height: 100vh;
            margin: 0;
        }

        form {
            background: #fff;
            padding: 32px;
            border-radius: 16px;
            border: 1px solid #E8E2F4;
            width: 100%;
            max-width: 340px;
        }

        label {
            display: block;
            margin-bottom: 16px;
            font-size: 14px;
            color: #5F5677;
        }

        input {
            display: block;
            width: 100%;
            box-sizing: border-box;
            margin-top: 6px;
            padding: 10px;
            border: 1px solid #D6CCEC;
            border-radius: 8px;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 11px;
            background: #6A35CF;
            color: #fff;
            border: 0;
            border-radius: 8px;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
        }

        .error {
            background: #FCEBF0;
            color: #9F1D47;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 16px;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <form method="post" action="<?= site_url('login') ?>">
        <?= csrf_field() ?>
        <h1>Inicia sesión</h1>

        <?php if ($error = session()->getFlashdata('error')): ?>
            <div class="error"><?= esc($error) ?></div>
        <?php endif ?>

        <label>Correo
            <input type="email" name="email" value="<?= esc(old('email')) ?>" required autofocus>
        </label>
        <label>Contraseña
            <input type="password" name="password" required>
        </label>
        <button>Entrar</button>
    </form>
</body>

</html>