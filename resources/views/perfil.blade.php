Olá, {{ $nome }}

@foreach ($tarefas as $item)
    @if ($loop ->first)
        <strong><li> {{ $item }}</li> </strong>
    @else
        <li>{{ $item }}</li>
    @endif 
@endforeach