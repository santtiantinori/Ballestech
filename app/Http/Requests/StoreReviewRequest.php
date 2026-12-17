<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreReviewRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'rating' => ['required', 'integer', 'between:1,5'],
            'comment' => ['required', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'rating.required' => 'Elegí una puntuación.',
            'rating.between' => 'La puntuación debe estar entre 1 y 5.',
            'comment.required' => 'Escribí un comentario.',
            'comment.max' => 'El comentario admite hasta 1000 caracteres.',
        ];
    }
}
