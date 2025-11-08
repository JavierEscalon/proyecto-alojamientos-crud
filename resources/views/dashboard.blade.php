<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mi Cuenta') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <h3 class="text-2xl font-bold mb-4">Mis Alojamientos Seleccionados</h3>

                    @if ($mis_alojamientos->isEmpty())
                        <p class="text-gray-500">
                            Aún no has seleccionado ningún alojamiento. ¡Explora la <a href="/" class="text-blue-500 underline">página principal</a>!
                        </p>
                    @else
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            @foreach ($mis_alojamientos as $alojamiento)
                                <div class="bg-white overflow-hidden shadow-md rounded-lg p-4 border">
                                    <h4 class="text-lg font-semibold">{{ $alojamiento->nombre }}</h4>
                                    <p class="text-sm text-gray-600">{{ $alojamiento->ubicacion }}</p>
                                    <p class="text-md font-bold mt-2">${{ number_format($alojamiento->precio_noche, 2) }} / noche</p>

                                    <form method="POST" action="{{ route('alojamientos.desvincular', ['id' => $alojamiento->id]) }}" class="mt-4">
                                        @csrf
                                        @method('DELETE') <button type"submit" class="w-full bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                            Eliminar de mi lista
                                        </button>
                                    </form>
                                    </div>
                            @endforeach

                        </div>
                    @endif

                </div>
            </div>
        </div>
    </div>
</x-app-layout>