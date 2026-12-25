<div>
    <label for="label" class="form-label">Label</label>
    <input id="label" name="label" type="text" required maxlength="255" value="{{ old('label', $siteLink->label) }}" class="form-input" placeholder="SIAKAD">
    @error('label') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-[1fr_180px]">
    <div>
        <label for="url" class="form-label">URL</label>
        <input id="url" name="url" type="url" required maxlength="255" value="{{ old('url', $siteLink->url) }}" class="form-input" placeholder="https://siakad.ujang.ac.id">
        @error('url') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="sort_order" class="form-label">Urutan</label>
        <input id="sort_order" name="sort_order" type="number" min="0" required value="{{ old('sort_order', $siteLink->sort_order ?? 0) }}" class="form-input">
        @error('sort_order') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
    </div>
</div>
