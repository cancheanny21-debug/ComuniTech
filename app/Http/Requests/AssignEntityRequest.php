<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AssignEntityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('assignEntity', $this->route('report')) ?? false;
    }

    public function rules(): array
    {
        return [
            'responsible_entity_id' => ['required', 'exists:responsible_entities,id'],
            'management_channel' => ['nullable', 'string', 'max:80'],
            'reference_document' => ['nullable', 'string', 'max:120'],
            'management_notes' => ['required', 'string', 'min:5', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return [
            'responsible_entity_id.required' => 'Selecciona una entidad responsable.',
            'management_notes.required' => 'Describe la gestión realizada ante la entidad.',
        ];
    }
}
