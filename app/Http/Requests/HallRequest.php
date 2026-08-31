<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class HallRequest extends FormRequest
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
            'name' => 'required|string|max:255',
            'type' => 'required|in:2D,3D,IMAX,standard,premium,VIP',
            'capacity' => 'required|integer|min:10',
            'description' => 'nullable|string',
            'layout' => 'nullable|string',
            'status' => 'required|in:active,maintenance,inactive',
        ];
    }
}
