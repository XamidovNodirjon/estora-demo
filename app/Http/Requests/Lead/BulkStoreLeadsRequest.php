<?php

namespace App\Http\Requests\Lead;

use App\Http\Requests\Lead\Concerns\LeadDetailRules;
use App\Services\LeadService;
use App\Support\PhoneNumber;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Bulk tab: shared category / region / city and up to LeadService::BULK_CREATE_LIMIT phone rows.
 */
class BulkStoreLeadsRequest extends FormRequest
{
    use LeadDetailRules;

    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Drop empty rows and bring valid phones into one format before validation.
     * Invalid phones are kept as typed so the user sees what was wrong.
     */
    protected function prepareForValidation(): void
    {
        $entries = collect($this->input('entries', []))
            ->filter(fn ($entry) => is_array($entry))
            ->map(fn (array $entry) => [
                'name' => trim((string) ($entry['name'] ?? '')),
                'phone' => trim((string) ($entry['phone'] ?? '')),
            ])
            ->reject(fn (array $entry) => $entry['name'] === '' && $entry['phone'] === '')
            ->map(fn (array $entry) => [
                ...$entry,
                'phone' => PhoneNumber::format($entry['phone']) ?? $entry['phone'],
            ])
            ->values()
            ->all();

        $this->merge(['entries' => $entries]);
    }

    public function rules(): array
    {
        return [
            ...$this->detailRules(required: true),
            'description' => ['nullable', 'string', 'max:5000'],
            'manager_id' => $this->managerRule(),
            'entries' => ['required', 'array', 'min:1', 'max:' . LeadService::BULK_CREATE_LIMIT],
            'entries.*.name' => ['nullable', 'string', 'max:255'],
            'entries.*.phone' => [
                'required',
                'distinct',
                fn (string $attribute, mixed $value, \Closure $fail) => PhoneNumber::isValid($value)
                    ?: $fail('Telefon raqam noto\'g\'ri. Masalan: +998 90 123 45 67'),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            ...$this->detailMessages(),
            'description.max' => 'Tavsif 5000 ta belgidan oshmasligi kerak.',
            'manager_id.in' => 'Tanlangan menejer topilmadi.',
            'entries.required' => 'Kamida bitta telefon raqam kiriting.',
            'entries.min' => 'Kamida bitta telefon raqam kiriting.',
            'entries.max' => 'Bir martada ko\'pi bilan ' . LeadService::BULK_CREATE_LIMIT . ' ta lid qo\'shish mumkin.',
            'entries.*.name.max' => 'Ism 255 ta belgidan oshmasligi kerak.',
            'entries.*.phone.required' => 'Telefon raqamni kiriting.',
            'entries.*.phone.distinct' => 'Bu raqam formada takrorlangan.',
        ];
    }
}
