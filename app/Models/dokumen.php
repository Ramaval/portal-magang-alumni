<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class dokumen extends Model
{
    protected $table = 'dokumen';

    protected $fillable = ['pelamar_id', 'jenis','nama_asli','path','mime','ukuran'];
    
    public function pelamar():BelongsTo{
        return $this->belongsTo(pelamar::class);
    }
    public function dipakaiLamaran(): bool{
        return lamaran::where('cv_id', $this->id)->orWhere('portofolio__id',$this->id)->exists();

    }
    public function bisaDiunduholeh(User $user): bool{

        if ($user->role === 'admin' || $this->pelamar?->user_id === $user->id){
            return true;
        }

        if ($user->role !== 'perusahaan'){
            return false;
        }

        return lamaran::query()
            ->where(function ($q) {
                $q->where('cv_id',$this->id)->orWhere('portofolio_id, $this->id');
                })->wherehas('lowongan.perusahaan', fn ($q) => $q->where('user_id',$user->id))
                 ->exists();
    }
}
