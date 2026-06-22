@extends('layouts.app')

@section('title', 'Dashboard')

@section('main-class', 'users chart-page')

@section('content')

    {{-- COPIAS DAQUI --}}
    <h2 class="main-title">Dashboard</h2>

    {{-- Stat Cards --}}
    <div class="row stat-cards">
        ... copias os 4 cards ...
    </div>

    {{-- Linha com gráfico + tabela + categorias --}}
    <div class="row">
        <div class="col-lg-9">
            ... gráfico + tabela de posts ...
        </div>
        <div class="col-lg-3">
            ... customers chart + top categories ...
        </div>
    </div>
    {{-- ATÉ AQUI --}}

@endsection