<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Portal Magang & Alumni</title>
</head>
<body>
    <h1>Daftar Akun</h1>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div>
            <label>Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div>
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div>
            <label>Role</label>
            <select name="role" id="role" required>
                <option value="pelamar" @selected(old('role', 'pelamar') === 'pelamar')>Pelamar</option>
                <option value="perusahaan" @selected(old('role') === 'perusahaan')>Perusahaan</option>
            </select>
        </div>

        <div id="field-pelamar">
            <div>
                <label>NIM</label>
                <input type="text" name="nim" value="{{ old('nim') }}">
            </div>

            <div>
                <label>Program Studi</label>
                <input type="text" name="program_studi" value="{{ old('program_studi') }}">
            </div>

            <div>
                <label>Status</label>
                <select name="status">
                    <option value="mahasiswa" @selected(old('status', 'mahasiswa') === 'mahasiswa')>Mahasiswa</option>
                    <option value="alumni" @selected(old('status') === 'alumni')>Alumni</option>
                </select>
            </div>
        </div>

        <div id="field-perusahaan" style="display: none;">
            <div>
                <label>Nama Perusahaan</label>
                <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan') }}">
            </div>

            <div>
                <label>Bidang Perusahaan</label>
                <input type="text" name="bidang" value="{{ old('bidang') }}">
            </div>
        </div>

        <div>
            <label>Password</label>
            <input type="password" name="password" required>
        </div>

        <div>
            <label>Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <button type="submit">Daftar</button>
    </form>

    <p>Sudah punya akun? <a href="{{ route('login') }}">Login</a></p>

    <script>
        const roleSelect = document.getElementById('role');
        const pelamarBox = document.getElementById('field-pelamar');
        const perusahaanBox = document.getElementById('field-perusahaan');

        function toggleRoleFields() {
            const isPerusahaan = roleSelect.value === 'perusahaan';
            perusahaanBox.style.display = isPerusahaan ? 'block' : 'none';
            pelamarBox.style.display = isPerusahaan ? 'none' : 'block';
        }

        roleSelect.addEventListener('change', toggleRoleFields);
        toggleRoleFields();
    </script>
</body>
</html>
