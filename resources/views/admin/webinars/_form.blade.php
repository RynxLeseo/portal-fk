@php $isEditing = $webinar->exists; @endphp

<div>
    <label for="title" class="form-label">Judul Webinar</label>
    <input id="title" name="title" type="text" required maxlength="255" value="{{ old('title', $webinar->title) }}" class="form-input" placeholder="Judul webinar">
    @error('title') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
</div>

<div class="mt-4">
    <label for="speaker" class="form-label">Nama Pembicara</label>
    <input id="speaker" name="speaker" type="text" required maxlength="255" value="{{ old('speaker', $webinar->speaker) }}" class="form-input" placeholder="Contoh: dr. Ratna Wijaya, Sp.PD">
    @error('speaker') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
</div>

<div class="mt-4">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea id="description" name="description" required rows="8" class="form-input" placeholder="Deskripsi webinar...">{{ old('description', $webinar->description) }}</textarea>
    <p class="form-hint">HTML sederhana diperbolehkan dan akan ditampilkan di halaman detail.</p>
    @error('description') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
</div>

<div class="mt-4">
    <label for="poster" class="form-label">Poster {{ $isEditing ? '(kosongkan bila tidak diubah)' : '' }}</label>
    <input id="poster" name="poster" type="file" accept="image/jpeg,image/png,image/webp" class="form-input">
    <p class="form-hint">Format JPG, JPEG, PNG, atau WebP. Ukuran maksimal 2 MB.</p>
    @error('poster') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror

    @if ($isEditing && ! empty($webinar->poster))
        @php
            $currentPosterUrl = str_starts_with($webinar->poster, 'http://') || str_starts_with($webinar->poster, 'https://')
                ? $webinar->poster
                : asset('storage/'.$webinar->poster);
        @endphp
        <img src="{{ $currentPosterUrl }}" alt="Poster webinar saat ini" class="mt-3 h-44 w-full max-w-sm rounded-lg border border-crimson/10 object-cover">
    @endif
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-2">
    <div>
        <label for="starts_at" class="form-label">Tanggal &amp; Waktu Mulai</label>
        <input id="starts_at" name="starts_at" type="datetime-local" required value="{{ old('starts_at', $webinar->starts_at?->format('Y-m-d\TH:i')) }}" class="form-input">
        @error('starts_at') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="ends_at" class="form-label">Tanggal &amp; Waktu Selesai</label>
        <input id="ends_at" name="ends_at" type="datetime-local" value="{{ old('ends_at', $webinar->ends_at?->format('Y-m-d\TH:i')) }}" class="form-input">
        <p class="form-hint">Boleh kosong bila waktu selesai tidak ditentukan.</p>
        @error('ends_at') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="location" class="form-label">Lokasi / Platform</label>
        <input id="location" name="location" type="text" required maxlength="255" value="{{ old('location', $webinar->location) }}" class="form-input" placeholder="Daring (Zoom)">
        @error('location') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="quota" class="form-label">Kuota Peserta</label>
        <input id="quota" name="quota" type="number" min="1" value="{{ old('quota', $webinar->quota) }}" class="form-input" placeholder="Kosongkan bila tidak terbatas">
        <p class="form-hint">Kosong berarti tidak terbatas; bila diisi minimal 1.</p>
        @error('quota') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="registration_deadline" class="form-label">Batas Akhir Pendaftaran</label>
        <input id="registration_deadline" name="registration_deadline" type="datetime-local" required value="{{ old('registration_deadline', $webinar->registration_deadline?->format('Y-m-d\TH:i')) }}" class="form-input">
        <p class="form-hint">Tidak boleh melewati waktu mulai webinar.</p>
        @error('registration_deadline') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
    </div>
</div>

<label class="mt-4 flex items-start gap-3 rounded-lg border border-crimson/15 bg-cream/50 p-4">
    <input
        id="is_published"
        name="is_published"
        type="checkbox"
        value="1"
        class="mt-0.5 h-5 w-5 rounded border-crimson/30 accent-crimson"
        @checked(old('is_published', $webinar->is_published))
    >
    <span>
        <span class="block text-sm font-semibold text-charcoal">Terbitkan Webinar</span>
        <span class="block text-xs text-muted">Bila tidak dicentang, webinar tetap draf dan tidak tampil di publik.</span>
    </span>
</label>
