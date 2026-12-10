<?php

/**
 * Utilidades de interfaz: íconos SVG, iniciales y fechas en español.
 */

if (! function_exists('icono')) {
    function icono(string $nombre, string $clase = 'h-5 w-5'): string
    {
        static $trazos = [
            'calendario' => 'M8 2v3M16 2v3M3.5 9.1h17M21 8.5V17c0 3-1.5 5-5 5H8c-3.5 0-5-2-5-5V8.5c0-3 1.5-5 5-5h8c3.5 0 5 2 5 5z',
            'lista'      => 'M8 6h13M8 12h13M8 18h13M3.5 6h.01M3.5 12h.01M3.5 18h.01',
            'personas'   => 'M9 11a4 4 0 100-8 4 4 0 000 8zM2 21v-1a6 6 0 0112 0v1M16 3.13a4 4 0 010 7.75M22 21v-1a6 6 0 00-4-5.65',
            'campana'    => 'M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9M13.73 21a2 2 0 01-3.46 0',
            'mas'        => 'M12 5v14M5 12h14',
            'buscar'     => 'M11 19a8 8 0 100-16 8 8 0 000 16zM21 21l-4.35-4.35',
            'salir'      => 'M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9',
            'cerrar'     => 'M18 6L6 18M6 6l12 12',
            'reloj'      => 'M12 22a10 10 0 100-20 10 10 0 000 20zM12 6v6l4 2',
            'telefono'   => 'M22 16.92v3a2 2 0 01-2.18 2 19.8 19.8 0 01-8.63-3.07 19.5 19.5 0 01-6-6A19.8 19.8 0 012.12 4.18 2 2 0 014.11 2h3a2 2 0 012 1.72c.13.96.36 1.9.7 2.81a2 2 0 01-.45 2.11L8.09 9.91a16 16 0 006 6l1.27-1.27a2 2 0 012.11-.45c.9.34 1.85.57 2.81.7A2 2 0 0122 16.92z',
            'ficha'      => 'M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8zM14 2v6h6M8 13h8M8 17h5',
            'editar'     => 'M12 20h9M16.5 3.5a2.12 2.12 0 013 3L7 19l-4 1 1-4z',
            'imprimir'   => 'M6 9V2h12v7M6 18H4a2 2 0 01-2-2v-5a2 2 0 012-2h16a2 2 0 012 2v5a2 2 0 01-2 2h-2M6 14h12v8H6z',
            'alerta'     => 'M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0zM12 9v4M12 17h.01',
            'check'      => 'M20 6L9 17l-5-5',
            'flecha'     => 'M9 18l6-6-6-6',
            'atras'      => 'M15 18l-6-6 6-6',
            'menu'       => 'M3 12h18M3 6h18M3 18h18',
        ];

        $d = $trazos[$nombre] ?? '';

        return '<svg class="' . $clase . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="' . $d . '"/></svg>';
    }
}

if (! function_exists('iniciales')) {
    function iniciales(array $p): string
    {
        $a = mb_substr(trim($p['nombre'] ?? ''), 0, 1);
        $b = mb_substr(trim($p['apellido_paterno'] ?? ''), 0, 1);

        return mb_strtoupper($a . $b);
    }
}

if (! function_exists('fecha_es')) {
    /**
     * Formatos: 'larga' → martes 8 de diciembre de 2026 · 'corta' → 8 dic 2026 · 'dia' → mar 8 dic · 'mes' → 8 de diciembre
     */
    function fecha_es(string $fecha, string $formato = 'corta'): string
    {
        static $dias  = ['domingo', 'lunes', 'martes', 'miércoles', 'jueves', 'viernes', 'sábado'];
        static $meses = ['', 'enero', 'febrero', 'marzo', 'abril', 'mayo', 'junio', 'julio', 'agosto', 'septiembre', 'octubre', 'noviembre', 'diciembre'];

        $ts = strtotime($fecha);
        $d  = (int) date('j', $ts);
        $m  = (int) date('n', $ts);
        $y  = date('Y', $ts);
        $w  = (int) date('w', $ts);

        return match ($formato) {
            'larga' => "{$dias[$w]} {$d} de {$meses[$m]} de {$y}",
            'dia'   => mb_substr($dias[$w], 0, 3) . " {$d} " . mb_substr($meses[$m], 0, 3),
            'mes'   => "{$d} de {$meses[$m]}",
            default => "{$d} " . mb_substr($meses[$m], 0, 3) . " {$y}",
        };
    }
}

if (! function_exists('hora')) {
    function hora(string $fecha): string
    {
        return date('H:i', strtotime($fecha));
    }
}
