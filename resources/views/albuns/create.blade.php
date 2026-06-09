<form action="/albuns" method="post">
    @csrf
    <input type="text" name="title" value="{{ old("title") }}" placeholder="Título">
    <input type="text" name="artist" value="{{  old("artist") }}" placeholder="Artista">
    <input type="text" name="release_year" value="{{  old("release_year") }}" placeholder="Ano de lançamento">
    <input type="text" name="genre" value="{{  old("genre") }}" placeholder="Gênero">
    <button type="submit">Criar</button>
    @error("title")
    <span style="color: red;">{{ $message }}</span>
    @enderror
    @error("artist")
    <span style="color: red;">{{ $message }}</span>
    @enderror
    @error("release_year")
    <span style="color: red;">{{ $message }}</span>
    @enderror
    @error("genre")
    <span style="color: red;">{{ $message }}</span>
    @enderror
</form>