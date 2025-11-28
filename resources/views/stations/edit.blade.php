@extends('layouts.app')

@section('title', 'Editar Estación')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold mb-6">Editar Estación: {{ $station->stname }}</h2>

    <form method="POST" action="{{ route('stations.update', $station) }}">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="stname">
                    Nombre de Estación *
                </label>
                <input type="text" name="stname" id="stname" required maxlength="12"
                       value="{{ old('stname', $station->stname) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('stname')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="stalias">
                    Alias *
                </label>
                <input type="text" name="stalias" id="stalias" required maxlength="45"
                       value="{{ old('stalias', $station->stalias) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('stalias')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="stname_pri">
                    Nombre Estación Primaria
                </label>
                <input type="text" name="stname_pri" id="stname_pri" maxlength="12"
                       value="{{ old('stname_pri', $station->stname_pri) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('stname_pri')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="stcoddane">
                    Código DANE *
                </label>
                <input type="text" name="stcoddane" id="stcoddane" required maxlength="5"
                       value="{{ old('stcoddane', $station->stcoddane) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('stcoddane')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="stcodpostal">
                    Código Postal *
                </label>
                <input type="text" name="stcodpostal" id="stcodpostal" required maxlength="5"
                       value="{{ old('stcodpostal', $station->stcodpostal) }}"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                @error('stcodpostal')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6">
            <h3 class="text-lg font-bold mb-4">Coordenadas</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="stxx">
                        Coordenada X *
                    </label>
                    <input type="number" step="any" name="stxx" id="stxx" required
                           value="{{ old('stxx', $station->stxx) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('stxx')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="styy">
                        Coordenada Y *
                    </label>
                    <input type="number" step="any" name="styy" id="styy" required
                           value="{{ old('styy', $station->styy) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('styy')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-gray-700 text-sm font-bold mb-2" for="stzz">
                        Coordenada Z *
                    </label>
                    <input type="number" step="any" name="stzz" id="stzz" required
                           value="{{ old('stzz', $station->stzz) }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    @error('stzz')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>
            
            <div class="mt-4">
                <button type="button" onclick="getCurrentLocation()" 
                        class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    Obtener Ubicación Actual
                </button>
            </div>
        </div>

        <div class="mt-6 flex justify-between">
            <a href="{{ route('stations.index') }}" 
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                Cancelar
            </a>
            <button type="submit"
                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Actualizar Estación
            </button>
        </div>
    </form>
</div>

@section('scripts')
<script>
function getCurrentLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            function(position) {
                document.getElementById('stxx').value = position.coords.longitude;
                document.getElementById('styy').value = position.coords.latitude;
                document.getElementById('stzz').value = position.coords.altitude || 0;
            },
            function(error) {
                alert('Error obteniendo la ubicación: ' + error.message);
            }
        );
    } else {
        alert('La geolocalización no es soportada por este navegador.');
    }
}
</script>
@endsection
@endsection