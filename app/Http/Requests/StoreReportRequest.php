<?php

namespace App\Http\Requests;

use App\Enums\ReportPriority;
use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        $maxImages = (int) Setting::getValue('max_report_images', 4);
        $maxSizeKb = (int) Setting::getValue('max_image_size_kb', 4096);

        return [
            'title' => ['required', 'string', 'min:6', 'max:180'],
            'category_id' => ['required', 'exists:categories,id'],
            'sector_id' => ['required', 'exists:sectors,id'],
            'description' => ['required', 'string', 'min:15', 'max:3000'],
            'address_reference' => ['required', 'string', 'min:5', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'priority' => ['nullable', Rule::in(ReportPriority::values())],
            'is_public' => ['nullable', 'boolean'],
            'show_exact_location' => ['nullable', 'boolean'],
            'images' => ['nullable', 'array', "max:{$maxImages}"],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', "max:{$maxSizeKb}"],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Ingresa un título descriptivo del problema.',
            'title.min' => 'El título debe tener al menos 6 caracteres.',
            'category_id.required' => 'Selecciona una categoría.',
            'sector_id.required' => 'Selecciona el sector o barrio de Calderón.',
            'description.required' => 'Describe el problema con detalle.',
            'description.min' => 'La descripción debe tener al menos 15 caracteres.',
            'address_reference.required' => 'Indica una dirección o referencia cercana.',
            'images.max' => 'Has superado el máximo de fotografías permitidas.',
            'images.*.image' => 'Cada archivo adjunto debe ser una imagen válida.',
            'images.*.mimes' => 'Solo se permiten imágenes JPG, JPEG, PNG o WEBP.',
            'images.*.max' => 'Una de las imágenes supera el tamaño máximo permitido.',
        ];
    }
}
