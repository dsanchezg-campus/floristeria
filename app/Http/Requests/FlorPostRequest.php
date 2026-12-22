<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Enum;
use App\Enums\Temporadas;

#[FailOnUnknownFields]
class FlorPostRequest extends FormRequest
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

        if ($this->isMethod('post')) {
            $rules = [
                'nombre' => 'required|string|max:255',
                'color' => 'required|string|max:255',
                'temporada' => ['required', new Enum(Temporadas::class)],
                'precio' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'imagen' => [
                    'required',
                    'image',
                    'mimes:jpg,png,jpeg,webp,gif',
                    'max:2048', // 2 MB
                ],
            ];

        } elseif( $this->isMethod('put') || $this->isMethod('patch')) {
            $rules = [
                'nombre' => 'required|string|max:255',
                'color' => 'required|string|max:255',
                'temporada' => ['required', new Enum(Temporadas::class)],
                'precio' => 'required|numeric|min:0',
                'stock' => 'required|integer|min:0',
                'imagen' => [
                    'nullable',
                    'image',
                    'mimes:jpg,png,jpeg,webp,gif',
                    'max:2048', // 2 MB
                ]
            ];
        } else {
            $rules= [
                'nombre' => 'nullable|string|max:255',
                'color' => 'nullable|string|max:255',
                'temporada' => ['nullable', new Enum(Temporadas::class)],
                'disponible' => 'nullable|in:disponible,no disponible',
                'imagen' => 'nullable|image|mimes:jpg,png,jpeg,webp,gif|max:2048',
            ];
        }
        return $rules;
    }

    public function messages(): array
    {
        if ($this->isMethod('post') || $this->isMethod('put') || $this->isMethod('patch')) {
            $messages = [
                'nombre.required' => 'El nombre es obligatorio',
                'color.required' => 'El color es obligatorio',
                'temporada.required' => 'La temporada es obligatoria',
                'temporada.in' => 'La temporada debe ser primavera, verano, otoño o invierno',
                'precio.required' => 'El precio es obligatorio',
                'precio.numeric' => 'El precio debe ser un número',
                'precio.min' => 'El precio debe ser mayor o igual a 0',
                'stock.required' => 'El stock es obligatorio',
                'stock.integer' => 'El stock debe ser un número entero',
                'stock.min' => 'El stock debe ser mayor o igual a 0',
                'imagen.required' => 'La imagen es obligatoria',
                'imagen.image' => 'El archivo debe ser una imagen',
                'imagen.mimes' => 'La imagen debe ser un archivo de tipo: jpg, png, jpeg, gif',
                'imagen.max' => 'La imagen no debe ser mayor a 2 MB',
            ];
        } else {
            $messages = [
                'nombre.string' => 'El nombre debe ser una cadena de texto',
                'color.string' => 'El color debe ser una cadena de texto',
                'temporada' => 'La temporada debe ser Primavera, Verano, Otoño o Invierno',
                'disponible.in' => 'El valor de disponible debe ser "disponible" o "no disponible"',
                'imagen.image' => 'El archivo debe ser una imagen',
                'imagen.mimes' => 'La imagen debe ser un archivo de tipo: jpg, png, jpeg, gif',
                'imagen.max' => 'La imagen no debe ser mayor a 2 MB',
            ];
        }
        return $messages;
    }
}
