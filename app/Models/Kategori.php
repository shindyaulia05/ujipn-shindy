<?php

namespace App\Models;

use App\Models\Aspirasi;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class kategori extends Model
{
    protected $table = 'kategori';
    protected $guarded = ['id'];

    public function Aspirasi(): HasMany
    {
        return $this->hasMany(Aspirasi::class);
    }
}
