@php $yid = $yatraId ?? old('yatra_id'); @endphp
<form action="{{ route('enquiry.store') }}" method="POST" class="space-y-3" data-ajax-form>
    @csrf
    @if ($errors->any())
        <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert" data-validation-summary>
            <p class="font-semibold">Please correct the following:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif
    <input type="hidden" name="source_form" value="{{ $sourceForm ?? 'Enquiry form' }}">
    <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off"> {{-- honeypot --}}
    <div class="{{ ($compactForm ?? false) ? 'grid min-w-0 gap-3' : 'grid min-w-0 gap-3 sm:grid-cols-2' }}">
        <div class="min-w-0">
            <label class="mb-1.5 block text-sm font-semibold text-slate-700" for="{{ $sourceForm === 'Yatra detail enquiry form' ? 'yatra-detail-name' : 'enquiry-name' }}">Full name <span class="text-red-600">*</span></label>
            <input id="{{ $sourceForm === 'Yatra detail enquiry form' ? 'yatra-detail-name' : 'enquiry-name' }}" name="name" value="{{ old('name') }}" required minlength="2" maxlength="120" autocomplete="name" placeholder="Enter your name" class="h-12 w-full min-w-0 rounded-lg border border-slate-300 px-4 text-sm focus:border-saffron-500 focus:ring-2 focus:ring-saffron-100 focus:outline-none">
            @error('name')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="min-w-0">
            <label class="mb-1.5 block text-sm font-semibold text-slate-700" for="{{ $sourceForm === 'Yatra detail enquiry form' ? 'yatra-detail-phone' : 'enquiry-phone' }}">Phone / WhatsApp <span class="text-red-600">*</span></label>
            <div class="relative z-20 flex h-12 rounded-lg border border-slate-300 focus-within:border-saffron-500 focus-within:ring-2 focus-within:ring-saffron-100">
                @include('partials.phone-country-select', ['phoneSelectId' => 'country-code-'.Str::random(6), 'phoneSelectClass' => 'h-[46px] border-0 bg-slate-50 px-2 text-sm text-slate-700 outline-none'])
                <input id="{{ $sourceForm === 'Yatra detail enquiry form' ? 'yatra-detail-phone' : 'enquiry-phone' }}" name="phone" value="{{ old('phone') }}" required minlength="7" maxlength="30" inputmode="numeric" autocomplete="tel-national" placeholder="Enter phone number" class="min-w-0 flex-1 px-3 text-sm focus:outline-none">
            </div>
            @error('phone')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        <div class="min-w-0">
            <label class="mb-1.5 block text-sm font-semibold text-slate-700" for="{{ $sourceForm === 'Yatra detail enquiry form' ? 'yatra-detail-email' : 'enquiry-email' }}">Email <span class="text-red-600">*</span></label>
            <input id="{{ $sourceForm === 'Yatra detail enquiry form' ? 'yatra-detail-email' : 'enquiry-email' }}" type="email" name="email" value="{{ old('email') }}" required maxlength="150" placeholder="Enter email address" autocomplete="email" class="h-12 w-full min-w-0 rounded-lg border border-slate-300 px-4 text-sm focus:border-saffron-500 focus:ring-2 focus:ring-saffron-100 focus:outline-none">
            @error('email')<p class="text-red-600 text-xs mt-1">{{ $message }}</p>@enderror
        </div>
        @if ($fixedYatra ?? false)
            <input type="hidden" name="yatra_id" value="{{ $yid }}" x-model="selectedYatraId">
        @else
            <div class="min-w-0">
            <label class="mb-1.5 block text-sm font-semibold text-slate-700" for="{{ $sourceForm === 'Yatra detail enquiry form' ? 'yatra-detail-yatra' : 'enquiry-yatra' }}">Yatra</label>
            <select id="{{ $sourceForm === 'Yatra detail enquiry form' ? 'yatra-detail-yatra' : 'enquiry-yatra' }}" name="yatra_id" class="h-12 w-full min-w-0 rounded-lg border border-slate-300 px-4 text-sm text-slate-600 focus:border-saffron-500 focus:ring-2 focus:ring-saffron-100 focus:outline-none">
                <option value="">Select yatra (optional)</option>
                @foreach ($yatraOptions as $id => $title)
                    <option value="{{ $id }}" @selected($yid == $id)>{{ $title }}</option>
                @endforeach
            </select>
            </div>
        @endif
        <div class="min-w-0">
            <label class="mb-1.5 block text-sm font-semibold text-slate-700" for="enquiry-travellers">Travellers</label>
            <input id="enquiry-travellers" type="number" min="1" max="500" name="travellers" value="{{ old('travellers') }}" placeholder="No. of travellers" class="h-12 w-full min-w-0 rounded-lg border border-slate-300 px-4 text-sm focus:border-saffron-500 focus:ring-2 focus:ring-saffron-100 focus:outline-none">
        </div>
        <div class="min-w-0">
            <label class="mb-1.5 block text-sm font-semibold text-slate-700" for="enquiry-travel-date">Travel date</label>
            <input id="enquiry-travel-date" type="date" name="travel_date" min="{{ now()->toDateString() }}" value="{{ old('travel_date') }}" class="h-12 w-full min-w-0 rounded-lg border border-slate-300 px-4 text-sm text-slate-600 focus:border-saffron-500 focus:ring-2 focus:ring-saffron-100 focus:outline-none">
        </div>
    </div>
    <div>
        <label class="mb-1.5 block text-sm font-semibold text-slate-700" for="{{ $sourceForm === 'Yatra detail enquiry form' ? 'yatra-detail-message' : 'enquiry-message' }}">Your message</label>
        <textarea id="{{ $sourceForm === 'Yatra detail enquiry form' ? 'yatra-detail-message' : 'enquiry-message' }}" name="message" rows="3" placeholder="Tell us about your plan..." class="w-full min-w-0 rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-saffron-500 focus:ring-2 focus:ring-saffron-100 focus:outline-none">{{ old('message') }}</textarea>
    </div>
    <button type="submit" class="site-btn site-btn-primary w-full">Send Enquiry</button>
</form>
