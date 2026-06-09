@extends('layout')

@section('title', "Home")
@section('content')
    @if(isset($logado))

        Olá, {{ $nome }}
    @else 
        Realize seu cadastro
        <x-botao>
            Clique aqui
        </x-botao>
    @endif
@endsection