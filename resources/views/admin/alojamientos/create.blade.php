<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crear Nuevo Alojamiento') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    <form method="POST" action="{{ route('admin.alojamientos.store') }}">
                        @csrf

                        <div>
                            <label for="nombre">Nombre</label>
                            <input id="nombre" class="block mt-1 w-full" type="text" name="nombre" required autofocus>
                        </div>

                        <div class="mt-4">
                            <label for="descripcion">Descripción</label>
                            <textarea id="descripcion" class="block mt-1 w-full" name="descripcion"></textarea>
                        </div>

                        <div class="mt-4">
                            <label for="ubicacion">Ubicación</label>
                            <input id="ubicacion" class="block mt-1 w-full" type="text" name="ubicacion">
                        </div>

                        <div class="mt-4">
                            <label for="precio_noche">Precio por Noche</label>
                            <input id="precio_noche" class="block mt-1 w-full" type="number" step="0.01" name="precio_noche" required>
                        </div>
                        
                        <div class="flex items-center justify-end mt-4">
                            <button type="submit" class="ml-4 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                {{ __('Guardar Alojamiento') }}
                            </button>
                        </div>
                    </form>
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>