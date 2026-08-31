<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreMovieRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'original_title' => 'nullable|string|max:255',
            'release_date' => 'required|date',
            'description' => 'nullable|string',
            'genre' => 'nullable|string|max:255',
            'duration' => 'nullable|integer|min:1',
            'language' => 'nullable|string|max:255',
            'rating' => 'nullable|numeric|min:0|max:10',
            'age_rating' => 'nullable|string|max:50',
            'country' => 'nullable|string|max:255',
            'director' => 'nullable|string|max:255',
            'cast' => 'nullable|string',
            'trailer_url' => 'nullable|url|max:255',
            'poster' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_published' => 'nullable|boolean',
            'is_featured' => 'nullable|boolean',
            'status' => 'required|string',
        ];
    }
}
