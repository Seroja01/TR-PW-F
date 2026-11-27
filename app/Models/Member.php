<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    protected $fillable = [
        'nomor_anggota',
        'nama',
        'alamat',
        'no_telepon',
        'email',
    ];

    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }
}
