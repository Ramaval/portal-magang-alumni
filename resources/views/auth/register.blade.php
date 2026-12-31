<!DOCTYPE html>
<html lang="id">
<head>
    <title>daftar - portal magang</title>
</head>
<body>
    <h1>daftar akun</h1>

    @if ($errors->any())
     <div style="color: red;"> 
        <ul>
            @foreach( $errors->all() as $error)
                <li>{{$error}}</li>
            @endforeach
        </ul>
     </div>
     @endif

     <form action="{{ route('register')}}" method="POST">
        @csrf

        <div>
            <label for="">Nama lengkap</label>
            <input type="text" name="name" value="{{old('name')}}" required>

        </div>

        <div>
            <label for="">Email</label>
            <input type="email" name="email" value="{{ old('email')}}" required>
        </div>

        <div>
            <label for="">Role</label>
                <select name="role" id="role" required>
                <option value="pelamar" {{old('role','pelamar') === 'pelamar' ? 'selected' :''}}>Pelamar</option>
                <option value="perusahaan" {{old('role') === 'perusahaan' ? 'selected' : '' }}>Perusahaan</option>
            </select>
        </div>

        <div id="field-pelamar">

            <div>

            <label for="">Nim</label>
            <input type="text" name="nim" value="{{ old('nim') }}">

            </div>

            <div>

            <label for="">Program studi</label>
            <input type="text" name="program_studi" value="{{ old('program_studi') }}">

            </div>

        </div>

        <div id="field-perusahaan" style="display: none;">

            <label for="">Nama perusahaan</label>
            <input type="text" name="nama_perusahaan" value="{{ old('nama_perusahaan') }}">

        </div>

        <div>
            <label for="">password</label>
            <input type="password" name="password" required>
        </div>

        <div>
            <label for="">konfirmasi</label>
            <input type="password" name="password_confirmation" required>
        </div>

        <button type="submit">
            Daftar
        </button>
     </form>

     <p>sudah punya akun? <a href="{{route('login')}}">Login</a></p>

     <script>
        const roleSelect = document.getElementById('role');
        const pelamarBox = document.getElementById('field-pelamar');
        const perusahaanBox = document.getElementById('field-perusahaan');

        function toggleRoleFields(){
            const isPerusahaan = roleSelect.value === 'perusahaan';
            perusahaanBox.style.display = isPerusahaan ? 'block' : 'none';
            pelamarBox.style.display = isPerusahaan ? 'none' : 'block';
        }

        roleSelect.addEventListener('change',toggleRoleFields);
        toggleRoleFields();
     </script>
</body>
</html>