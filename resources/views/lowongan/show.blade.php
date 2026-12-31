@extends('layouts.app')

@section('title', 'Detail Lowongan')

@section('content')
<h1>Detail Lowongan</h1>

<p><strong>Judul:</strong> {{ $lowongan->judul }}</p>
<p><strong>Perusahaan:</strong> {{ $lowongan->perusahaan?->nama ?? '-' }}</p>
<p><strong>Bidang:</strong> {{ $lowongan->bidang }}</p>
<p><strong>Lokasi:</strong> {{ $lowongan->lokasi }}</p>
<p><strong>Tipe:</strong> {{ ucfirst($lowongan->tipe) }}</p>
<p>
    <strong>Gaji:</strong>
    @if ($lowongan->gaji_min !== null && $lowongan->gaji_maks !== null)
        Rp {{ number_format($lowongan->gaji_min, 0, ',', '.') }} - Rp {{ number_format($lowongan->gaji_maks, 0, ',', '.') }}
    @elseif ($lowongan->gaji_min !== null)
        Mulai Rp {{ number_format($lowongan->gaji_min, 0, ',', '.') }}
    @elseif ($lowongan->gaji_maks !== null)
        Hingga Rp {{ number_format($lowongan->gaji_maks, 0, ',', '.') }}
    @else
        -
    @endif
</p>
<p><strong>Kuota:</strong> {{ $lowongan->kuota }} orang</p>
<p><strong>Batas Lamaran:</strong> {{ $lowongan->batas_lamaran?->format('Y-m-d') ?? '-' }}</p>
<p><strong>Status:</strong> {{ ucfirst($lowongan->status) }}</p>
<p>
    <strong>Keahlian:</strong>
    @if ($lowongan->keahlian->isNotEmpty())
        {{ $lowongan->keahlian->pluck('nama')->implode(', ') }}
    @else
        Tanpa keahlian khusus
    @endif
</p>
<p>
    <strong>Deskripsi:</strong><br>
    {!! nl2br(e($lowongan->deskripsi)) !!}
</p>

<p>
    @can('manage-lowongan', $lowongan)
        <a href="{{ route('lowongan.edit', $lowongan->id) }}">Edit</a>
        <form action="{{ route('lowongan.destroy', $lowongan->id) }}" method="POST" style="display:inline">
            @csrf
            @method('DELETE')
            <button type="submit" onclick="return confirm('Hapus lowongan ini?')">Hapus</button>
        </form>
        |
    @endcan
    <a href="{{ route('lowongan.index') }}">Kembali ke daftar</a>
</p>
@endsection
