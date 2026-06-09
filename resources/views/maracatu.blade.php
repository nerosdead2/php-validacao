@extends('layout')

@section('title', "Maracatu")
@section('content')
    @foreach ($lista as $item)
    <li> {{ $item }}</li>    
    @endforeach
@endsection