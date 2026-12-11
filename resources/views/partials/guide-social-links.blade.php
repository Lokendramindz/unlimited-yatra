@if ($facebookUrl || $instagramUrl)
    <div class="mt-3 flex justify-center gap-3">
        @if ($facebookUrl)
            <a href="{{ $facebookUrl }}" target="_blank" rel="noopener noreferrer"
               aria-label="Visit {{ $guideName }} on Facebook" title="Facebook"
               class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-gray-200 text-[#1877f2] transition hover:bg-blue-50">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M13.4 21v-8h2.7l.4-3.1h-3.1v-2c0-.9.3-1.5 1.6-1.5h1.7V3.6c-.3 0-1.3-.1-2.5-.1-2.5 0-4.2 1.5-4.2 4.3v2.1H7.3V13H10v8h3.4Z"/></svg>
            </a>
        @endif
        @if ($instagramUrl)
            <a href="{{ $instagramUrl }}" target="_blank" rel="noopener noreferrer"
               aria-label="Visit {{ $guideName }} on Instagram" title="Instagram"
               class="inline-flex h-9 w-9 items-center justify-center rounded-full border border-gray-200 text-[#c13584] transition hover:bg-pink-50">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".8" fill="currentColor" stroke="none"/></svg>
            </a>
        @endif
    </div>
@endif
