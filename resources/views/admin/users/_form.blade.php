@php $isEditing = $user->exists; @endphp

<div>
    <label for="name" class="form-label">Nama</label>
    <input id="name" name="name" type="text" required maxlength="255" value="{{ old('name', $user->name) }}" class="form-input" placeholder="Nama lengkap">
    @error('name') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-2">
    <div>
        <label for="email" class="form-label">Email</label>
        <input id="email" name="email" type="email" required maxlength="255" value="{{ old('email', $user->email) }}" class="form-input" placeholder="nama@ujang.ac.id" autocomplete="email">
        @error('email') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="role" class="form-label">Role</label>
        <select id="role" name="role" required class="form-input">
            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
            <option value="editor" @selected(old('role', $user->role) === 'editor')>Editor</option>
        </select>
        @error('role') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-4 grid gap-4 sm:grid-cols-2">
    <div>
        <label for="password" class="form-label">Kata Sandi {{ $isEditing ? '(kosongkan bila tidak diubah)' : '' }}</label>
        <input id="password" name="password" type="password" {{ $isEditing ? '' : 'required' }} minlength="8" class="form-input" placeholder="Minimal 8 karakter" autocomplete="{{ $isEditing ? 'new-password' : 'new-password' }}">
        @error('password') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi</label>
        <input id="password_confirmation" name="password_confirmation" type="password" {{ $isEditing ? '' : 'required' }} minlength="8" class="form-input" placeholder="Ulangi kata sandi" autocomplete="new-password">
        @error('password_confirmation') <p class="mt-1 text-sm font-semibold text-crimson">{{ $message }}</p> @enderror
    </div>
</div>
