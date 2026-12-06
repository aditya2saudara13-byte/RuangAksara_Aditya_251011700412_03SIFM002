@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
<div class="row">
    <div class="col-md-6 mb-3">
        <label for="name" class="form-label">Nama</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $user?->name) }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label for="email" class="form-label">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $user?->email) }}" required>
    </div>
    <div class="col-md-6 mb-3">
        <label for="password" class="form-label">Password</label>
        <input type="password" class="form-control" id="password" name="password" minlength="8" {{ $user ? '' : 'required' }}>
        @if ($user)
        <small class="text-muted">Kosongkan jika tidak ingin mengganti password.</small>
        @endif
    </div>
    <div class="col-md-6 mb-3">
        <label for="phone" class="form-label">Telepon</label>
        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $user?->phone) }}">
    </div>
    <div class="col-md-6 mb-3">
        <label for="role" class="form-label">Role</label>
        <select class="form-select" id="role" name="role">
            <option value="">Pilih Role</option>
            <option value="admin" @selected(old('role', $user?->role) === 'admin')>Admin</option>
            <option value="user" @selected(old('role', $user?->role) === 'user')>User</option>
        </select>
    </div>
    <div class="col-md-6 mb-3">
        <label for="address" class="form-label">Alamat</label>
        <input type="text" class="form-control" id="address" name="address" value="{{ old('address', $user?->address) }}">
    </div>
</div>