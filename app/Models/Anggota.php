<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Anggota extends Model
{
    protected $fillable = [
        'nama',
        'email',
        'nim',
        'jurusan',
        'no_hp',
        'jabatan',
        'status',
    ];

    /**
     * Set email attribute to lowercase
     */
    public function setEmailAttribute($value)
    {
        $this->attributes['email'] = strtolower(trim($value));
    }

    public function notulensis(): HasMany
    {
        return $this->hasMany(Notulensi::class);
    }

    public function programKerjas(): HasMany
    {
        return $this->hasMany(ProgramKerja::class);
    }

    public function keuangans(): HasMany
    {
        return $this->hasMany(Keuangan::class);
    }
}
