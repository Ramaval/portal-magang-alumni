<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class pelamar extends Model
{
    protected $table = 'pelamar';
    protected $fillable = ['user_id','nim','progam_studi','angkatan','status','telepon','bio'];

    public function user(): BelongsTo{
        return $this->belongsTo(User::class);

    }
    public function dokumen(): HasMany
    {
        return $this->hasMany(dokumen::class);

    }
    public function lamaran(): HasMany{
        return $this->hasMany(lamaran::class);

    }
    public function bisaDilihatoleh(User $user){
        if ($this->bisaDikelolaoleh($user)){
            return true;
        }

        return $user->role === 'perusahaan'
            && $this->lamaran() ->whereHas('lowongan.perusahaan', fn ($q) => $q->where('user_id', $user->id))
                                ->exists();
    }
}
