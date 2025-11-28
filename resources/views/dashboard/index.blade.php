@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <h2 class="text-2xl font-bold mb-6">Panel Principal</h2>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @if (Auth::user()->isJefeNodo() || Auth::user()->isEstacion())
        <div class="bg-blue-100 p-4 rounded-lg">
            <h3 class="font-bold text-lg mb-2">Estaciones</h3>
            <p class="text-gray-700">Gestión de estaciones receptoras</p>
        </div>
        
        <div class="bg-green-100 p-4 rounded-lg">
            <h3 class="font-bold text-lg mb-2">Estado Alerta</h3>
            <p class="text-gray-700">Monitoreo de intensidad sonora</p>
        </div>
        @endif
        
        @if (Auth::user()->isJefeNodo())
        <div class="bg-yellow-100 p-4 rounded-lg">
            <h3 class="font-bold text-lg mb-2">Localización</h3>
            <p class="text-gray-700">Mapa de estaciones</p>
        </div>
        
        <div class="bg-purple-100 p-4 rounded-lg">
            <h3 class="font-bold text-lg mb-2">Reportes</h3>
            <p class="text-gray-700">Generación de reportes</p>
        </div>
        @endif
    </div>
</div>
@endsection