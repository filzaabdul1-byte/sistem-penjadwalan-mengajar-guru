<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['kode_mapel', 'nama_mapel'])]
class Subject extends Model
{
    protected $table = 'subjects';

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }
}
