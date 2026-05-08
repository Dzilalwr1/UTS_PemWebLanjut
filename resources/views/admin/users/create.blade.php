<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tambah User</title>
</head>
<body>
    <h1>Tambah User</h1>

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

    <form method="POST" action="{{ route('admin.users.store') }}" style="margin-top: 12px;">
        @csrf

        <div style="margin-bottom: 10px;">
            <label>Nama</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div style="margin-bottom: 10px;">
            <label>Email</label><br>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div style="margin-bottom: 10px;">
            <label>Password</label><br>
            <input type="password" name="password" required>
            <small>Min 6 karakter</small>
        </div>

        <div style="margin-bottom: 10px;">
            <label>Role</label><br>
            <select name="role" required>
                <option value="user" {{ old('role', 'user') === 'user' ? 'selected' : '' }}>User</option>
                <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin</option>
            </select>
        </div>

        <button type="submit">Simpan</button>
    </form>
</body>
</html>

