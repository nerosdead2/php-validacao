@foreach ($albuns as $album)
    <div>
        <h3>{{$album->nome }}</h3>
        <p>{{$album->artista }}</p>
        <img src="{{$album->url_imagem }}">
    </div>
@endforeach