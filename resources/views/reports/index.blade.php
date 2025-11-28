@extends('layouts.app')

@section('title', 'Reportes')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold mb-6">Reportes de Mediciones</h2>

    <form method="POST" action="{{ route('reports.generate') }}" class="mb-6">
        @csrf
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="start_date">
                    Fecha y Hora Inicial
                </label>
                <input type="datetime-local" name="start_date" id="start_date" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2" for="end_date">
                    Fecha y Hora Final
                </label>
                <input type="datetime-local" name="end_date" id="end_date" required
                       class="w-full px-3 py-2 border border-gray-300 rounded-md">
            </div>

            <div class="flex items-end">
                <button type="submit"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Generar Reporte
                </button>
            </div>
        </div>
    </form>

    @if(isset($measurements))
    <div class="overflow-x-auto">
        <table class="min-w-full bg-white">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">Estación</th>
                    <th class="py-2 px-4 border-b">Intensidad (dB)</th>
                    <th class="py-2 px-4 border-b">Distancia</th>
                    <th class="py-2 px-4 border-b">Fecha y Hora</th>
                </tr>
            </thead>
            <tbody>
                @forelse($measurements as $measurement)
                <tr>
                    <td class="py-2 px-4 border-b">
                        {{ $measurement->station->stname ?? 'N/A' }}
                    </td>
                    <td class="py-2 px-4 border-b {{ $measurement->drintensity > 110 ? 'text-red-600 font-bold' : '' }}">
                        {{ $measurement->drintensity }}
                    </td>
                    <td class="py-2 px-4 border-b">{{ $measurement->drdistance }}</td>
                    <td class="py-2 px-4 border-b">{{ $measurement->drdatetime }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="py-4 px-4 text-center text-gray-500">
                        No se encontraron mediciones en el rango seleccionado.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection