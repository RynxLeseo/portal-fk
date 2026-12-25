@php $isEditing = $heroSlide->exists; @endphp

<div>
    <label for="title" class="form-label">Judul</label>
    <input id="title" name="title" type="text" required maxlength="255" value="{{ old('title', $heroSlide->title) }}" class="form-input" placeholder="Judul slide">
    @error('title') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
</div>

<div class="mt-4">
    <label for="subtitle" class="form-label">Subjudul</label>
    <textarea id="subtitle" name="subtitle" rows="3" maxlength="255" class="form-input" placeholder="Subjudul slide (boleh kosong)">{{ old('subtitle', $heroSlide->subtitle) }}</textarea>
    @error('subtitle') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-2">
    <div>
        <label for="image" class="form-label">Gambar {{ $isEditing ? '(kosongkan bila tidak diubah)' : '' }}</label>
        <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-input">
        <p class="form-hint">Format JPG, JPEG, PNG, atau WebP. Ukuran maksimal 2 MB.</p>
        @error('image') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror

        @if ($isEditing && ! empty($heroSlide->image))
            @php
                $currentImageUrl = str_starts_with($heroSlide->image, 'http://') || str_starts_with($heroSlide->image, 'https://')
                    ? $heroSlide->image
                    : asset('storage/'.$heroSlide->image);
            @endphp
            <img src="{{ $currentImageUrl }}" alt="Gambar hero slider saat ini" class="mt-3 h-40 w-full max-w-sm rounded-lg border border-crimson/10 object-cover">
        @endif
    </div>

    <div>
        <label for="sort_order" class="form-label">Urutan</label>
        <input id="sort_order" name="sort_order" type="number" min="0" required value="{{ old('sort_order', $heroSlide->sort_order ?? 0) }}" class="form-input">
        @error('sort_order') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror

        <label class="mt-4 flex items-start gap-3 rounded-lg border border-crimson/15 bg-cream/50 p-4">
            <input id="is_active" name="is_active" type="checkbox" value="1" class="mt-0.5 h-5 w-5 rounded border-crimson/30 accent-crimson" @checked(old('is_active', $heroSlide->is_active ?? true))>
            <span>
                <span class="block text-sm font-semibold text-charcoal">Aktif</span>
                <span class="block text-xs text-muted">Hanya slide aktif yang tampil di beranda.</span>
            </span>
        </label>
    </div>
</div>
