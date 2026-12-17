<?php

namespace App\Http\Requests;

use App\Enums\ReportPriority;
use App\Models\Setting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('update', $this->route('report')) ?? false;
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
}
