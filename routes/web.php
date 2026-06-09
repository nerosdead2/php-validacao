<?php

use App\Http\Controllers\AlbumController;
use App\Models\album;
use App\Models\Music;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hello', function (Request $request) {
    Log::info("Meu dado");
    return "Hello World";
});


Route::get("/musics", function (Request $request) {
    $musics = Music::all();

    return view('musics.index',  ['musics' => $musics]);
});

Route::get("/create-test-music", function (Request $request) {
    $musics = Music::create([
        "name" => 'Delírios',
        "artist" => 'FBC',
        "album" => 'BAILE',
        "duration_seg" => 180,
    ]);

    return $musics;
});

Route::get('/albums', function (Request $request) {
    $albuns = album::all();
    return $albuns;
});

Route::get('/create-test-albums', function (Request $request) {
    $albuns = album::create([
        "nome" => 'Ten',
        "artista" => 'Pearl Jam',
        "ano_lancamento" => 1991,
        "url_imagem" => 'https://upload.wikimedia.org/wikipedia/pt/d/da/Pearl_Jam_-_Ten.jpg'
    ]);
    return $albuns;
});

Route::get("/users", function (Request $request) {
    $users = User::all();
    return $users;
});


/*Route::get("/home", function (Request $request) {
    $nome = 'Renato';
    return view("home", [
        'nome' => $nome
    ]);
});

Route::get("/home2", function (Request $request) {
    $nome = 'Maria';
    $logado = true;
    return view("home", [
        'nome' => $nome,
        'logado' => $logado
    ]);

    return view('home', compact('nome', 'logado'));
});


Route::get('/maracatu', function (Request $request) {
    $lista = ['Agbê', 'Caixa', "Alfaia", "Gonguê"];

    return view("maracatu", compact("lista"));

});*/

Route::get("/views", function (Request $request) {
    $nome = "Markiplier";
    $tarefas = ["Estudar Blade","Salvar o mundo","Dormir"];
    return view("perfil", [
        "nome" => $nome,
        "tarefas" => $tarefas
    ]);
});

Route::get("/pagina", function (Request $request) {
    return view("pagina");
});

Route::resource("albuns", AlbumController::class);