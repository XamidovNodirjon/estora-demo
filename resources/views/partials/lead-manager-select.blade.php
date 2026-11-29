{{--
    Optional manager select for lead forms.
    Params: $managers, $selected (manager id or null)
--}}
<div>
    <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">Menejerga biriktirish</label>
    <select name="manager_id"
        class="block w-full px-4 py-2.5 rounded-xl bg-gray-50 border border-gray-200 text-gray-800 focus:outline-none focus:ring-2 focus:ring-[#0084ff] focus:bg-white transition-all text-sm">
        <option value="">— Biriktirilmagan —</option>
        @foreach($managers as $managerOption)
            <option value="{{ $managerOption->id }}" @selected(($selected ?? null) == $managerOption->id)>{{ $managerOption->name }}</option>
        @endforeach
    </select>
    @if($managers->isEmpty())
        <p class="text-[11px] text-amber-600 mt-1.5">Tizimda menejer roli bilan foydalanuvchi yo'q.</p>
    @endif
</div>
