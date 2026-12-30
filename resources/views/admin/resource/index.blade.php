@extends('admin.layout')
@section('title', $cfg['label'])
@section('heading', $cfg['icon'].' '.$cfg['label'])
@section('content')
<div class="flex justify-between mb-4">
    <h2 class="text-lg font-semibold">{{ $cfg['label'] }} <span class="text-gray-400 text-sm">({{ $items->total() }})</span></h2>
    @if (($cfg['can_create'] ?? true) !== false)
        <a href="{{ route('admin.resource.create', $resource) }}" class="bg-orange-600 hover:bg-orange-700 text-white px-4 py-2 rounded-lg text-sm">+ Add {{ $cfg['singular'] }}</a>
    @endif
</div>
<form method="GET" action="{{ route('admin.resource.index', $resource) }}" class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm md:p-5">
    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 {{ $resource === 'yatras' ? 'lg:grid-cols-7' : ($resource === 'enquiries' ? 'lg:grid-cols-6' : 'lg:grid-cols-7') }} lg:items-end">
        <div class="{{ $resource === 'yatras' ? 'lg:col-span-2' : ($resource === 'enquiries' ? 'sm:col-span-2 lg:col-span-3' : 'sm:col-span-2 lg:col-span-6') }}">
            <label for="listing-search" class="mb-1.5 block text-sm font-medium text-slate-700">Search {{ strtolower($cfg['label']) }}</label>
            <div class="relative">
                <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <circle cx="8.75" cy="8.75" r="5.75" stroke="currentColor" stroke-width="1.5"/>
                    <path d="m13 13 4 4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                </svg>
                <input id="listing-search" type="search" name="search" value="{{ request('search') }}" placeholder="Search by name or keyword..." aria-label="Search {{ $cfg['label'] }}" class="h-11 w-full rounded-lg border border-slate-300 pl-10 pr-3 text-sm outline-none transition focus:border-orange-500 focus:ring-2 focus:ring-orange-100">
            </div>
        </div>
        @if ($resource === 'yatras')
        <div>
            <label for="filter-status" class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
            <select id="filter-status" name="status" class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-100">
            <option value="">All statuses</option>
            <option value="active" @selected(request('status') === 'active')>Active</option>
            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>
        </div>
        <div>
            <label for="filter-type" class="mb-1.5 block text-sm font-medium text-slate-700">Type</label>
            <select id="filter-type" name="type" class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-100">
            <option value="">All types</option>
            <option value="domestic" @selected(request('type') === 'domestic')>Domestic</option>
            <option value="international" @selected(request('type') === 'international')>International</option>
            </select>
        </div>
        <div>
            <label for="filter-category" class="mb-1.5 block text-sm font-medium text-slate-700">Category</label>
            <select id="filter-category" name="category_id" class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-100">
            <option value="">All categories</option>
            @foreach ($filterCategories as $id => $name)
                <option value="{{ $id }}" @selected((string) request('category_id') === (string) $id)>{{ $name }}</option>
            @endforeach
            </select>
        </div>
        <div>
            <label for="filter-featured" class="mb-1.5 block text-sm font-medium text-slate-700">Featured</label>
            <select id="filter-featured" name="featured" class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-100">
            <option value="">Featured: all</option>
            <option value="yes" @selected(request('featured') === 'yes')>Featured</option>
            <option value="no" @selected(request('featured') === 'no')>Not featured</option>
            </select>
        </div>
        @endif
        @if ($resource === 'enquiries')
        <div>
            <label for="filter-enquiry-status" class="mb-1.5 block text-sm font-medium text-slate-700">Status</label>
            <select id="filter-enquiry-status" name="status" class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-100">
                <option value="">All statuses</option>
                @foreach (['new' => 'New', 'contacted' => 'Contacted', 'converted' => 'Converted', 'closed' => 'Closed'] as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="filter-enquiry-form" class="mb-1.5 block text-sm font-medium text-slate-700">Form</label>
            <select id="filter-enquiry-form" name="form" class="h-11 w-full rounded-lg border border-slate-300 px-3 text-sm focus:border-orange-500 focus:outline-none focus:ring-2 focus:ring-orange-100">
                <option value="">All forms</option>
                @foreach ($filterForms as $formName)
                    <option value="{{ $formName }}" @selected(request('form') === $formName)>{{ $formName }}</option>
                @endforeach
            </select>
        </div>
        @endif
        <div class="flex h-11 gap-2 {{ $resource === 'yatras' ? '' : 'sm:col-span-2 lg:col-span-1' }}">
            <button type="submit" class="flex-1 rounded-lg bg-orange-600 px-4 text-sm font-medium text-white transition hover:bg-orange-700">Search</button>
            <a href="{{ route('admin.resource.index', $resource) }}" class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-4 text-sm font-medium text-slate-700 transition hover:bg-slate-50">Clear</a>
        </div>
    </div>
</form>
<div class="bg-white rounded-xl shadow overflow-x-auto">
<table class="{{ $resource === 'enquiries' ? 'min-w-[1600px]' : 'w-full' }} text-sm">
    <thead class="bg-gray-50 text-left text-gray-500">
        <tr>@foreach ($cfg['columns'] as $c)<th class="{{ $resource === 'enquiries' ? 'px-2 py-3' : 'p-3' }} whitespace-nowrap">{{ $c[1] }}</th>@endforeach<th class="{{ $resource === 'enquiries' ? 'px-2 py-3' : 'p-3' }} text-right whitespace-nowrap">Actions</th></tr>
    </thead>
    <tbody>
    @forelse ($items as $item)
        <tr class="border-t hover:bg-gray-50">
            @foreach ($cfg['columns'] as $c)
                @php $val = data_get($item, $c[0]); $type = $c[2] ?? 'text'; @endphp
                <td class="{{ $resource === 'enquiries' ? 'max-w-[180px] px-2 py-2 align-top' : 'p-3' }}">
                    @if ($type === 'image')
                        @php
                            $imagePath = $val;
                            $imageUrl = $imagePath
                                ? (str_starts_with($imagePath, 'http') ? $imagePath : \Illuminate\Support\Facades\Storage::url($imagePath))
                                : null;
                        @endphp
                        @if ($imageUrl)
                            <img src="{{ $imageUrl }}" class="w-14 h-10 object-cover rounded" alt="">
                        @else
                            <span class="text-slate-300">—</span>
                        @endif
                    @elseif ($type === 'bool')
                        <span class="px-2 py-1 rounded text-xs {{ $val ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">{{ $val ? 'Yes' : 'No' }}</span>
                    @elseif ($c[0] === 'status')
                        @php
                            $statusClasses = [
                                'new' => 'bg-blue-100 text-blue-700',
                                'contacted' => 'bg-amber-100 text-amber-700',
                                'converted' => 'bg-green-100 text-green-700',
                                'closed' => 'bg-slate-200 text-slate-700',
                            ];
                        @endphp
                        <span class="inline-flex whitespace-nowrap rounded-full px-2 py-1 text-xs font-medium {{ $statusClasses[$val] ?? 'bg-slate-100 text-slate-600' }}">{{ ucfirst((string) $val) }}</span>
                    @else
                        @if ($val instanceof \Carbon\Carbon)
                            {{ $val->format('d M Y') }}
                        @elseif (is_string($val) && strlen($val) > 24)
                            <span title="{{ $val }}" class="block break-words">{{ \Illuminate\Support\Str::limit($val, 24) }}</span>
                        @else
                            {{ $val === null || $val === '' ? '—' : $val }}
                        @endif
                    @endif
                </td>
            @endforeach
            <td class="p-3 text-right whitespace-nowrap">
                @if (($cfg['can_edit'] ?? true) !== false)
                    <a href="{{ route('admin.resource.edit', [$resource, $item->id]) }}" class="text-blue-600 mr-3">Edit</a>
                @endif
                <form action="{{ route('admin.resource.destroy', [$resource, $item->id]) }}" method="POST" class="inline" onsubmit="return confirm('Delete this item?')">
                    @csrf @method('DELETE')<button class="text-red-600">Delete</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="{{ count($cfg['columns']) + 1 }}" class="p-8 text-center text-gray-400">Nothing here yet.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $items->links() }}</div>
@endsection
