<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class BookRequest extends FormRequest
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
            //
            'titre' => 'required|string|min:2|max:255',
            'isbn' => 'required|string|unique:books,isbn,' . $this->book?->id,
            'annee' => 'required|integer|min:1000|max:' . date('Y'),
            'resume' => 'nullable|string|max:2000',
            'nb_pages' => 'required|integer|min:1',
            'etat' => 'required|in:neuf,bon,abîmé',
            'author_id' => 'required|exists:authors,id',
            'genres' => 'nullable|array',
            'genres.*' => 'exists:genres,id',
        ];
    }
}
