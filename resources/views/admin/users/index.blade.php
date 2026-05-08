<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Admin - Users</title>
</head>
<body>
    <h1>Daftar User (Admin)</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    <a href="{{ route('admin.users.create') }}">+ Tambah User</a>

    <table border="1" cellpadding="8" cellspacing="0" style="margin-top: 12px;">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $i => $user)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role ?? 'user' }}</td>
                    <td>
                        <a href="{{ route('admin.users.edit', $user->id) }}" style="margin-right:10px;">Edit</a>

                        <form method="POST" action="{{ url('/admin/users/'.$user->id) }}" onsubmit="return confirm('Yakin hapus user ini?')" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach

            @if ($users->count() === 0)
                <tr>
                    <td colspan="5">Belum ada user.</td>
                </tr>
            @endif
        </tbody>
    </table>
</body>
</html>

