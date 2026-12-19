@extends('admin.layout')
@section('title', 'Website Settings')
@section('heading', 'Website Settings')
@section('content')
<form method="POST" action="{{ route('admin.website-settings.update') }}" enctype="multipart/form-data" class="max-w-3xl space-y-5">
    @csrf
    <section class="rounded-lg bg-white p-6 shadow">
        <h2 class="mb-4 text-base font-semibold">Admin panel</h2>
        @php($field = $fields['admin_logo'])
        <label for="admin_logo" class="mb-1 block text-sm font-medium">{{ $field['label'] }}</label>
        <input id="admin_logo" type="file" name="admin_logo" accept="image/*" class="block w-full text-sm">
        @if (! empty($values['admin_logo']))<img src="{{ \Illuminate\Support\Facades\Storage::url($values['admin_logo']) }}" alt="Current admin panel logo" class="mt-3 h-12 max-w-48 object-contain">@endif
    </section>

    <section class="rounded-lg bg-white p-6 shadow">
        <h2 class="mb-4 text-base font-semibold">Header</h2>
        @foreach ($fields as $key => $field)
            @continue($key === 'admin_logo')
            @continue(! in_array($key, ['header_logo', 'header_cta_text', 'header_cta_link'], true))
            <div class="mb-4 last:mb-0">
                <label for="{{ $key }}" class="mb-1 block text-sm font-medium">{{ $field['label'] }}</label>
                @if ($field['type'] === 'image')
                    <input id="{{ $key }}" type="file" name="{{ $key }}" accept="image/*" class="block w-full text-sm">
                    @if (! empty($values[$key]))<img src="{{ \Illuminate\Support\Facades\Storage::url($values[$key]) }}" alt="Current header logo" class="mt-3 h-12 max-w-48 object-contain">@endif
                @else
                    <input id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key] ?? ($key === 'header_cta_text' ? 'Plan your yatra' : '')) }}" class="w-full rounded border px-3 py-2">
                @endif
            </div>
        @endforeach
    </section>

    <section class="rounded-lg bg-white p-6 shadow">
        <h2 class="mb-4 text-base font-semibold">Footer</h2>
        @foreach ($fields as $key => $field)
            @continue(! in_array($key, ['footer_logo', 'footer_description', 'footer_copyright'], true))
            <div class="mb-4 last:mb-0">
                <label for="{{ $key }}" class="mb-1 block text-sm font-medium">{{ $field['label'] }}</label>
                @if ($field['type'] === 'image')
                    <input id="{{ $key }}" type="file" name="{{ $key }}" accept="image/*" class="block w-full text-sm">
                    @if (! empty($values[$key]))<img src="{{ \Illuminate\Support\Facades\Storage::url($values[$key]) }}" alt="Current footer logo" class="mt-3 h-12 max-w-48 object-contain">@endif
                @elseif ($field['type'] === 'richtext')
                    @include('admin.resource.partials.rich-text-editor', ['name' => $key, 'value' => old($key, $values[$key] ?? ''), 'label' => $field['label']])
                @else
                    <input id="{{ $key }}" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '') }}" class="w-full rounded border px-3 py-2">
                @endif
            </div>
        @endforeach
    </section>

    <section class="rounded-lg bg-white p-6 shadow">
        <h2 class="mb-4 text-base font-semibold">Favicon</h2>
        @php($field = $fields['favicon'])
        <label for="favicon" class="mb-1 block text-sm font-medium">{{ $field['label'] }}</label>
        <input id="favicon" type="file" name="favicon" accept=".ico,.png,.jpg,.jpeg,.webp" class="block w-full text-sm">
        @if (! empty($values['favicon']))<img src="{{ \Illuminate\Support\Facades\Storage::url($values['favicon']) }}" alt="Current favicon" class="mt-3 h-8 w-8 object-contain">@endif
    </section>

    <section class="rounded-lg bg-white p-6 shadow">
        <h2 class="mb-2 text-base font-semibold">Entry / exit popup</h2>
        <p class="mb-4 text-sm text-slate-600">The popup collects an email address through the newsletter form. It appears at most once per browser tab session.</p>
        @foreach ($fields as $key => $field)
            @continue(! str_starts_with($key, 'popup_'))
            <div class="mb-4 last:mb-0">
                @if ($field['type'] === 'boolean')
                    <input type="hidden" name="{{ $key }}" value="0">
                    <label class="flex items-center gap-2 text-sm font-medium">
                        <input type="checkbox" name="{{ $key }}" value="1" @checked(old($key, $values[$key] ?? '1') === '1') class="h-4 w-4 accent-orange-600">
                        {{ $field['label'] }}
                    </label>
                @else
                    <label for="{{ $key }}" class="mb-1 block text-sm font-medium">{{ $field['label'] }}</label>
                    @if ($field['type'] === 'select')
                        <select id="{{ $key }}" name="{{ $key }}" class="w-full rounded border px-3 py-2">
                            @foreach ($field['options'] as $value => $label)
                                <option value="{{ $value }}" @selected(old($key, $values[$key] ?? 'both') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    @elseif ($field['type'] === 'image')
                        <input id="{{ $key }}" type="file" name="{{ $key }}" accept="image/*" class="block w-full text-sm">
                        @if (! empty($values[$key]))
                            <img src="{{ str_starts_with($values[$key], 'http') ? $values[$key] : \Illuminate\Support\Facades\Storage::url($values[$key]) }}" alt="Current popup image" class="mt-3 h-32 w-48 rounded-lg object-cover">
                        @endif
                    @elseif ($field['type'] === 'richtext')
                        @include('admin.resource.partials.rich-text-editor', ['name' => $key, 'value' => old($key, $values[$key] ?? ($key === 'popup_message' ? 'Receive a personalized travel itinerary and a consultation with our travel advisors.' : 'Get yatra updates, offers and travel inspiration in your inbox.')), 'label' => $field['label']])
                    @elseif ($field['type'] === 'url')
                        <input id="{{ $key }}" type="text" name="{{ $key }}" value="{{ old($key, $values[$key] ?? '/page/privacy-policy') }}" placeholder="/page/privacy-policy or https://example.com/privacy" class="w-full rounded border px-3 py-2">
                    @else
                        @php($defaultValue = match ($key) {
                            'popup_delay_seconds' => '5',
                            'popup_title' => 'Get your dream trip planned by experts',
                            'popup_button_text' => 'SUBMIT',
                            'popup_trust_message' => 'Premium Travel Experiences Guaranteed!',
                            'popup_privacy_label' => 'Privacy policy',
                            default => 'Get updates',
                        })
                        <input id="{{ $key }}" type="{{ $field['type'] }}" name="{{ $key }}" value="{{ old($key, $values[$key] ?? $defaultValue) }}" @if ($field['type'] === 'number') min="1" max="60" @endif class="w-full rounded border px-3 py-2">
                    @endif
                @endif
                @error($key)<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
            </div>
        @endforeach
    </section>

    <button class="rounded bg-orange-600 px-6 py-2 font-medium text-white hover:bg-orange-700">Save website settings</button>
</form>
@endsection