@extends('layouts.app')

@section('title', 'Edit Lowongan')

@section('content')
<h1>Edit Lowongan</h1>

@php
    $selectedKeahlian = old('keahlian', $lowongan->keahlian->pluck('id')->all());
@endphp

<form action="{{ route('lowongan.update', $lowongan->id) }}" method="POST">
    @csrf
    @method('PUT')

    @if (auth()->user()->role === 'admin')
        <p>
            <label>Perusahaan</label><br>
            <select name="perusahaan_id">
                <option value="">-- Pilih perusahaan --</option>
                @foreach ($perusahaans as $perusahaan)
                    <option value="{{ $perusahaan->id }}"
                        @selected(old('perusahaan_id', $lowongan->perusahaan_id) == $perusahaan->id)>
                        {{ $perusahaan->nama }}
                    </option>
                @endforeach
            </select>
            @error('perusahaan_id') <span style="color:red">{{ $message }}</span> @enderror
        </p>
    @endif

    <p>
        <label>Judul Lowongan</label><br>
        <input type="text" name="judul" value="{{ old('judul', $lowongan->judul) }}">
        @error('judul') <span style="color:red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Bidang</label><br>
        <input type="text" name="bidang" value="{{ old('bidang', $lowongan->bidang) }}">
        @error('bidang') <span style="color:red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Lokasi</label><br>
        <input type="text" name="lokasi" value="{{ old('lokasi', $lowongan->lokasi) }}">
        @error('lokasi') <span style="color:red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Tipe</label><br>
        <select name="tipe">
            <option value="">-- Pilih tipe --</option>
            @foreach (['magang' => 'Magang', 'full-time' => 'Full-time', 'part-time' => 'Part-time', 'kontrak' => 'Kontrak'] as $val => $label)
                <option value="{{ $val }}" @selected(old('tipe', $lowongan->tipe) === $val)>{{ $label }}</option>
            @endforeach
        </select>
        @error('tipe') <span style="color:red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Gaji Minimum (opsional)</label><br>
        <input type="number" name="gaji_min" min="0" value="{{ old('gaji_min', $lowongan->gaji_min) }}">
        @error('gaji_min') <span style="color:red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Gaji Maksimum (opsional)</label><br>
        <input type="number" name="gaji_maks" min="0" value="{{ old('gaji_maks', $lowongan->gaji_maks) }}">
        @error('gaji_maks') <span style="color:red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Kuota</label><br>
        <input type="number" name="kuota" min="1" value="{{ old('kuota', $lowongan->kuota) }}">
        @error('kuota') <span style="color:red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Batas Lamaran</label><br>
        <input type="date" name="batas_lamaran" value="{{ old('batas_lamaran', $lowongan->batas_lamaran?->format('Y-m-d')) }}">
        @error('batas_lamaran') <span style="color:red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Status</label><br>
        <select name="status">
            <option value="buka" @selected(old('status', $lowongan->status) === 'buka')>Buka</option>
            <option value="tutup" @selected(old('status', $lowongan->status) === 'tutup')>Tutup</option>
        </select>
        @error('status') <span style="color:red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Keahlian yang Dibutuhkan (opsional)</label><br>
        @foreach ($keahlians as $skill)
            <label>
                <input type="checkbox" name="keahlian[]" value="{{ $skill->id }}"
                    @checked(in_array($skill->id, $selectedKeahlian))>
                {{ $skill->nama }}
            </label>
        @endforeach
        @error('keahlian') <span style="color:red">{{ $message }}</span> @enderror
        @error('keahlian.*') <span style="color:red">{{ $message }}</span> @enderror
    </p>

    <p>
        <label>Deskripsi</label><br>
        <textarea name="deskripsi" rows="5" cols="50">{{ old('deskripsi', $lowongan->deskripsi) }}</textarea>
        @error('deskripsi') <span style="color:red">{{ $message }}</span> @enderror
    </p>

    <button type="submit">Simpan Perubahan</button>
    <a href="{{ route('lowongan.index') }}">Batal</a>
</form>
@endsection
