<?php

namespace App\Http\Requests;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateReportStatusRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manageStatus', $this->route('report')) ?? false;
    }

    public function rules(): array
    {
        return [
            'status' => ['required', Rule::in(ReportStatus::values())],
            'priority' => ['nullable', Rule::in(ReportPriority::values())],
            'observations' => ['required', 'string', 'min:5', 'max:2000'],
            'confirm_resolution' => ['nullable', 'boolean'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->input('status') === ReportStatus::RESUELTO->value && ! $this->boolean('confirm_resolution')) {
                $validator->errors()->add(
                    'confirm_resolution',
                    'Debes confirmar explícitamente la verificación de solución antes de marcar el reporte como Resuelto.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'status.required' => 'Selecciona el nuevo estado del reporte.',
            'observations.required' => 'Ingresa las observaciones de seguimiento para el cambio de estado.',
            'observations.min' => 'Las observaciones deben tener al menos 5 caracteres.',
        ];
    }
}
