<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Admin</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 flex h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg flex flex-col">
        <div class="p-6 border-b">
            <h1 class="text-2xl font-extrabold text-blue-600">🛒 Admin</h1>
            <p class="text-sm text-gray-500">Gestión Tienda</p>
        </div>

        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ route('camisetas.index') }}" 
                class="block px-4 py-2 rounded-lg hover:bg-blue-100 hover:text-blue-800 font-medium transition">
                👕 Camisetas
            </a>
            <a href="{{ route('categories.index') }}" 
                class="block px-4 py-2 rounded-lg hover:bg-blue-100 hover:text-blue-800 font-medium transition">
                📂 Categorías
            </a>
        </nav>

        <div class="p-4 border-t">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full text-left px-4 py-2 bg-red-100 text-red-700 rounded-lg hover:bg-red-200 font-semibold">
                    🚪 Cerrar sesión
                </button>
            </form>
        </div>
    </aside>

    <!-- Main content -->
    <div class="flex-1 flex flex-col">
        
        <!-- Header superior -->
        <header class="bg-white shadow-md px-6 py-4 flex items-center justify-between">
            
            <!-- Buscador -->
            <div class="flex-1 max-w-lg">
                <form action="#" method="GET" class="relative">
                    <input type="text" 
                           placeholder="Buscar..." 
                           class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-300 focus:ring-2 focus:ring-blue-400 focus:outline-none">
                    <span class="absolute left-3 top-2.5 text-gray-400">🔍</span>
                </form>
            </div>

            <!-- Iconos de notificación y perfil -->
            <div class="flex items-center space-x-6">
                <!-- Notificaciones -->
                <button class="relative text-gray-600 hover:text-blue-600">
                    🔔
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs px-1 rounded-full">3</span>
                </button>

                <!-- Perfil usuario -->
                <div class="flex items-center space-x-3">
                    <img src="https://ui-avatars.com/api/?name={{ Auth::user()->name }}" 
                         alt="Avatar" 
                         class="w-10 h-10 rounded-full border">
                    <div>
                        <p class="text-sm font-semibold text-gray-800">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500">Administrador</p>
                    </div>
                </div>
            </div>
        </header>

        <!-- Contenido -->
        <main class="flex-1 overflow-y-auto p-8">
            @yield('content')
        </main>
    </div>
</body>
</html>