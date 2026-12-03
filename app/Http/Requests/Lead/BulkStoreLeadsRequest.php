<?php

namespace App\Http\Requests\Lead;

use App\DTOs\LeadDto;
use App\Http\Requests\Lead\Concerns\LeadDetailRules;
use App\Models\Lead;
use App\Support\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Bulk tab: one lead with required category / region / city and up to Lead::MAX_PHONES numbers.
 */
class BulkStoreLeadsRequest extends FormRequest
{
    use LeadDetailRules;

    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Bring valid phones into one format, then drop empty and repeated ones.
     * Invalid phones are kept as typed so the user sees what was wrong.
     */
    protected function prepareForValidation(): void
    {
        $phones = collect($this->input('phones', []))
            ->filter(fn ($phone) => is_scalar($phone))
            ->map(fn ($phone) => PhoneNumber::format((string) $phone) ?? trim((string) $phone))
            ->all();

        $this->merge(['phones' => LeadDto::phoneList(['phones' => $phones])]);
    }

    public function rules(): array
    {
        return [
            ...$this->detailRules(required: true),
            'name' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'manager_id' => $this->managerRule(),
            'phones' => ['required', 'array', 'min:1', 'max:' . Lead::MAX_PHONES],
            'phones.*' => [
                'required',
                'string',
                fn (string $attribute, mixed $value, \Closure $fail) => PhoneNumber::isValid($value)
                    ?: $fail('Telefon raqam noto\'g\'ri. Masalan: +998 90 123 45 67'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            ...$this->detailMessages(),
            'name.max' => 'Ism 255 ta belgidan oshmasligi kerak.',
            'description.max' => 'Tavsif 5000 ta belgidan oshmasligi kerak.',
            'manager_id.in' => 'Tanlangan menejer topilmadi.',
            'phones.required' => 'Kamida bitta telefon raqam kiriting.',
            'phones.min' => 'Kamida bitta telefon raqam kiriting.',
            'phones.max' => 'Bitta lidga ko\'pi bilan ' . Lead::MAX_PHONES . ' ta raqam kiritish mumkin.',
        ];
    }
}
