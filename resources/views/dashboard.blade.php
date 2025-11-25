@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="dashboard">
    <h2>Dashboard Principal</h2>
    <div class="grid">
        <div class="card">
            <h3>Gráfico de Usuarios</h3>
            <p>Visualiza los usuarios registrados por mes</p>
            <a href="{{ route('users.chart') }}" class="btn">Ver Gráfico</a>
        </div>
        <div class="card">
            <h3>Gráfico de Pokémon</h3>
            <p>Datos reales desde PokeAPI</p>
            <a href="{{ route('pokemon.chart') }}" class="btn">Ver Gráfico</a>
        </div>
    </div>
</div>
@endsection