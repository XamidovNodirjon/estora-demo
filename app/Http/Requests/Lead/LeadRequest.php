<?php

namespace App\Http\Requests\Lead;

use App\Enums\LeadFormMode;
use App\Repositories\ManagerAssignmentRepository;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LeadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Missing mode (e.g. edit modal) falls back to simple: details stay optional.
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'mode' => LeadFormMode::tryFrom((string) $this->input('mode'))?->value ?? LeadFormMode::Simple->value,
        ]);
    }

    public function rules(): array
    {
        return [
            'mode' => ['required', Rule::enum(LeadFormMode::class)],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'description' => ['nullable', 'string', 'max:5000'],
            'manager_id' => [
                'nullable',
                'integer',
                Rule::in(app(ManagerAssignmentRepository::class)->getManagers()->pluck('id')->all()),
            ],
            ...$this->detailRules(),
        ];
    }

    /**
     * Region, city and category: required in detailed mode, optional otherwise.
     * City must always belong to the selected region.
     */
    protected function detailRules(): array
    {
        $presence = $this->formMode()->requiresDetails() ? 'required' : 'nullable';

        return [
            'region_id' => [$presence, 'integer', 'exists:regions,id'],
            'city_id' => [
                $presence,
                'integer',
                'required_with:region_id',
                Rule::exists('cities', 'id')->where('region_id', (int) $this->input('region_id')),
            ],
            'category_id' => [$presence, 'integer', 'exists:categories,id'],
        ];
    }

    protected function formMode(): LeadFormMode
    {
        return LeadFormMode::from($this->input('mode'));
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
            'region_id.required' => 'Viloyatni tanlash majburiy.',
            'region_id.exists' => 'Tanlangan viloyat topilmadi.',
            'city_id.required' => 'Tumanni tanlash majburiy.',
            'city_id.required_with' => 'Viloyat tanlangan bo\'lsa, tumanni ham tanlang.',
            'city_id.exists' => 'Tanlangan tuman ushbu viloyatga tegishli emas.',
            'category_id.required' => 'Kategoriyani tanlash majburiy.',
            'category_id.exists' => 'Tanlangan kategoriya topilmadi.',
        ];
    }
}
