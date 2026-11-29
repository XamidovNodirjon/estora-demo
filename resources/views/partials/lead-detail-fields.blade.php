{{--
    Lead location + category fields (shared by create and edit forms).
    Params:
      $regions     - Region collection with cities
      $categories  - Category collection
      $idPrefix    - unique id prefix for the form (e.g. 'createLead', 'editLead')
      $selected    - ['region_id' => ?, 'city_id' => ?, 'category_id' => ?]
      $required    - mark fields as required (detailed mode)
--}}
@php
    $selected = $selected ?? [];
    $required = $required ?? false;
    $fieldClass = 'block w-full px-4 py-2.5 rounded-xl bg-gray-50 border border-gray-200 text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0084ff] focus:bg-white transition-all text-sm';
    $labelClass = 'block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2';
@endphp

<div class="space-y-4">
    <div>
        <label for="{{ $idPrefix }}Category" class="{{ $labelClass }}">Kategoriya</label>
        <select name="category_id" id="{{ $idPrefix }}Category" class="{{ $fieldClass }}" @required($required)>
            <option value="">— Kategoriyani tanlang —</option>
            @foreach($categories as $categoryOption)
                <option value="{{ $categoryOption->id }}" @selected(($selected['category_id'] ?? null) == $categoryOption->id)>{{ $categoryOption->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
        <div>
            <label for="{{ $idPrefix }}Region" class="{{ $labelClass }}">Viloyat</label>
            <select name="region_id" id="{{ $idPrefix }}Region" class="{{ $fieldClass }}"
                data-region-select data-city-select="#{{ $idPrefix }}City" @required($required)>
                <option value="">— Viloyat —</option>
                @foreach($regions as $regionOption)
                    <option value="{{ $regionOption->id }}" @selected(($selected['region_id'] ?? null) == $regionOption->id)>{{ $regionOption->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="{{ $idPrefix }}City" class="{{ $labelClass }}">Tuman / Shahar</label>
            <select name="city_id" id="{{ $idPrefix }}City" class="{{ $fieldClass }}" @required($required)>
                <option value="">— Tuman —</option>
                @foreach($regions as $regionOption)
                    @foreach($regionOption->cities as $cityOption)
                        <option value="{{ $cityOption->id }}" data-region-id="{{ $regionOption->id }}" @selected(($selected['city_id'] ?? null) == $cityOption->id)>{{ $cityOption->name }}</option>
                    @endforeach
                @endforeach
            </select>
        </div>
    </div>
</div>
