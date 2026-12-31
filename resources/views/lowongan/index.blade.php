@extends('layouts.app')

@section('title', 'Daftar Lowongan')

@section('content')
<h1>Daftar Lowongan</h1>

@can('manage-lowongan')
    <p>
        <a href="{{ route('lowongan.create') }}">+ Tambah Lowongan</a>
    </p>
@endcan

@if (session('success'))
    <p style="color:green">{{ session('success') }}</p>
@endif

<form method="GET" action="{{ route('lowongan.index') }}">
    <input type="text" name="q" value="{{ request('q') }}" placeholder="Judul, bidang, lokasi, atau perusahaan">

    <select name="tipe">
        <option value="">Semua tipe</option>
        @foreach (['magang' => 'Magang', 'full-time' => 'Full-time', 'part-time' => 'Part-time', 'kontrak' => 'Kontrak'] as $val => $label)
            <option value="{{ $val }}" @selected(request('tipe') === $val)>{{ $label }}</option>
        @endforeach
    </select>

    <select name="status">
        <option value="">Semua status</option>
        <option value="buka" @selected(request('status') === 'buka')>Buka</option>
        <option value="tutup" @selected(request('status') === 'tutup')>Tutup</option>
    </select>

    <select name="perusahaan_id">
        <option value="">Semua perusahaan</option>
        @foreach ($perusahaans as $perusahaan)
            <option value="{{ $perusahaan->id }}" @selected(request('perusahaan_id') == $perusahaan->id)>
                {{ $perusahaan->nama }}
            </option>
        @endforeach
    </select>

    <select name="keahlian_id">
        <option value="">Semua keahlian</option>
        @foreach ($keahlians as $skill)
            <option value="{{ $skill->id }}" @selected(request('keahlian_id') == $skill->id)>
                {{ $skill->nama }}
            </option>
        @endforeach
    </select>

    <button type="submit">Cari / Filter</button>
    <a href="{{ route('lowongan.index') }}">Reset</a>
</form>

<br>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>Perusahaan</th>
            <th>Bidang</th>
            <th>Lokasi</th>
            <th>Tipe</th>
            <th>Batas Lamaran</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($lowongans as $item)
            <tr>
                <td>{{ ($lowongans->firstItem() ?? 1) + $loop->index }}</td>
                <td>{{ $item->judul }}</td>
                <td>{{ $item->perusahaan?->nama ?? '-' }}</td>
                <td>{{ $item->bidang }}</td>
                <td>{{ $item->lokasi }}</td>
                <td>{{ ucfirst($item->tipe) }}</td>
                <td>{{ $item->batas_lamaran?->format('Y-m-d') ?? '-' }}</td>
                <td>{{ ucfirst($item->status) }}</td>
                <td>
                    <a href="{{ route('lowongan.show', $item->id) }}">Detail</a>

                    @can('manage-lowongan', $item)
                        <a href="{{ route('lowongan.edit', $item->id) }}">Edit</a>
                        <form action="{{ route('lowongan.destroy', $item->id) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus lowongan ini?')">Hapus</button>
                        </form>
                    @endcan
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9">Belum ada lowongan.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div>
    @if ($lowongans->previousPageUrl())
        <a href="{{ $lowongans->previousPageUrl() }}">Sebelumnya</a>
    @endif
    Halaman {{ $lowongans->currentPage() }} dari {{ $lowongans->lastPage() }}
    @if ($lowongans->nextPageUrl())
        <a href="{{ $lowongans->nextPageUrl() }}">Berikutnya</a>
    @endif
</div>
@endsection
