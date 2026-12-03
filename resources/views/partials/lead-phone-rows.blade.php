{{--
    Phone list of one lead: add / remove rows, first row is the main number. Driven by initPhoneRows() in leads.index.
    Params:
      $limit    - max numbers (Lead::MAX_PHONES)
      $phones   - initial numbers (optional, one empty row by default)
      $formatUz - auto-format Uzbek numbers and split pasted lists into rows (optional, false by default)
      $hint     - help text under the rows (optional)
      $withErrors - show "phones.N" validation errors under rows (optional, false by default)
--}}
@php
    $phones = array_values($phones ?? []) ?: [''];
    $formatUz = $formatUz ?? false;
    $withErrors = $withErrors ?? false;
@endphp
<div data-phone-rows data-limit="{{ $limit }}" @if($formatUz) data-format-uz @endif>
    <div class="flex items-center justify-between mb-2">
        <label class="text-xs font-semibold text-gray-500 uppercase tracking-wider">
            Telefon raqamlar <span class="text-gray-400">(<span data-row-count>{{ count($phones) }}</span>/{{ $limit }})</span>
        </label>
        <button type="button" data-add-row
            class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-lg text-xs font-semibold text-[#0084ff] hover:bg-blue-50 disabled:opacity-40 disabled:cursor-not-allowed transition-colors">
            <i class="fa-solid fa-plus"></i> Raqam qo'shish
        </button>
    </div>
    <div data-rows class="space-y-2">
        @foreach($phones as $index => $phone)
            @include('partials.lead-bulk-row', ['index' => $index, 'phone' => $phone, 'withErrors' => $withErrors])
        @endforeach
    </div>
    @if(!empty($hint))
        <p class="mt-2 text-[11px] text-gray-400">
            <i class="fa-regular fa-lightbulb"></i> {{ $hint }}
        </p>
    @endif
    <p data-limit-warning class="hidden mt-1 text-[11px] font-semibold text-amber-600">
        Ko'pi bilan {{ $limit }} ta raqam kiritish mumkin, ortiqchalari qo'shilmadi.
    </p>
    <template data-row-template>
        @include('partials.lead-bulk-row', ['index' => '__INDEX__', 'phone' => ''])
    </template>
</div>
