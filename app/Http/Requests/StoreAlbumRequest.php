<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use function Laravel\Prompts\title;

class StoreAlbumRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            "title" => ["required","string","max:255"],
            "artist"=> ["required","string",""],
            "release_year"=> ["required","integer","min:1900"],
            "genre"=> ["required","string",""],
        ];
    }
    public function messages(): array{
        return [
            "title.required" => "Título necessário!",
            "artist.required" => "Artista necessário!",
            "release_year.required" => "Ano de lançamento necessário!",
            "genre.required" => "Gênero necessário!"
        ];
    }
}
