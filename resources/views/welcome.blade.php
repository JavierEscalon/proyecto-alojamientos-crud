<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Alojamientos Kodigo</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased">
    <div class="relative sm:flex sm:justify-center sm:items-center min-h-screen bg-gray-100">
        
        @if (Route::has('login'))
            <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
                @auth
                    <a href="{{ url('/dashboard') }}" class="font-semibold text-gray-600 hover:text-gray-900">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="font-semibold text-gray-600 hover:text-gray-900">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="ml-4 font-semibold text-gray-600 hover:text-gray-900">Register</a>
                    @endif
                @endauth
            </div>
        @endif
        
        <div class="max-w-7xl mx-auto p-6 lg:p-8">
            <h1 class="text-3xl font-bold text-center text-gray-900 mb-8">
                Nuestros Alojamientos
            </h1>

            @if($alojamientos->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    
                    @foreach ($alojamientos as $alojamiento)
                        <div class="bg-white overflow-hidden shadow-lg sm:rounded-lg">
                            
                            <img class="h-48 w-full object-cover" src="https://via.placeholder.com/600x400.png?text=Alojamiento" alt="Imagen de {{ $alojamiento->nombre }}">
                            
                            <div class="p-6">
                                <h3 class="text-xl font-semibold text-gray-900 mb-2">
                                    {{ $alojamiento->nombre }}
                                </h3>
                                <p class="text-gray-600 text-sm mb-4">
                                    {{ $alojamiento->descripcion }}
                                </p>
                                <div class="flex justify-between items-center">
                                    <span class="text-gray-500 text-xs">{{ $alojamiento->ubicacion }}</span>
                                    <span class="text-lg font-bold text-gray-900">
                                        ${{ number_format($alojamiento->precio_noche, 2) }} / noche
                                    </span>
                                </div>
                                <div class="mt-4 pt-4 border-t">
                                    @auth
                                        <form method="POST" action="{{ route('alojamientos.seleccionar') }}">
                                            @csrf
                                            <input type="hidden" name="alojamiento_id" value="{{ $alojamiento->id }}">
                                            <button type="submit" class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                                                Seleccionar
                                            </button>
                                        </form>
                                    @else
                                        <p class="text-center text-sm text-gray-500">
                                            <a href="{{ route('login') }}" class="font-bold underline">Inicia sesión</a> para seleccionar
                                        </p>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    @endforeach
                    </div>
            @else
                <p class="text-center text-gray-500">No hay alojamientos disponibles por el momento.</p>
            @endif

        </div>
    </div>
</body>
</html>