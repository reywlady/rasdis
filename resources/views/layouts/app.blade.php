<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'GUNCOL')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-4">
                    <h1 class="text-xl font-bold">Sistema GUNCOL</h1>
                    <span class="bg-blue-500 px-2 py-1 rounded text-sm">
                        {{ Auth::user()->isJefeNodo() ? 'Jefe de Nodo' : 'Estación' }}
                    </span>
                </div>
                <div class="flex items-center space-x-4">
                    <span>Bienvenido, {{ Auth::user()->usname }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" 
                                class="bg-red-500 hover:bg-red-700 px-3 py-1 rounded text-sm">
                            Finalizar Sesión
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 py-6">
        @if (Auth::user()->isJefeNodo() || Auth::user()->isEstacion())
        <div class="bg-white rounded-lg shadow-md p-4 mb-6">
            <nav class="flex space-x-4">
                @if (Auth::user()->isJefeNodo() || Auth::user()->isEstacion())
                    <a href="{{ route('stations.index') }}" 
                       class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700 {{ request()->routeIs('stations.*') ? 'bg-blue-700' : '' }}">
                        Registrar Estación
                    </a>
                @endif
                
                @if (Auth::user()->isJefeNodo() || Auth::user()->isEstacion())
                    <a href="{{ route('alerts.index') }}" 
                       class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700 {{ request()->routeIs('alerts.*') ? 'bg-blue-700' : '' }}">
                        Estado Alerta
                    </a>
                @endif
                
                @if (Auth::user()->isJefeNodo())
                    <a href="{{ route('locations.index') }}" 
                       class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700 {{ request()->routeIs('locations.*') ? 'bg-blue-700' : '' }}">
                        Localización
                    </a>
                    
                    <a href="{{ route('reports.index') }}" 
                       class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-700 {{ request()->routeIs('reports.*') ? 'bg-blue-700' : '' }}">
                        Reporte
                    </a>
                @endif
            </nav>
        </div>
        @endif

        @yield('content')
    </div>

    @yield('scripts')
</body>
</html>