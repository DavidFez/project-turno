<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Opciones de Navegación del Menú
    |--------------------------------------------------------------------------
    | Define la estructura del menú lateral. Los roles permitidos filtran
    | automáticamente los elementos que el usuario puede ver.
    */
    'items' => [
        [
            'titulo' => 'Principal',
            'es_seccion' => true,
        ],
        [
            'texto' => 'Dashboard',
            'ruta' => 'dashboard',
            'icono' => 'bi-speedometer2', // Icono SVG o clase CSS
            'roles' => ['admin', 'colaborador'],
        ],
        [
            'titulo' => 'Gestión de Descansos',
            'es_seccion' => true,
        ],
        [
            'texto' => 'Mis Reservas',
            'ruta' => 'dashboard', // Reemplazar por tu ruta cuando la crees
            'icono' => 'bi-calendar-check',
            'roles' => ['colaborador', 'admin'],
        ],
        [
            'texto' => 'Publicar Horarios',
            'ruta' => 'dashboard',
            'icono' => 'bi-clock-history',
            'roles' => ['admin'],
        ],
        [
            'texto' => 'Lista de Espera',
            'ruta' => 'dashboard',
            'icono' => 'bi-people',
            'roles' => ['admin'],
        ],
        [
            'titulo' => 'Administración',
            'es_seccion' => true,
            'roles' => ['admin'],
        ],
        [
            'texto' => 'Métricas y Reportes',
            'ruta' => 'dashboard',
            'icono' => 'bi-graph-up-arrow',
            'roles' => ['admin'],
        ],
        [
            'texto' => 'Configuración',
            'ruta' => 'dashboard',
            'icono' => 'bi-gear',
            'roles' => ['admin'],
        ],
    ],
];