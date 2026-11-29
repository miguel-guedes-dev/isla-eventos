@extends('layouts.app')

@section('titulo', $evento->titulo)

@section('conteudo')
    @if ($evento->inscritos >= $evento->vagas)
        <x-alerta tipo="aviso">Este evento está esgotado.</x-alerta>
    @endif
    <h1>{{ $evento->titulo }}</h1>
    <p>Tipo: <a href="{{ route('tipos.show', $evento->tipo->slug) }}">{{ $evento->tipo->nome }}</a></p>
    <p>{{ $evento->data->format('d/m/Y') }}</p>
    <p>{{ $evento->local }}</p>
    <p>{{ 'Inscritos: ' . $evento->inscritos . ' de ' . $evento->vagas }}</p>
    @if ($evento->descricao)
        <p>{{ $evento->descricao }}</p>
    @endif
    <a href="{{ route('eventos.index') }}">Voltar aos Eventos</a>
@endsection
