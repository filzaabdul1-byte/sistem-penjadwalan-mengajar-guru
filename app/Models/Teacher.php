<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['kode_guru', 'nama_lengkap', 'status'])]
class Teacher extends Model
{
    protected $table = 'teachers';

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function user(): HasOne
    {
        return $this->hasOne(User::class);
    }
}
