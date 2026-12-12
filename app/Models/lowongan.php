<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class lowongan extends Model
{
    protected $table = 'lowongan';

    protected $fillable = [
        'judul', 'deskripsi','bidang','lokasi','tipe','gaji_min','gaji_maks',
        'kuota','batas_lamaran','status'
    ];

    protected function casts(): array{
        return [
            'batas_lamaran' =>'date',
            'gaji_min' => 'integer',
            'gaji_maks' => 'integer',
            'kuota' => 'integer',
        ];
    }

    public function perusahaan(): BelongsTo{
        return $this -> belongsTo(perusahaan::class);
    }
    public function keahlian():BelongsTo{
        return $this->belongsToMany(keahlian::class, 'lowongan_keahlian');

    }
    public function lamaran(): HasMany{
        return $this->hasmany(lamaran::class);

    }
    public function dibuka(): bool{
        return $this->status === 'buka' && $this->bata_lamaran->copy()
        ->endOfDay()->isFuture();

    }
    public function bisaDikelolaOleh(User $user): bool{
        return $user->role === 'admin' || $this->perusahaan?->user_id === $user->id;
    }
}
