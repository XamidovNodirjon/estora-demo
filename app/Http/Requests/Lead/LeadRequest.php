<?php

namespace App\Http\Requests\Lead;

use App\Http\Requests\Lead\Concerns\LeadDetailRules;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Single lead create (simple tab) and update (edit modal).
 * Region / city / category are optional here.
 */
class LeadRequest extends FormRequest
{
    use LeadDetailRules;

    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:5000'],
            'manager_id' => $this->managerRule(),
            ...$this->detailRules(required: false),
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Lid ismini kiritish majburiy.',
            'name.max' => 'Ism 255 ta belgidan oshmasligi kerak.',
            'phone.required' => 'Telefon raqamini kiritish majburiy.',
            'phone.max' => 'Telefon raqami 30 ta belgidan oshmasligi kerak.',
            'description.max' => 'Tavsif 5000 ta belgidan oshmasligi kerak.',
            'manager_id.in' => 'Tanlangan menejer topilmadi.',
            ...$this->detailMessages(),
        ];
    }
}
