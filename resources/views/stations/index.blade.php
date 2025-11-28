@extends('layouts.app')

@section('title', 'Estaciones')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Gestión de Estaciones</h2>
        <a href="{{ route('stations.create') }}" 
           class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
            Nueva Estación
        </a>
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    @if($stations->isEmpty())
        <div class="bg-yellow-100 border border-yellow-400 p-4 rounded-lg">
            <p class="text-yellow-700">No hay estaciones registradas.</p>
            <a href="{{ route('stations.create') }}" 
               class="inline-block mt-2 bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                Crear la primera estación
            </a>
        </div>
    @else
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead>
                <tr class="bg-gray-100">
                    <th class="py-3 px-4 border-b text-left">Nombre</th>
                    <th class="py-3 px-4 border-b text-left">Alias</th>
                    <th class="py-3 px-4 border-b text-left">Coordenadas</th>
                    <th class="py-3 px-4 border-b text-left">Código DANE</th>
                    <th class="py-3 px-4 border-b text-left">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($stations as $station)
                <tr class="hover:bg-gray-50">
                    <td class="py-3 px-4 border-b">{{ $station->stname }}</td>
                    <td class="py-3 px-4 border-b">{{ $station->stalias }}</td>
                    <td class="py-3 px-4 border-b text-sm">
                        X: {{ $station->stxx }}<br>
                        Y: {{ $station->styy }}<br>
                        Z: {{ $station->stzz }}
                    </td>
                    <td class="py-3 px-4 border-b">{{ $station->stcoddane }}</td>
                    <td class="py-3 px-4 border-b">
                        <div class="flex space-x-2">
                            <a href="{{ route('stations.edit', $station) }}" 
                               class="bg-blue-500 hover:bg-blue-700 text-white py-1 px-3 rounded text-sm">
                                Editar
                            </a>
                            <form action="{{ route('stations.destroy', $station) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded text-sm"
                                        onclick="return confirm('¿Está seguro de eliminar la estación {{ $station->stname }}?')">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection