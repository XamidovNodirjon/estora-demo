<?php

namespace App\Http\Requests\Lead;

use App\DTOs\LeadDto;
use App\Http\Requests\Lead\Concerns\LeadDetailRules;
use App\Models\Lead;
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

    /**
     * Simple tab sends one "phone", edit modal sends "phones[]" (main number first).
     * Both are turned into one trimmed, unique "phones" list.
     */
    protected function prepareForValidation(): void
    {
        $this->merge(['phones' => LeadDto::phoneList($this->all())]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'phones' => ['required', 'array', 'min:1', 'max:' . Lead::MAX_PHONES],
            'phones.*' => ['required', 'string', 'max:30'],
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
            'phones.required' => 'Telefon raqamini kiritish majburiy.',
            'phones.min' => 'Telefon raqamini kiritish majburiy.',
            'phones.max' => 'Bitta lidga ko\'pi bilan ' . Lead::MAX_PHONES . ' ta raqam kiritish mumkin.',
            'phones.*.max' => 'Telefon raqami 30 ta belgidan oshmasligi kerak.',
            'description.max' => 'Tavsif 5000 ta belgidan oshmasligi kerak.',
            'manager_id.in' => 'Tanlangan menejer topilmadi.',
            ...$this->detailMessages(),
        ];
    }
}
