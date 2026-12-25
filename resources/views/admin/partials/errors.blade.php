@if ($errors->any())
    <div class="mb-6 rounded-lg bg-cream p-4 ring-1 ring-crimson/25" role="alert">
        <p class="flex items-start gap-2 text-sm font-bold text-crimson">
            <svg class="mt-0.5 h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                <circle cx="12" cy="12" r="9"/>
                <path stroke-linecap="round" d="M12 8v5m0 3.5v.5"/>
            </svg>
            <span>Periksa kembali isian berikut:</span>
        </p>
        <ul class="mt-2 list-disc space-y-1 pl-9 text-sm text-charcoal">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
