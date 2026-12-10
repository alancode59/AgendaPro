<?= $this->extend('layout') ?>

<?= $this->section('contenido') ?>
<div class="mb-6">
    <h1 class="titulo-pagina">Hola, <?= esc(session('nombre')) ?></h1>
    <p class="subtitulo-pagina first-letter:uppercase"><?= fecha_es(date('Y-m-d'), 'larga') ?></p>
</div>

<section class="panel vacio">
    <span class="mb-4 grid h-12 w-12 place-items-center rounded-full bg-uva-50 text-uva-600"><?= icono('calendario') ?></span>
    <p>Aquí va a vivir el calendario de citas. Primero registraremos pacientes, y después la agenda.</p>
    <div class="mt-5 flex flex-wrap justify-center gap-2">
        <span class="insignia insignia-programada">Programada</span>
        <span class="insignia insignia-confirmada">Confirmada</span>
        <span class="insignia insignia-atendida">Atendida</span>
        <span class="insignia insignia-no_asistio">No asistió</span>
        <span class="insignia insignia-cancelada">Cancelada</span>
    </div>
    <button type="button" class="btn btn-primario mt-6" onclick="App.toast('El layout ya funciona.')">Probar un aviso</button>
</section>
<?= $this->endSection() ?>