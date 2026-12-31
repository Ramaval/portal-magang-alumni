<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pelamar extends Model
{
    protected $table = 'pelamars';

    protected $fillable = ['user_id', 'nim', 'program_studi', 'angkatan', 'status', 'telepon', 'bio'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dokumen(): HasMany
    {
        return $this->hasMany(Dokumen::class);
    }

    public function lamaran(): HasMany
    {
        return $this->hasMany(Lamaran::class);
    }

    public function bisaDikelolaOleh(User $user): bool
    {
        return $user->role === 'admin' || $this->user_id === $user->id;
    }

    public function bisaDilihatOleh(User $user): bool
    {
        if ($this->bisaDikelolaOleh($user)) {
            return true;
        }

        return $user->role === 'perusahaan'
            && $this->lamaran()
                ->whereHas('lowongan.perusahaan', fn ($q) => $q->where('user_id', $user->id))
                ->exists();
    }
}
