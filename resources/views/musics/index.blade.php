@extends('layout')

@section('title', "Maracatu")
@section('content')
    @foreach ($musics as $music)
    <div>
    <p> {{ $music->name }}</p>    
    <p> {{ $music->artist }}</p>    
    <p> {{ $music->album }}</p>    
</div>
    @endforeach
@endsection