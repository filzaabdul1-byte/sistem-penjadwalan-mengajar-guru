<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode_ruang', 'nama_ruang', 'status'])]
class Room extends Model
{
    protected $table = 'rooms';

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}
