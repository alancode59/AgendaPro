<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#6A35CF">
    <title>Iniciar sesión | Agenda clínica</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css?v=1') ?>">
</head>

<body class="bg-white">
    <div class="grid min-h-screen lg:grid-cols-[1.05fr_1fr]">

        <!-- Lado de marca: una semana de agenda dibujada con bloques -->
        <section class="relative hidden overflow-hidden bg-uva-900 p-12 text-white lg:flex lg:flex-col" aria-hidden="true">
            <div class="flex items-center gap-3">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-white/10 ring-1 ring-white/20">
                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M8 2v3M16 2v3M3.5 9h17M12 12.5v5M9.5 15h5" />
                        <rect x="3" y="3.5" width="18" height="18" rx="4" />
                    </svg>
                </span>
                <span class="font-display text-lg font-semibold">Agenda clínica</span>
            </div>

            <div class="relative my-auto">
                <div class="grid grid-cols-5 gap-3 text-[13px]">
                    <?php
                    $dias = ['Lun', 'Mar', 'Mié', 'Jue', 'Vie'];
                    $bloques = [
                        [[1, 2, 'bg-uva-300/25'], [4, 1, 'bg-white/90'], [6, 2, 'bg-uva-300/25']],
                        [[0, 1, 'bg-uva-300/25'], [2, 2, 'bg-uva-200/20'], [5, 1, 'bg-uva-300/25']],
                        [[1, 1, 'bg-uva-300/25'], [3, 3, 'bg-uva-400/40'], [7, 1, 'bg-uva-300/25']],
                        [[0, 2, 'bg-uva-200/20'], [4, 1, 'bg-uva-300/25'], [6, 1, 'bg-uva-500/50']],
                        [[2, 1, 'bg-uva-300/25'], [3, 2, 'bg-uva-300/25'], [6, 2, 'bg-uva-400/40']],
                    ];
                    foreach ($dias as $i => $d): ?>
                        <div>
                            <div class="mb-3 text-white/60"><?= $d ?></div>
                            <div class="relative h-[340px] rounded-xl bg-white/[.04] ring-1 ring-white/10">
                                <?php foreach ($bloques[$i] as [$fila, $alto, $clase]): ?>
                                    <div class="absolute inset-x-1.5 rounded-md <?= $clase ?>" style="top:<?= 6 + $fila * 41 ?>px;height:<?= $alto * 41 - 6 ?>px"></div>
                                <?php endforeach ?>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>

            <p class="max-w-md font-display text-[28px] font-medium leading-snug">
                La agenda del día, la ficha de cada consulta y el seguimiento de tus pacientes, en un solo lugar.
            </p>
        </section>

        <!-- Formulario -->
        <section class="flex items-center justify-center px-6 py-12">
            <form method="post" action="<?= site_url('login') ?>" class="w-full max-w-sm">
                <?= csrf_field() ?>
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="grid h-10 w-10 place-items-center rounded-xl bg-uva-600 text-white">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M8 2v3M16 2v3M3.5 9h17M12 12.5v5M9.5 15h5" />
                            <rect x="3" y="3.5" width="18" height="18" rx="4" />
                        </svg>
                    </span>
                    <span class="font-display text-lg font-semibold">Agenda clínica</span>
                </div>

                <h1 class="titulo-pagina">Inicia sesión</h1>
                <p class="subtitulo-pagina mb-8">Entra con tu correo institucional.</p>

                <?php if ($e = session()->getFlashdata('error')): ?>
                    <div role="alert" class="mb-5 rounded-lg border border-rose-200 bg-rose-50 px-3 py-2.5 text-sm text-rose-800"><?= esc($e) ?></div>
                <?php endif ?>

                <label class="mb-4 block">
                    <span class="etiqueta">Correo</span>
                    <input type="email" name="email" value="<?= esc(old('email')) ?>" required autofocus autocomplete="username" class="campo h-11">
                </label>
                <label class="mb-6 block">
                    <span class="etiqueta">Contraseña</span>
                    <span class="relative block">
                        <input id="pass" type="password" name="password" required autocomplete="current-password" class="campo h-11 pr-20">
                        <button type="button" id="verPass" class="absolute inset-y-0 right-2 my-auto h-8 rounded-md px-2 text-[13px] font-semibold text-uva-700 hover:bg-uva-50">Mostrar</button>
                    </span>
                </label>
                <button class="btn btn-primario h-11 w-full text-[15px]">Entrar</button>
            </form>
        </section>
    </div>
    <script>
        document.getElementById('verPass').addEventListener('click', e => {
            const p = document.getElementById('pass');
            const ver = p.type === 'password';
            p.type = ver ? 'text' : 'password';
            e.target.textContent = ver ? 'Ocultar' : 'Mostrar';
        });
    </script>
</body>

</html>