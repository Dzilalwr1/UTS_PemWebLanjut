<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit User</title>
</head>
<body>
    <h1>Edit User</h1>

    <a href="{{ route('admin.users.index') }}">← Kembali</a>

    @if ($errors->any())
        <div style="color: red; margin-top: 10px;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.users.update', $user->id) }}" style="margin-top: 12px;">
        @csrf
        @method('PUT')

        <div style="margin-bottom: 10px;">
            <label>Nama</label><br>
            <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
        </div>

        <div style="margin-bottom: 10px;">
            <label>Email</label><br>
            <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
        </div>

        <div style="margin-bottom: 10px;">
            <label>Role</label><br>
            <select name="role" required>
                <option value="user" {{ old('role', $user->role) === 'user' ? 'selected' : '' }}>User</option>
                <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <div style="margin-bottom: 10px;">
            <label>Password (opsional)</label><br>
            <input type="password" name="password" placeholder="Biarkan kosong jika tidak ingin ganti password">
            <small>Min 6 karakter</small>
        </div>

        <button type="submit">Simpan Perubahan</button>
    </form>
</body>
</html>

