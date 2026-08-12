<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sistema de Gestión de Descansos')</title>

    <!-- Vite Assets -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>
<body>
    <div class="d-flex min-vh-100 w-100 overflow-hidden" id="app-layout">
        
        <!-- Sidebar Lateral (Offcanvas en móvil, estático desde LG con clases Bootstrap) -->
        <aside class="offcanvas-lg offcanvas-start bg-dark text-white flex-shrink-0" style="width: 260px;" tabindex="-1" id="sidebarMenu" aria-labelledby="sidebarMenuLabel">
            
            <!-- Header del Sidebar -->
            <div class="d-flex align-items-center justify-content-between p-3 border-bottom border-secondary border-opacity-25" style="height: 65px;">
                <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center gap-2 text-white">
                    <span class="fs-4">☕</span>
                    <span class="fw-bold fs-5" id="sidebarMenuLabel">Espacio Rest</span>
                </a>
                <!-- Botón para cerrar en pantallas pequeñas -->
                <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#sidebarMenu" aria-label="Close"></button>
            </div>

            <!-- Menú Navegación -->
            <div class="offcanvas-body d-flex flex-column p-0 flex-grow-1 overflow-y-auto">
                <div class="p-3 flex-grow-1">
                    <ul class="nav nav-pills flex-column gap-1">
                        @php
                            $userRol = auth()->user()->rol->nombre ?? 'colaborador';
                            $menuItems = config('menu.items', []);
                        @endphp

                        @foreach($menuItems as $item)
                            @if(!isset($item['roles']) || in_array($userRol, $item['roles']))
                                
                                @if(isset($item['es_seccion']) && $item['es_seccion'])
                                    <li class="nav-item text-uppercase text-secondary fw-bold pt-3 pb-1 px-3" style="font-size: 0.75rem; letter-spacing: 0.5px;">
                                        {{ $item['titulo'] }}
                                    </li>
                                @else
                                    <li class="nav-item">
                                        <a href="{{ Route::has($item['ruta']) ? route($item['ruta']) : '#' }}" 
                                           class="nav-link text-white-50 d-flex align-items-center gap-2 {{ request()->routeIs($item['ruta']) ? 'active text-white' : '' }}">
                                            @if(isset($item['icono']))
                                                <i class="{{ $item['icono'] }}"></i>
                                            @endif
                                            <span>{{ $item['texto'] }}</span>
                                        </a>
                                    </li>
                                @endif

                            @endif
                        @endforeach
                    </ul>
                </div>

                <!-- Footer Sidebar -->
                <div class="p-3 border-top border-secondary border-opacity-25 text-center">
                    <small class="text-secondary fs-7">v1.0.0 &bull; Sistema Interno</small>
                </div>
            </div>
        </aside>

        <!-- Wrapper de Contenido -->
        <div class="d-flex flex-column flex-grow-1 min-w-0">
            
            <!-- Navbar Superior -->
            <header class="bg-white border-bottom d-flex align-items-center px-4 justify-content-between" style="height: 65px;">
                
                <!-- Botón Hamburguesa nativo Bootstrap (Abre el Sidebar en móviles) -->
                <button class="btn btn-light d-lg-none border-0 shadow-sm" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarMenu" aria-controls="sidebarMenu">
                    ☰
                </button>

                <!-- Título visible desde SM -->
                <div class="d-none d-sm-block">
                    <h5 class="m-0 fw-semibold text-dark">@yield('page_title', 'Dashboard')</h5>
                </div>

                <!-- Dropdown Perfil Usuario -->
                <div class="dropdown">
                    <button class="btn btn-light border-0 d-flex align-items-center gap-2 py-1 px-2 rounded-3 shadow-sm" 
                            type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 38px; height: 38px;">
                            Usuario FFF
                        </div>
                        <div class="text-start d-none d-md-block ms-1">
                            <div class="fw-semibold lh-1 text-dark">Usuario Name</div>
                            <small class="text-muted fs-7">Usuario cargo</small>
                        </div>
                        <span class="ms-1 text-muted fs-8">▼</span>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                        <li>
                            <a class="dropdown-item py-2" href="{{ route('profile.edit') }}">
                                👤 Mi Perfil
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item py-2 text-danger">
                                    🚪 Cerrar Sesión
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </header>

            <!-- Contenido Principal -->
            <main class="p-4 flex-grow-1 overflow-y-auto">
                @yield('content')
            </main>

        </div>
    </div>

    <!-- Integración SweetAlert2 -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: '¡Éxito!',
                    text: "{{ session('success') }}",
                    confirmButtonColor: '#0d6efd',
                    timer: 3000
                });
            @endif

            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: "{{ session('error') }}",
                    confirmButtonColor: '#dc3545'
                });
            @endif
        });
    </script>

    @stack('scripts')
</body>
</html>