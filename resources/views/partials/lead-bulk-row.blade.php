{{--
    One phone row of the bulk lead form.
    Params: $index (int, or '__INDEX__' inside the JS template), $entry (['name' => ?, 'phone' => ?])
--}}
@php
    $entry = $entry ?? [];
    $phoneError = is_int($index) ? $errors->first("entries.{$index}.phone") : null;
    $nameError = is_int($index) ? $errors->first("entries.{$index}.name") : null;
    $inputClass = 'block w-full px-3 py-2.5 rounded-xl bg-gray-50 border text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0084ff] focus:bg-white transition-all text-sm';
@endphp
<div class="flex items-start gap-2" data-bulk-row>
    <span data-row-number class="w-6 h-10 flex-shrink-0 flex items-center justify-center rounded-lg bg-blue-50 text-[#0084ff] text-xs font-bold">{{ is_int($index) ? $index + 1 : '' }}</span>
    <div class="flex-1 min-w-0 space-y-2">
        <input type="text" name="entries[{{ $index }}][phone]" value="{{ $entry['phone'] ?? '' }}" required
            data-phone-input inputmode="tel" autocomplete="off" maxlength="30"
            class="{{ $inputClass }} font-mono {{ $phoneError ? 'border-red-300' : 'border-gray-200' }}"
            placeholder="+998 90 123 45 67">
        @if($phoneError)
            <p class="text-[11px] text-red-600">{{ $phoneError }}</p>
        @endif
        <input type="text" name="entries[{{ $index }}][name]" value="{{ $entry['name'] ?? '' }}" maxlength="255"
            class="{{ $inputClass }} {{ $nameError ? 'border-red-300' : 'border-gray-200' }}"
            placeholder="Ism (ixtiyoriy)">
        @if($nameError)
            <p class="text-[11px] text-red-600">{{ $nameError }}</p>
        @endif
    </div>
    <button type="button" data-remove-row title="Qatorni o'chirish"
        class="w-8 h-10 flex-shrink-0 flex items-center justify-center rounded-lg text-gray-400 hover:text-red-600 hover:bg-red-50 transition-colors">
        <i class="fa-solid fa-xmark"></i>
    </button>
</div>
