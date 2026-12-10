@extends('admin.layout')
@section('title', 'Website Settings')
@section('heading', 'Header & Footer')
@section('content')
<form method="POST" action="{{ route('admin.website-settings.update') }}" enctype="multipart/form-data" class="max-w-3xl space-y-5">
    @csrf
    <section class="rounded-lg bg-white p-6 shadow">
        <h2 class="mb-4 text-base font-semibold">Header</h2>
        @foreach ($fields as $key => $field)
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
                @elseif ($field['type'] === 'textarea')
                    <textarea id="{{ $key }}" name="{{ $key }}" rows="4" class="w-full rounded border px-3 py-2">{{ old($key, $values[$key] ?? '') }}</textarea>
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

    <button class="rounded bg-orange-600 px-6 py-2 font-medium text-white hover:bg-orange-700">Save website settings</button>
</form>
@endsection