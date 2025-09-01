<div>
    <nav x-data="{ open: false }" class="bg-white dark:bg-gray-900 shadow-lg">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <div class="flex justify-between items-center h-16">
                
                {{-- Logo --}}
                <div class="flex items-center">
                    <a href="{{ route('welcome') }}" 
                       class="text-2xl font-extrabold tracking-tight text-gray-900 dark:text-white hover:text-indigo-600 transition">
                        👕 Camisetas Pro
                    </a>
                </div>

                {{-- Menú Desktop --}}
                <div class="hidden md:flex items-center space-x-8 font-medium">
                    <a href="{{ route('shop.index') }}" class="nav-link">🛍️ Tienda</a>

                    @auth
                        <a href="{{ route('cart.index') }}" class="nav-link">🛒 Carrito</a>
                        <a href="{{ route('dashboard') }}" class="nav-link">📊 Dashboard</a>

                        {{-- Dropdown administración --}}
                        <div class="relative group">
                            <button class="nav-link flex items-center space-x-1">
                                <span>⚙️ Administración</span>
                                <svg class="w-4 h-4 transform group-hover:rotate-180 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                            <div class="absolute hidden group-hover:block bg-white dark:bg-gray-800 shadow-xl rounded-lg mt-3 w-56 py-2 z-50">
                                <a href="{{ route('categorias.index') }}" class="dropdown-link">🗂️ Categorías</a>
                                <a href="{{ route('productos.index') }}" class="dropdown-link">🏷️ Productos</a>
                                <a href="{{ route('camisetas.index') }}" class="dropdown-link">👕 Camisetas</a>
                            </div>
                        </div>
                    @endauth
                </div>

                {{-- Usuario --}}
                <div class="hidden md:flex items-center space-x-5">
                    @auth
                        <span class="font-semibold text-gray-700 dark:text-gray-300">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="px-3 py-1 rounded-lg bg-red-500 text-white hover:bg-red-600 transition">
                                Cerrar sesión
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="nav-link">Iniciar sesión</a>
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg bg-indigo-600 text-white hover:bg-indigo-700 transition">
                            Registrarse
                        </a>
                    @endauth
                </div>

                {{-- Menú móvil --}}
                <div class="md:hidden flex items-center">
                    <button @click="open = !open" class="text-gray-700 dark:text-gray-300 hover:text-indigo-600 text-2xl">
                        ☰
                    </button>
                </div>
            </div>
        </div>

        {{-- Menú móvil desplegable --}}
        <div x-show="open" x-transition class="md:hidden bg-white dark:bg-gray-900 shadow-lg">
            <div class="px-4 pt-3 pb-4 space-y-2">
                <a href="{{ route('shop.index') }}" class="mobile-link">🛍️ Tienda</a>
                @auth
                    <a href="{{ route('cart.index') }}" class="mobile-link">🛒 Carrito</a>
                    <a href="{{ route('dashboard') }}" class="mobile-link">📊 Dashboard</a>
                    <a href="{{ route('categorias.index') }}" class="mobile-link">🗂️ Categorías</a>
                    <a href="{{ route('productos.index') }}" class="mobile-link">🏷️ Productos</a>
                    <a href="{{ route('camisetas.index') }}" class="mobile-link">👕 Camisetas</a>
                @endauth
                @guest
                    <a href="{{ route('login') }}" class="mobile-link">Iniciar sesión</a>
                    <a href="{{ route('register') }}" class="mobile-link">Registrarse</a>
                @endguest
            </div>
        </div>
    </nav>

    {{-- Estilos personalizados --}}
    <style>
        .nav-link {
            @apply text-gray-600 dark:text-gray-300 hover:text-indigo-600 transition relative;
        }
        .nav-link::after {
            content: '';
            @apply absolute left-0 -bottom-1 w-0 h-0.5 bg-indigo-600 transition-all duration-300;
        }
        .nav-link:hover::after {
            @apply w-full;
        }
        .dropdown-link {
            @apply block px-4 py-2 text-sm text-gray-600 dark:text-gray-300 hover:bg-indigo-50 dark:hover:bg-gray-700 transition;
        }
        .mobile-link {
            @apply block px-3 py-2 rounded-md text-gray-700 dark:text-gray-300 hover:bg-indigo-50 dark:hover:bg-gray-800 transition;
        }
    </style>
</div>