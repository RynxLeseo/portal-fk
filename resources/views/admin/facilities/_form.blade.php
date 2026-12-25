@php $isEditing = $facility->exists; @endphp

<div>
    <label for="name" class="form-label">Nama Fasilitas</label>
    <input id="name" name="name" type="text" required maxlength="255" value="{{ old('name', $facility->name) }}" class="form-input" placeholder="Nama fasilitas">
    @error('name') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
</div>

<div class="mt-4">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea id="description" name="description" required rows="6" class="form-input" placeholder="Deskripsi fasilitas...">{{ old('description', $facility->description) }}</textarea>
    @error('description') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
</div>

<div class="mt-4">
    <label for="image" class="form-label">Gambar {{ $isEditing ? '(kosongkan bila tidak diubah)' : '' }}</label>
    <input id="image" name="image" type="file" accept="image/jpeg,image/png,image/webp" class="form-input">
    <p class="form-hint">Format JPG, JPEG, PNG, atau WebP. Ukuran maksimal 2 MB.</p>
    @error('image') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror

    @if ($isEditing && ! empty($facility->image))
        @php
            $currentImageUrl = str_starts_with($facility->image, 'http://') || str_starts_with($facility->image, 'https://')
                ? $facility->image
                : asset('storage/'.$facility->image);
        @endphp
        <img src="{{ $currentImageUrl }}" alt="Gambar fasilitas saat ini" class="mt-3 h-40 w-full max-w-sm rounded-lg border border-crimson/10 object-cover">
    @endif
</div>
