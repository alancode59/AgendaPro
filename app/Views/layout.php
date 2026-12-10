<?php
$seg = service('uri')->getSegment(1);
$nav = [
    ['', 'Agenda', 'calendario'],
    ['citas', 'Citas del periodo', 'lista'],
    ['pacientes', 'Pacientes', 'personas'],
    ['alertas', 'Alertas', 'campana'],
];
$version = '1';
?>
<!DOCTYPE html>
<html lang="es" data-base="<?= esc(site_url('/'), 'attr') ?>">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-header" content="<?= csrf_header() ?>">
    <meta name="csrf-token" content="<?= csrf_hash() ?>">
    <meta name="theme-color" content="#6A35CF">
    <title><?= esc($titulo ?? 'Agenda') ?> | Agenda clínica</title>
    <link rel="preload" href="<?= base_url('assets/fonts/figtree-latin.woff2') ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= base_url('assets/css/app.css?v=' . $version) ?>">
    <?= $this->renderSection('head') ?>
</head>

<body>
    <a href="#contenido" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-[80] focus:rounded-lg focus:bg-white focus:px-4 focus:py-2">Saltar al contenido</a>

    <!-- Menú lateral -->
    <div id="lateralFondo" class="fixed inset-0 z-40 bg-tinta/30 lg:hidden" hidden></div>
    <aside id="lateral" class="no-print fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-linea bg-white transition-transform duration-200 lg:translate-x-0">
        <a href="<?= site_url('/') ?>" class="flex h-16 items-center gap-3 px-5">
            <span class="grid h-9 w-9 place-items-center rounded-[10px] bg-uva-600 text-white">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M8 2v3M16 2v3M3.5 9h17M12 12.5v5M9.5 15h5" />
                    <rect x="3" y="3.5" width="18" height="18" rx="4" />
                </svg>
            </span>
            <span class="leading-tight">
                <span class="block font-display text-[17px] font-semibold text-tinta">Agenda clínica</span>
                <span class="block text-xs text-tinta-tenue">Citas y seguimiento</span>
            </span>
        </a>

        <nav class="mt-4 flex-1 space-y-1 px-3" aria-label="Principal">
            <?php foreach ($nav as [$ruta, $texto, $ico]): ?>
                <a href="<?= site_url($ruta) ?>" class="nav-item" <?= $seg === $ruta ? 'aria-current="page"' : '' ?>>
                    <?= icono($ico) ?>
                    <span class="flex-1"><?= $texto ?></span>
                </a>
            <?php endforeach ?>

            <div class="px-3 pb-2 pt-6 text-[13px] font-medium text-tinta-tenue">Accesos rápidos</div>
            <a href="<?= site_url('pacientes/nuevo') ?>" class="nav-item"><?= icono('mas') ?>Registrar paciente</a>
        </nav>

        <div class="m-3 flex items-center gap-3 rounded-xl bg-lienzo p-3">
            <span class="avatar h-9 w-9 text-sm"><?= esc(mb_strtoupper(mb_substr((string) session('nombre'), 0, 1))) ?></span>
            <span class="min-w-0 flex-1 leading-tight">
                <span class="block truncate text-sm font-semibold"><?= esc(session('nombre')) ?></span>
                <span class="block text-xs capitalize text-tinta-tenue"><?= esc(session('rol')) ?></span>
            </span>
            <a href="<?= site_url('salir') ?>" class="btn-fantasma grid h-8 w-8 place-items-center rounded-md" title="Cerrar sesión" aria-label="Cerrar sesión"><?= icono('salir', 'h-[18px] w-[18px]') ?></a>
        </div>
    </aside>

    <div class="lg:pl-64">
        <!-- Barra superior -->
        <header class="no-print sticky top-0 z-30 border-b border-linea/70 bg-lienzo/85 backdrop-blur-md">
            <div class="mx-auto flex h-16 max-w-[1500px] items-center gap-3 px-4 sm:px-6 lg:px-8">
                <button id="btnMenu" class="btn-fantasma grid h-10 w-10 place-items-center rounded-lg lg:hidden" aria-label="Abrir menú"><?= icono('menu') ?></button>

                <div class="relative w-full max-w-md">
                    <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-tinta-tenue"><?= icono('buscar', 'h-[18px] w-[18px]') ?></span>
                    <input id="buscarGlobal" type="search" autocomplete="off" disabled placeholder="Buscar paciente por nombre o CURP" aria-label="Buscar paciente"
                        class="campo h-10 border-transparent bg-white pl-10 shadow-panel">
                </div>

                <div class="relative ml-auto">
                    <button id="btnAlertas" class="btn-fantasma relative grid h-10 w-10 place-items-center rounded-lg" aria-label="Alertas de agenda" aria-expanded="false" aria-controls="panelAlertas">
                        <?= icono('campana') ?>
                    </button>
                    <div id="panelAlertas" hidden class="absolute right-0 top-12 z-40 w-[min(24rem,calc(100vw-2rem))] overflow-hidden rounded-xl2 border border-linea bg-white shadow-flotante">
                        <div class="border-b border-linea px-4 py-3">
                            <h2 class="text-base font-semibold">Alertas de agenda</h2>
                        </div>
                        <p class="p-6 text-sm text-tinta-suave">No hay alertas por ahora.</p>
                    </div>
                </div>
            </div>
        </header>

        <main id="contenido" class="mx-auto max-w-[1500px] px-4 py-6 sm:px-6 lg:px-8 lg:py-8">
            <?php if ($errs = session()->getFlashdata('errores')): ?>
                <div role="alert" class="mb-6 flex gap-3 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
                    <?= icono('alerta', 'h-5 w-5 shrink-0 text-estado-falta') ?>
                    <div>
                        <p class="font-semibold">Revisa estos datos antes de guardar:</p>
                        <ul class="mt-1 list-disc space-y-0.5 pl-5"><?php foreach ((array) $errs as $er): ?><li><?= esc($er) ?></li><?php endforeach ?></ul>
                    </div>
                </div>
            <?php endif ?>

            <?= $this->renderSection('contenido') ?>
        </main>
    </div>

    <div id="toasts" class="pointer-events-none fixed bottom-4 right-4 z-[70] flex w-[min(24rem,calc(100vw-2rem))] flex-col gap-2" aria-live="polite"></div>

    <script src="<?= base_url('assets/js/app.js?v=' . $version) ?>"></script>
    <?php
    $flash = array_filter([
        ['ok', session()->getFlashdata('mensaje')],
        ['error', session()->getFlashdata('error')],
    ], static fn($f) => $f[1]);
    ?>
    <?php if ($flash): ?>
        <script>
            <?php foreach ($flash as [$tipo, $msg]): ?>App.toast(<?= json_encode($msg) ?>, <?= json_encode($tipo) ?>, 6000);
            <?php endforeach ?>
        </script>
    <?php endif ?>
    <?= $this->renderSection('scripts') ?>
</body>

</html>