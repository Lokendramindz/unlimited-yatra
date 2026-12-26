@extends('admin.layout')
@section('title', 'Dashboard')
@section('heading', 'Dashboard')
@section('content')
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
    <div>
        <p class="text-sm text-slate-500">{{ now()->format('l, d F Y') }}</p>
        <h1 class="mt-1 text-2xl font-bold text-slate-900">Welcome back, {{ auth()->user()->name }}</h1>
    </div>
    <a href="{{ route('admin.resource.index', 'posts') }}" class="rounded-lg bg-orange-600 px-4 py-2 text-center text-sm font-semibold text-white hover:bg-orange-700">+ Create blog post</a>
</div>

<div class="grid grid-cols-2 gap-4 xl:grid-cols-5">
    @foreach ($stats as $label => $n)
        <div class="rounded-xl border border-slate-100 bg-white p-5 shadow-sm">
            <p class="text-3xl font-bold text-slate-900">{{ number_format($n) }}</p>
            <p class="mt-1 text-sm text-slate-500">{{ $label }}</p>
        </div>
    @endforeach
</div>

<div class="mt-4 grid grid-cols-2 gap-4 lg:grid-cols-4">
    <div class="rounded-xl border border-slate-100 bg-white p-4 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">This week</p><p class="mt-2 text-2xl font-bold">{{ $newThisWeek }}</p><p class="mt-1 text-xs {{ $weekChange >= 0 ? 'text-emerald-600' : 'text-rose-600' }}">{{ $weekChange >= 0 ? '+' : '' }}{{ $weekChange }}% vs previous week</p></div>
    <div class="rounded-xl border border-slate-100 bg-white p-4 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Conversion rate</p><p class="mt-2 text-2xl font-bold">{{ $conversionRate }}%</p><p class="mt-1 text-xs text-slate-500">Converted enquiries</p></div>
    <div class="rounded-xl border border-slate-100 bg-white p-4 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Active posts</p><p class="mt-2 text-2xl font-bold">{{ $activePosts }}</p><p class="mt-1 text-xs text-slate-500">Published and visible</p></div>
    <div class="rounded-xl border border-slate-100 bg-white p-4 shadow-sm"><p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Active yatras</p><p class="mt-2 text-2xl font-bold">{{ $activeYatras }}</p><p class="mt-1 text-xs text-slate-500">Available on website</p></div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <div class="rounded-xl border border-slate-100 bg-white p-5 shadow-sm xl:col-span-2">
        <div class="flex items-center justify-between">
            <div><h2 class="font-semibold text-slate-900">Enquiry trend</h2><p class="text-xs text-slate-500">Last 30 days</p></div>
        </div>
        <canvas id="enquiryTrend" class="mt-5 max-h-72 w-full"></canvas>
    </div>
    <div class="rounded-xl border border-slate-100 bg-white p-5 shadow-sm">
        <h2 class="font-semibold text-slate-900">Enquiry status</h2>
        <canvas id="enquiryStatus" class="mt-5 max-h-72 w-full"></canvas>
    </div>
</div>

<div class="mt-6 grid gap-6 xl:grid-cols-3">
    <div class="overflow-hidden rounded-xl border border-slate-100 bg-white shadow-sm xl:col-span-2">
        <div class="flex items-center justify-between border-b px-5 py-4">
            <h2 class="font-semibold">Latest enquiries</h2>
            <a href="{{ route('admin.resource.index', 'enquiries') }}" class="text-sm text-orange-600">View all →</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-left text-slate-500"><tr><th class="p-3">Date</th><th class="p-3">Name</th><th class="p-3">Yatra</th><th class="p-3">Status</th></tr></thead>
                <tbody>
                @forelse ($latest as $e)
                    <tr class="border-t hover:bg-slate-50">
                        <td class="p-3">{{ $e->created_at->format('d M, H:i') }}</td>
                        <td class="p-3"><a class="font-medium text-orange-600" href="{{ route('admin.resource.edit', ['enquiries', $e->id]) }}">{{ $e->name }}</a></td>
                        <td class="p-3">{{ $e->yatra?->title ?? '-' }}</td>
                        <td class="p-3"><span class="rounded-full bg-orange-100 px-2 py-1 text-xs text-orange-700">{{ ucfirst($e->status) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="p-6 text-center text-slate-400">No enquiries yet.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="rounded-xl border border-slate-100 bg-white shadow-sm">
        <div class="border-b px-5 py-4"><h2 class="font-semibold">Latest blog posts</h2></div>
        <div class="divide-y">
            @forelse ($latestPosts as $post)
                <a href="{{ route('admin.resource.edit', ['posts', $post->id]) }}" class="block px-5 py-4 hover:bg-slate-50">
                    <p class="font-medium text-slate-800">{{ $post->title }}</p>
                    <p class="mt-1 text-xs text-slate-500">{{ $post->author?->name ?? 'Unassigned' }} · {{ optional($post->published_at)->format('d M Y') }}</p>
                </a>
            @empty
                <p class="p-5 text-sm text-slate-400">No posts yet.</p>
            @endforelse
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
    const trendLabels = @json($trendLabels);
    const trendValues = @json($trendValues);
    const statusLabels = @json($statusLabels);
    const statusValues = @json($statusValues);
    new Chart(document.getElementById('enquiryTrend'), {
        type: 'line',
        data: { labels: trendLabels, datasets: [{ label: 'Enquiries', data: trendValues, borderColor: '#ea580c', backgroundColor: 'rgba(234,88,12,.12)', fill: true, tension: .35 }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });
    new Chart(document.getElementById('enquiryStatus'), {
        type: 'doughnut',
        data: { labels: statusLabels, datasets: [{ data: statusValues, backgroundColor: ['#f97316','#3b82f6','#22c55e','#64748b'] }] },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });
</script>
@endsection
