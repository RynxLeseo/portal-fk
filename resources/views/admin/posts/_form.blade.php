@php
    $isEditing = $post->exists;
@endphp

<div>
    <label for="title" class="form-label">Judul</label>
    <input id="title" name="title" type="text" required maxlength="255" value="{{ old('title', $post->title) }}" class="form-input" placeholder="Judul {{ strtolower($heading) }}">
    @error('title') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
</div>

<div class="mt-4">
    <label for="body" class="form-label">Isi</label>
    <textarea id="body" name="body" required rows="10" class="form-input" placeholder="Tulis isi {{ strtolower($heading) }} di sini...">{{ old('body', $post->body) }}</textarea>
    <p class="form-hint">HTML sederhana diperbolehkan dan akan ditampilkan di halaman publik.</p>
    @error('body') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
</div>

<div class="mt-4">
    <label for="image" class="form-label">Gambar {{ $isEditing ? '(kosongkan bila tidak diubah)' : '' }}</label>
    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-input">
    <p class="form-hint">Format JPG, JPEG, PNG, atau WebP. Ukuran maksimal 2 MB.</p>
    @error('image') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror

    @if ($isEditing && ! empty($post->image))
        @php
            $currentImageUrl = str_starts_with($post->image, 'http://') || str_starts_with($post->image, 'https://')
                ? $post->image
                : asset('storage/'.$post->image);
        @endphp
        <img src="{{ $currentImageUrl }}" alt="Gambar {{ $post->title }} saat ini" class="mt-3 h-40 w-full max-w-sm rounded-lg border border-crimson/10 object-cover">
    @endif
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-2">
    <label class="flex items-start gap-3 rounded-lg border border-crimson/15 bg-cream/50 p-4">
        <input
            id="is_published"
            name="is_published"
            type="checkbox"
            value="1"
            class="mt-0.5 h-5 w-5 rounded border-crimson/30 accent-crimson"
            @checked(old('is_published', $post->is_published))
        >
        <span>
            <span class="block text-sm font-semibold text-charcoal">Terbitkan</span>
            <span class="block text-xs text-muted">Bila tidak dicentang, konten tetap draf.</span>
        </span>
    </label>

    <div>
        <label for="published_at" class="form-label">Tanggal Terbit</label>
        <input
            id="published_at"
            name="published_at"
            type="datetime-local"
            value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}"
            class="form-input"
        >
        <p class="form-hint">Kosongkan untuk menerbitkan sekarang.</p>
        @error('published_at') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
    </div>
</div>
