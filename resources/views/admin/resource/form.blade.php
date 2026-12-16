@extends('admin.layout')
@php $editing = $item->exists; @endphp
@section('title', ($editing ? 'Edit ' : 'Add ').$cfg['singular'])
@section('heading', $cfg['icon'].' '.($editing ? 'Edit ' : 'Add ').$cfg['singular'])
@section('content')
<form method="POST" enctype="multipart/form-data" class="bg-white rounded-xl shadow p-6 max-w-4xl space-y-5"
      action="{{ $editing ? route('admin.resource.update', [$resource, $item->id]) : route('admin.resource.store', $resource) }}">
    @csrf
    @if ($editing) @method('PUT') @endif

    @foreach ($cfg['fields'] as $f)
        @php
            $name = $f['name'];
            $value = old($name, $item->$name ?? ($f['default'] ?? null));
            if ($f['type'] === 'multi_select') $value = old($name, $editing ? $item->categories->modelKeys() : []);
        @endphp
        <div>
            @if ($f['type'] === 'checkbox')
                <label class="flex items-center gap-2">
                    <input type="checkbox" name="{{ $name }}" value="1" @checked(old($name, $editing ? $item->$name : true)) class="w-4 h-4">
                    <span class="text-sm font-medium">{{ $f['label'] }}</span>
                </label>
            @else
                <label class="block text-sm font-medium mb-1">{{ $f['label'] }}</label>
                @switch($f['type'])
                    @case('textarea')
                        <textarea name="{{ $name }}" rows="{{ $f['rows'] ?? 4 }}" class="w-full border rounded-lg px-3 py-2">{{ $value }}</textarea>
                        @break
                    @case('richtext')
                        @include('admin.resource.partials.rich-text-editor', ['name' => $name, 'value' => $value, 'label' => $f['label']])
                        @break
                    @case('itinerary')
                        @php
                            $days = old('itinerary_days', $editing ? $item->itinerary_days : []);
                            $days = is_array($days) && count($days) ? $days : [['title' => 'Day 1', 'content' => '']];
                        @endphp
                        <div data-itinerary-editor data-next-index="{{ count($days) }}" class="space-y-4">
                            <div data-itinerary-days class="space-y-4">
                                @foreach ($days as $index => $day)
                                    <div data-itinerary-day class="border border-gray-200 rounded-lg p-4 space-y-3">
                                        <div class="flex items-center justify-between gap-3">
                                            <span class="text-sm font-semibold text-gray-700">Itinerary day</span>
                                            <button type="button" data-remove-day class="text-sm text-red-600 hover:underline">Remove day</button>
                                        </div>
                                        <input name="itinerary_days[{{ $index }}][title]" value="{{ old('itinerary_days.'.$index.'.title', $day['title'] ?? '') }}" placeholder="Day 1 - Arrival in Varanasi" class="w-full border rounded-lg px-3 py-2">
                                        @include('admin.resource.partials.rich-text-editor', ['name' => 'itinerary_days['.$index.'][content]', 'value' => old('itinerary_days.'.$index.'.content', $day['content'] ?? ''), 'label' => 'Day '.($index + 1).' itinerary details'])
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" data-add-day class="border border-orange-600 px-4 py-2 text-sm font-medium text-orange-700 hover:bg-orange-50">Add itinerary day</button>
                            <p class="text-xs text-gray-500">Add a title and detailed description for each day. These appear in the itinerary tab on the Yatra page.</p>
                            <template data-itinerary-template>
                                <div data-itinerary-day class="border border-gray-200 rounded-lg p-4 space-y-3">
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="text-sm font-semibold text-gray-700">Itinerary day</span>
                                        <button type="button" data-remove-day class="text-sm text-red-600 hover:underline">Remove day</button>
                                    </div>
                                    <input name="itinerary_days[__INDEX__][title]" value="Day __DAY__" placeholder="Day __DAY__ - Arrival in Varanasi" class="w-full border rounded-lg px-3 py-2">
                                    @include('admin.resource.partials.rich-text-editor', ['name' => 'itinerary_days[__INDEX__][content]', 'value' => '', 'label' => 'Day __DAY__ itinerary details'])
                                </div>
                            </template>
                        </div>
                        @break
                    @case('hotel_options')
                        @php
                            $hotelOptions = old($name, $editing ? ($item->hotel_options ?? []) : []);
                            $hotelOptions = is_array($hotelOptions) ? $hotelOptions : [];
                        @endphp
                        <div data-hotel-editor x-data="{ activeTier: '{{ array_key_first($f['tiers']) }}' }" class="space-y-4">
                            <div role="tablist" aria-label="Hotel categories" class="flex flex-wrap border-b border-gray-200">
                                @foreach ($f['tiers'] as $tier => $label)
                                    <button type="button" role="tab" id="hotel-tab-{{ $tier }}" aria-controls="hotel-panel-{{ $tier }}"
                                            :aria-selected="(activeTier === '{{ $tier }}').toString()"
                                            @click="activeTier = '{{ $tier }}'"
                                            :class="activeTier === '{{ $tier }}' ? 'border-gray-200 border-b-white bg-white text-orange-700' : 'border-transparent text-gray-500 hover:bg-gray-50 hover:text-gray-800'"
                                            class="relative -mb-px rounded-t-lg border px-4 py-2.5 text-sm font-medium">
                                        {{ $label }}
                                    </button>
                                @endforeach
                            </div>
                            @foreach ($f['tiers'] as $tier => $label)
                                @php
                                    $rows = $hotelOptions[$tier] ?? [];
                                    $rows = is_array($rows) && count($rows) ? $rows : [['nights' => '', 'description' => '']];
                                    $nextHotelIndex = max(array_map('intval', array_keys($rows))) + 1;
                                @endphp
                                <div id="hotel-panel-{{ $tier }}" role="tabpanel" aria-labelledby="hotel-tab-{{ $tier }}"
                                     x-show="activeTier === '{{ $tier }}'" @unless ($loop->first) style="display:none" @endunless
                                     data-hotel-tier="{{ $tier }}" data-next-index="{{ $nextHotelIndex }}"
                                     class="overflow-hidden rounded-b-xl border border-gray-200 bg-white">
                                    <div data-hotel-rows class="divide-y divide-gray-100 px-4">
                                        @foreach ($rows as $index => $hotel)
                                            <div data-hotel-row class="grid gap-3 py-4 sm:grid-cols-[8rem_minmax(0,1fr)_auto] sm:items-center">
                                                <label class="text-sm text-gray-600">
                                                    <span class="mb-1 block">Nights</span>
                                                    <input type="number" min="1" max="365" name="hotel_options[{{ $tier }}][{{ $index }}][nights]"
                                                           value="{{ old('hotel_options.'.$tier.'.'.$index.'.nights', $hotel['nights'] ?? '') }}"
                                                           placeholder="e.g. 4" class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-100">
                                                </label>
                                                <label class="text-sm text-gray-600">
                                                    <span class="mb-1 block">Hotel and location</span>
                                                    <input type="text" name="hotel_options[{{ $tier }}][{{ $index }}][description]"
                                                           value="{{ old('hotel_options.'.$tier.'.'.$index.'.description', $hotel['description'] ?? '') }}"
                                                           placeholder="The Soaltee Kathmandu or similar in Kathmandu"
                                                           class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-100">
                                                </label>
                                                <button type="button" data-remove-hotel-row class="justify-self-start text-sm text-red-600 hover:underline sm:mt-6">Remove</button>
                                            </div>
                                        @endforeach
                                    </div>
                                    <div class="border-t border-gray-100 bg-gray-50 px-4 py-3">
                                        <button type="button" data-add-hotel-row class="rounded-md border border-orange-600 px-3 py-2 text-sm font-medium text-orange-700 hover:bg-orange-50">Add hotel</button>
                                    </div>
                                    <template data-hotel-row-template>
                                        <div data-hotel-row class="grid gap-3 py-4 sm:grid-cols-[8rem_minmax(0,1fr)_auto] sm:items-center">
                                            <label class="text-sm text-gray-600">
                                                <span class="mb-1 block">Nights</span>
                                                <input type="number" min="1" max="365" name="hotel_options[__TIER__][__INDEX__][nights]" placeholder="e.g. 4"
                                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-100">
                                            </label>
                                            <label class="text-sm text-gray-600">
                                                <span class="mb-1 block">Hotel and location</span>
                                                <input type="text" name="hotel_options[__TIER__][__INDEX__][description]" placeholder="The Soaltee Kathmandu or similar in Kathmandu"
                                                       class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-100">
                                            </label>
                                            <button type="button" data-remove-hotel-row class="justify-self-start text-sm text-red-600 hover:underline sm:mt-6">Remove</button>
                                        </div>
                                    </template>
                                </div>
                            @endforeach
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Add the suggested hotel and number of nights for each hotel category. Empty rows are not saved.</p>
                        @break
                    @case('faq_list')
                        @php
                            $faqs = old('faqs', $editing ? $item->faq_list : []);
                            $faqs = is_array($faqs) && count($faqs) ? $faqs : [['question' => '', 'answer' => '']];
                        @endphp
                        <div data-faq-editor data-next-index="{{ count($faqs) }}" class="space-y-4">
                            <div data-faq-items class="space-y-4">
                                @foreach ($faqs as $index => $faq)
                                    <div data-faq-item class="space-y-3 rounded-lg border border-gray-200 p-4">
                                        <div class="flex items-center justify-between gap-3">
                                            <span class="text-sm font-semibold text-gray-700">FAQ</span>
                                            <button type="button" data-remove-faq class="text-sm text-red-600 hover:underline">Remove FAQ</button>
                                        </div>
                                        <input name="faqs[{{ $index }}][question]" value="{{ old('faqs.'.$index.'.question', $faq['question'] ?? '') }}" placeholder="Enter a question" class="w-full border rounded-lg px-3 py-2">
                                        @include('admin.resource.partials.rich-text-editor', ['name' => 'faqs['.$index.'][answer]', 'value' => old('faqs.'.$index.'.answer', $faq['answer'] ?? ''), 'label' => 'FAQ answer'])
                                    </div>
                                @endforeach
                            </div>
                            <button type="button" data-add-faq class="border border-orange-600 px-4 py-2 text-sm font-medium text-orange-700 hover:bg-orange-50">Add FAQ</button>
                            <p class="text-xs text-gray-500">These FAQs appear on this {{ \Illuminate\Support\Str::lower($cfg['singular']) }}'s public details page.</p>
                            <template data-faq-template>
                                <div data-faq-item class="space-y-3 rounded-lg border border-gray-200 p-4">
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="text-sm font-semibold text-gray-700">FAQ</span>
                                        <button type="button" data-remove-faq class="text-sm text-red-600 hover:underline">Remove FAQ</button>
                                    </div>
                                    <input name="faqs[__INDEX__][question]" placeholder="Enter a question" class="w-full border rounded-lg px-3 py-2">
                                    @include('admin.resource.partials.rich-text-editor', ['name' => 'faqs[__INDEX__][answer]', 'value' => '', 'label' => 'FAQ answer'])
                                </div>
                            </template>
                        </div>
                        @break
                    @case('select')
                        <select name="{{ $name }}" class="w-full border rounded-lg px-3 py-2">
                            @if (($f['nullable'] ?? false) || isset($f['relation']))<option value="">-- none --</option>@endif
                            @foreach (($f['options'] ?? $options[$name] ?? []) as $k => $label)
                                <option value="{{ $k }}" @selected((string) $value === (string) $k)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @break
                    @case('multi_select')
                        @php
                            $selectedValues = array_map('strval', $value ?? []);
                            $selectOptions = $f['options'] ?? $options[$name] ?? [];
                        @endphp
                        <div data-category-picker x-data="{ open: false, selectedCount: {{ count($selectedValues) }} }" @click.outside="open = false" @keydown.escape.window="open = false" class="relative">
                            <button type="button" @click="open = !open" :aria-expanded="open.toString()"
                                    class="flex w-full items-center justify-between rounded-lg border border-gray-300 bg-white px-3 py-2.5 text-left shadow-sm hover:border-orange-400 focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-100">
                                <span x-text="selectedCount ? `${selectedCount} categor${selectedCount === 1 ? 'y' : 'ies'} selected` : 'Select categories'"></span>
                                <svg class="h-4 w-4 text-gray-500 transition-transform" :class="{ 'rotate-180': open }" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.168l3.71-3.938a.75.75 0 1 1 1.09 1.03l-4.25 4.5a.75.75 0 0 1-1.09 0l-4.25-4.5a.75.75 0 0 1 .02-1.05Z" clip-rule="evenodd"/></svg>
                            </button>
                            <div x-show="open" x-cloak x-transition.origin.top.left class="absolute z-30 mt-2 w-full overflow-hidden rounded-lg border border-gray-200 bg-white shadow-xl">
                                <div class="flex items-center justify-between border-b border-gray-100 px-3 py-2">
                                    <span class="text-xs font-medium text-gray-500">Choose one or more categories</span>
                                    <button type="button" @click="$refs.categoryOptions.querySelectorAll('input:checked').forEach(input => input.checked = false); selectedCount = 0" class="text-xs font-medium text-orange-700 hover:text-orange-800">Clear</button>
                                </div>
                                <div x-ref="categoryOptions" role="group" aria-label="Yatra categories" class="max-h-64 overflow-y-auto p-1.5">
                                    @foreach ($selectOptions as $k => $label)
                                        <label class="flex cursor-pointer items-center gap-3 rounded-md px-3 py-2 text-sm text-gray-700 hover:bg-orange-50">
                                            <input type="checkbox" name="{{ $name }}[]" value="{{ $k }}"
                                                   @checked(in_array((string) $k, $selectedValues, true))
                                                   @change="selectedCount = $refs.categoryOptions.querySelectorAll('input:checked').length"
                                                   class="h-4 w-4 shrink-0 accent-orange-600">
                                            <span>{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">Selected categories are shown with checked boxes.</p>
                        @break
                    @case('image')
                        @if ($editing && $item->$name)<img src="{{ $item->image_url }}" class="h-24 rounded mb-2" alt="">@endif
                        <input type="file" name="{{ $name }}" accept="image/*" class="w-full border rounded-lg px-3 py-2 bg-gray-50">
                        <p class="text-xs text-gray-400 mt-1">JPG / PNG / WebP, max 5 MB. Use sharp, high-quality photos.</p>
                        @break
                    @case('images')
                        @if ($editing && !empty($item->$name))
                            <div class="flex flex-wrap gap-3 mb-3">
                                @foreach ($item->gallery_urls as $i => $url)
                                    <label class="text-xs text-center">
                                        <img src="{{ $url }}" class="h-20 w-28 object-cover rounded mb-1" alt="">
                                        <input type="checkbox" name="remove_{{ $name }}[]" value="{{ $item->gallery[$i] }}" data-gallery-remove> remove
                                    </label>
                                @endforeach
                            </div>
                        @endif
                        <div data-image-gallery-upload @if(!empty($f['max_images'])) data-max-images="{{ $f['max_images'] }}" @endif data-existing-count="{{ count($item->$name ?? []) }}">
                            <input type="file" name="{{ $name }}[]" accept="image/*" multiple class="w-full border rounded-lg px-3 py-2 bg-gray-50">
                            <p class="text-xs text-gray-400 mt-1">
                                @if (!empty($f['max_images']))
                                    Add up to {{ $f['max_images'] }} additional photos, such as the vehicle interior. Existing photos count toward this limit.
                                @else
                                    You can select many images at once. New images are added to the existing gallery.
                                @endif
                            </p>
                        </div>
                        @break
                    @case('date')
                        <input type="date" name="{{ $name }}" value="{{ $value instanceof \Carbon\Carbon ? $value->format('Y-m-d') : ($value ? \Illuminate\Support\Str::substr($value, 0, 10) : '') }}" class="w-full border rounded-lg px-3 py-2">
                        @break
                    @case('url')
                        <input type="text" name="{{ $name }}" value="{{ $value }}" placeholder="/about-us or https://example.com" class="w-full border rounded-lg px-3 py-2">
                        @break
                    @default
                        <input type="{{ $f['type'] === 'number' ? 'number' : ($f['type'] === 'email' ? 'email' : 'text') }}" @if($f['type'] === 'number') step="any" @endif
                               name="{{ $name }}" value="{{ $value }}" class="w-full border rounded-lg px-3 py-2">
                @endswitch
            @endif
        </div>
    @endforeach

    <div class="flex gap-3 pt-2">
        <button class="bg-orange-600 hover:bg-orange-700 text-white px-6 py-2 rounded-lg">{{ $editing ? 'Update' : 'Create' }}</button>
        <a href="{{ route('admin.resource.index', $resource) }}" class="px-6 py-2 rounded-lg border">Cancel</a>
    </div>
</form>
<script>
    const syncRichTextEditor = (editor) => {
        const content = editor.querySelector('[data-rich-text-content]');
        const input = editor.querySelector('[data-rich-text-input]');
        if (content && input) input.value = content.innerHTML;
    };
    document.addEventListener('mousedown', (event) => {
        if (event.target.closest('[data-rich-text-command]')) event.preventDefault();
    });
    document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-rich-text-command]');
        if (!button) return;
        const editor = button.closest('[data-rich-text-editor]');
        editor.querySelector('[data-rich-text-content]').focus();
        document.execCommand(button.dataset.richTextCommand, false);
        syncRichTextEditor(editor);
    });
    document.addEventListener('input', (event) => {
        const editor = event.target.closest('[data-rich-text-content]');
        if (editor) syncRichTextEditor(editor.closest('[data-rich-text-editor]'));
    });
    document.querySelector('form')?.addEventListener('submit', () => {
        document.querySelectorAll('[data-rich-text-editor]').forEach(syncRichTextEditor);
    });
    document.querySelectorAll('[data-itinerary-editor]').forEach((editor) => {
        let nextIndex = Number(editor.dataset.nextIndex || 0);
        editor.addEventListener('click', (event) => {
            if (event.target.closest('[data-remove-day]')) {
                event.target.closest('[data-itinerary-day]').remove();
                return;
            }

            if (event.target.closest('[data-add-day]')) {
                const day = editor.querySelector('[data-itinerary-template]').innerHTML
                    .replaceAll('__INDEX__', String(nextIndex))
                    .replaceAll('__DAY__', String(nextIndex + 1));
                editor.querySelector('[data-itinerary-days]').insertAdjacentHTML('beforeend', day);
                nextIndex += 1;
            }
        });
    });
    document.querySelectorAll('[data-hotel-editor]').forEach((editor) => {
        editor.addEventListener('click', (event) => {
            const panel = event.target.closest('[data-hotel-tier]');
            if (!panel) return;

            if (event.target.closest('[data-remove-hotel-row]')) {
                event.target.closest('[data-hotel-row]').remove();
                return;
            }

            if (event.target.closest('[data-add-hotel-row]')) {
                const nextIndex = Number(panel.dataset.nextIndex || 0);
                const row = panel.querySelector('[data-hotel-row-template]').innerHTML
                    .replaceAll('__TIER__', panel.dataset.hotelTier)
                    .replaceAll('__INDEX__', String(nextIndex));
                panel.querySelector('[data-hotel-rows]').insertAdjacentHTML('beforeend', row);
                panel.dataset.nextIndex = String(nextIndex + 1);
            }
        });
    });
    document.querySelectorAll('[data-faq-editor]').forEach((editor) => {
        let nextIndex = Number(editor.dataset.nextIndex || 0);
        editor.addEventListener('click', (event) => {
            if (event.target.closest('[data-remove-faq]')) {
                event.target.closest('[data-faq-item]').remove();
                return;
            }

            if (event.target.closest('[data-add-faq]')) {
                const faq = editor.querySelector('[data-faq-template]').innerHTML.replaceAll('__INDEX__', String(nextIndex));
                editor.querySelector('[data-faq-items]').insertAdjacentHTML('beforeend', faq);
                nextIndex += 1;
            }
        });
    });
    document.querySelectorAll('[data-image-gallery-upload][data-max-images]').forEach((gallery) => {
        const input = gallery.querySelector('input[type="file"]');
        const updateValidity = () => {
            const removed = document.querySelectorAll('[data-gallery-remove]:checked').length;
            const available = Number(gallery.dataset.maxImages) - (Number(gallery.dataset.existingCount) - removed);
            const selected = input.files.length;
            input.setCustomValidity(selected > available ? `Select no more than ${Math.max(available, 0)} additional photo(s).` : '');
        };
        input.addEventListener('change', updateValidity);
        document.querySelectorAll('[data-gallery-remove]').forEach((checkbox) => checkbox.addEventListener('change', updateValidity));
    });
</script>
@endsection
