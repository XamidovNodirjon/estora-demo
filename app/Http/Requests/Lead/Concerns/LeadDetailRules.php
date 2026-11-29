<?php

namespace App\Http\Requests\Lead\Concerns;

use Illuminate\Validation\Rule;

/**
 * Shared validation for lead region / city / category fields.
 */
trait LeadDetailRules
{
    /**
     * City must always belong to the selected region.
     */
    protected function detailRules(bool $required): array
    {
        $presence = $required ? 'required' : 'nullable';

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

    protected function detailMessages(): array
    {
        return [
            'region_id.required' => 'Viloyatni tanlash majburiy.',
            'region_id.exists' => 'Tanlangan viloyat topilmadi.',
            'city_id.required' => 'Tumanni tanlash majburiy.',
            'city_id.required_with' => 'Viloyat tanlangan bo\'lsa, tumanni ham tanlang.',
            'city_id.exists' => 'Tanlangan tuman ushbu viloyatga tegishli emas.',
            'category_id.required' => 'Kategoriyani tanlash majburiy.',
            'category_id.exists' => 'Tanlangan kategoriya topilmadi.',
        ];
    }

    protected function managerRule(): array
    {
        return [
            'nullable',
            'integer',
            Rule::in(app(\App\Repositories\ManagerAssignmentRepository::class)->getManagers()->pluck('id')->all()),
        ];
    }
}
